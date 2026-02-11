<?php

namespace App\Http\Controllers;

use App\Models\AssignedCourse;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InstructorScheduleController extends Controller
{
    public function page()
    {
        return view('instructor.schedule');
    }

    public function events(Request $request)
    {
        $user = $request->user();
        abort_unless($user, 403);

        // ✅ Instructor comes from logged-in user
        $instructor = $user->instructor;
        abort_if(!$instructor, 403);

        // FullCalendar range → compute week
        $rangeStart = $request->query('start')
            ? Carbon::parse($request->query('start'))
            : now();

        // 0 = Sunday … 6 = Saturday
        $weekStart = $rangeStart->copy()->startOfWeek(Carbon::SUNDAY);
        $weekEnd   = $weekStart->copy()->addWeek(); // exclusive

        // ✅ Assigned courses → course schedules
        $assignedCourses = AssignedCourse::where('instructor_id', $instructor->id)
            ->with(['course.schedules'])
            ->get();

        $events = [];

        foreach ($assignedCourses as $assigned) {
            $course = $assigned->course;
            if (!$course) {
                continue;
            }

            // ✅ ONE weekly schedule per course → take the first
            $schedule = $course->schedules->first();
            if (!$schedule) {
                continue;
            }

            $tz = $course->timezone ?? config('app.timezone');

            // Build class date for this week
            $classDate = $weekStart->copy()->addDays((int) $schedule->day_of_week);

            // Optional effective range checks
            if ($schedule->starts_on && $classDate->lt(Carbon::parse($schedule->starts_on))) {
                continue;
            }

            if ($schedule->ends_on && $classDate->gt(Carbon::parse($schedule->ends_on))) {
                continue;
            }

            // Ensure inside this week
            if ($classDate->lt($weekStart) || $classDate->gte($weekEnd)) {
                continue;
            }

            $tz = $course->timezone ?: 'Asia/Dhaka';


            // ✅ Time comes from course_schedules
            $startDateTime = Carbon::parse(
                $classDate->toDateString() . ' ' . $schedule->start_time,
                $tz
            );

            $endDateTime = Carbon::parse(
                $classDate->toDateString() . ' ' . $schedule->end_time,
                $tz
            );

            $events[] = [
                'id'    => 'instructor-' . $instructor->id . '-course-' . $course->id,
                'title' => $course->name,
                'start' => $startDateTime->toIso8601String(),
                'end'   => $endDateTime->toIso8601String(),
                'backgroundColor' => $course->calendar_color ?? null,
                'borderColor'     => $course->calendar_color ?? null,
                'extendedProps'   => [
                    'course_id'    => $course->id,
                    'instrument'   => $course->instrument_name,
                    'room_number'  => $course->room_number,
                    'meeting_link' => $course->meeting_link,
                    'note'         => $schedule->note,
                ],
            ];
        }

        return response()->json($events);
    }
}
