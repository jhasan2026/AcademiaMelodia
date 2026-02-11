<?php

namespace App\Http\Controllers;

use App\Models\ClassSchedule;
use App\Models\Course;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentScheduleController extends Controller
{
    public function page()
    {
        return view('student.schedule');
    }

    public function events(Request $request)
    {
        $user = Auth::user();
        abort_if(!$user || !$user->student, 403);

        // FullCalendar sends a range, but for weekly routine we generate ONE week only
        $rangeStart = $request->query('start')
            ? Carbon::parse($request->query('start'))
            : now();

        $weekStart = $rangeStart->copy()->startOfWeek(Carbon::SUNDAY);
        $weekEnd   = $weekStart->copy()->addWeek(); // exclusive

        // ✅ Same logic as your index(): courses where enrollment is approved for this student
        $courses = Course::whereHas('enrollments', function ($query) use ($user) {
            $query->where('student_id', $user->student->id)
                ->where('enroll_status', 'approved');
        })
            ->with('schedules') // important: load weekly slots
            ->latest()
            ->get();

        $events = [];

        foreach ($courses as $course) {
            $tz = $course->timezone ?? config('app.timezone');

            // Optional: dedupe weekly slots if your schedule table has duplicates
            $slots = $course->schedules->unique(function ($slot) {
                return (int)$slot->day_of_week . '|' . $slot->start_time . '|' . $slot->end_time;
            })->values();

            foreach ($slots as $slot) {
                $slotDate = $weekStart->copy()->addDays((int) $slot->day_of_week);

                // Optional recurrence window
                if ($slot->starts_on && $slotDate->lt(Carbon::parse($slot->starts_on))) continue;
                if ($slot->ends_on && $slotDate->gt(Carbon::parse($slot->ends_on))) continue;

                // Ensure inside THIS week only
                if ($slotDate->lt($weekStart) || $slotDate->gte($weekEnd)) continue;

                $tz = $course->timezone ?: 'Asia/Dhaka';

                $startDateTime = Carbon::parse($slotDate->toDateString() . ' ' . $slot->start_time, $tz);
                $endDateTime   = Carbon::parse($slotDate->toDateString() . ' ' . $slot->end_time, $tz);

                $events[] = [
                    'id'    => $course->id . '-' . $slot->id . '-' . $slotDate->toDateString(),
                    'title' => $course->name,
                    'start' => $startDateTime->toIso8601String(),
                    'end'   => $endDateTime->toIso8601String(),
                    'backgroundColor' => $course->calendar_color ?? null,
                    'borderColor'     => $course->calendar_color ?? null,
                    'extendedProps'   => [
                        'instrument'   => $course->instrument_name,
                        'room_number'  => $course->room_number,
                        'meeting_link' => $course->meeting_link,
                        'note'         => $slot->note ?? null,
                    ],
                ];
            }
        }

        return response()->json($events);
    }




    public function index(Course $course)
    {
        $authUser = request()->user();
        $student  = $authUser?->student;

        if (!$student) {
            abort(403, 'Student profile not found');
        }

        // 🔒 Ensure student is enrolled in this course
        $isEnrolled = $student->enrolledCourses()
            ->where('courses.id', $course->id)
            ->wherePivot('enroll_status', 'approved')
            ->exists();

        if (!$isEnrolled) {
            abort(403, 'You are not enrolled in this course');
        }

        $items = ClassSchedule::query()
            ->where('course_id', $course->id)
            ->orderBy('starts_at')
            ->paginate(20);

        return view('student.schedules.index', compact('course', 'items'));
    }
}
