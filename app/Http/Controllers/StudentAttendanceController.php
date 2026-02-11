<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Course;
use Illuminate\Http\Request;

class StudentAttendanceController extends Controller
{
    private function currentStudent()
    {
        abort_unless(auth()->check(), 403);

        $student = auth()->user()->student;

        abort_unless($student, 403);

        return $student;
    }

    public function index()
    {
        $student = $this->currentStudent();

        // ✅ Use enrolledCourses() (exists in your Student model)
        $courses = $student->enrolledCourses()->get();

        $progress = [];

        foreach ($courses as $course) {
            $records = AttendanceRecord::query()
                ->where('student_id', $student->id)
                ->whereHas('session', function ($q) use ($course) {
                    $q->where('course_id', $course->id);
                })
                ->select('status')
                ->get();

            $total = $records->count();
            $present = $records->where('status', 'present')->count();
            $late = $records->where('status', 'late')->count();
            $excused = $records->where('status', 'excused')->count();
            $absent = $records->where('status', 'absent')->count();

            $score = $present + (0.75 * $late) + $excused;
            $percent = $total > 0 ? round(($score / $total) * 100, 1) : 0;

            $progress[$course->id] = compact('total', 'present', 'late', 'excused', 'absent', 'percent');
        }

        return view('student.attendance.index', compact('student', 'courses', 'progress'));
    }

    public function show(Request $request, Course $course)
    {
        $student = $this->currentStudent();

        // ✅ Ensure student is enrolled (approved) using enrolledCourses()
        $isEnrolled = $student->enrolledCourses()
            ->where('courses.id', $course->id)
            ->wherePivot('enroll_status', 'approved')
            ->exists();

        abort_unless($isEnrolled, 403);

        $from = $request->filled('from') ? date('Y-m-d', strtotime($request->from)) : null;
        $to   = $request->filled('to') ? date('Y-m-d', strtotime($request->to)) : null;

        $query = AttendanceRecord::query()
            ->where('student_id', $student->id)
            ->whereHas('session', function ($q) use ($course, $from, $to) {
                $q->where('course_id', $course->id);

                if ($from) $q->whereDate('attendance_date', '>=', $from);
                if ($to) $q->whereDate('attendance_date', '<=', $to);
            })
            ->with(['session' => function ($q) {
                $q->orderBy('attendance_date', 'desc');
            }])
            ->orderByDesc(
                AttendanceSession::select('attendance_date')
                    ->whereColumn('attendance_sessions.id', 'attendance_records.attendance_session_id')
                    ->limit(1)
            );

        $records = $query->paginate(20);

        $all = AttendanceRecord::query()
            ->where('student_id', $student->id)
            ->whereHas('session', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })
            ->pluck('status');

        $summary = [
            'total' => $all->count(),
            'present' => $all->filter(fn ($s) => $s === 'present')->count(),
            'late' => $all->filter(fn ($s) => $s === 'late')->count(),
            'excused' => $all->filter(fn ($s) => $s === 'excused')->count(),
            'absent' => $all->filter(fn ($s) => $s === 'absent')->count(),
        ];

        $score = $summary['present'] + (0.75 * $summary['late']) + $summary['excused'];
        $summary['percent'] = $summary['total'] > 0 ? round(($score / $summary['total']) * 100, 1) : 0;

        return view('student.attendance.show', compact('student', 'course', 'records', 'summary', 'from', 'to'));
    }
}
