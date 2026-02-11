<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\CourseEnroll;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class InstructorAssignedCourse extends Controller
{
    public function index()
    {
        $user = Auth::user();
        abort_if(!$user, 403);

        // assigned_courses.instructor_id references users.id (role = instructor)
        $courses = Course::whereHas('assigned_courses', function ($query) use ($user) {
            $query->where('instructor_id', $user->instructor->id);
        })->paginate(5);

        return view('instructor_assigned_course.index', compact('courses'));
    }

    public function show(Course $course)
    {
        return view('instructor_assigned_course.show', compact('course'));
    }

    public function students(Course $course)
    {
        $user = Auth::user();
        abort_if(!$user, 403);

        // Ensure this instructor is assigned to the course
        abort_if(
            !$course->assigned_courses()
                ->where('course_id',$course->id)
                ->exists(),
            403
        );

        // Use Course model relation: enrollments()
        $enrollments = $course->enrollments()->where('course_id',$course->id)
            ->paginate(10);

        return view('instructor_assigned_course.students', compact('course', 'enrollments'));
    }

    public function studentShow(Course $course, Student $student)
    {
        $user = Auth::user();
        abort_if(!$user, 403);

        // Ensure this instructor is assigned to the course
        abort_if(
            !$course->assigned_courses()
                ->where('instructor_id', $user->instructor->id)
                ->exists(),
            403
        );

        // Ensure student is enrolled in THIS course
        abort_if(
            !$course->enrollments()
                ->where('student_id', $student->id)
                ->exists(),
            404
        );

        $student->load('user');

        // Enrollment info for THIS course
        $enrollment = $course->enrollments()
            ->where('student_id', $student->id)
            ->first();

        /**
         * Module 1: Courses student is enrolled in
         * SECURITY: show only courses assigned to this instructor
         * If you want to show all enrolled courses for the student, remove the whereHas('assigned_courses'...) part.
         */
        $studentCourses = Course::query()
            ->whereHas('enrollments', function ($q) use ($student) {
                $q->where('student_id', $student->id)
                    ->where('enroll_status', 'approved'); // if your pivot has enroll_status
            })
            ->whereHas('assigned_courses', function ($q) use ($user) {
                $q->where('instructor_id', $user->instructor->id);
            })
            ->withCount('enrollments')
            ->orderBy('name')
            ->get();

        /**
         * Module 2: Attendance report for this student in the CURRENT course
         */

        // Records list (paginated) + include session (so we can show attendance_date)
        $records = AttendanceRecord::query()
            ->where('student_id', $student->id)
            ->whereHas('session', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })
            ->with(['session' => function ($q) {
                $q->orderBy('attendance_date', 'desc');
            }])
            ->orderByDesc(
                AttendanceSession::select('attendance_date')
                    ->whereColumn('attendance_sessions.id', 'attendance_records.attendance_session_id')
                    ->limit(1)
            )
            ->paginate(10);

        // Summary (not paginated)
        $allStatuses = AttendanceRecord::query()
            ->where('student_id', $student->id)
            ->whereHas('session', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })
            ->pluck('status');

        $summary = [
            'total'   => $allStatuses->count(),
            'present' => $allStatuses->filter(fn ($s) => $s === 'present')->count(),
            'late'    => $allStatuses->filter(fn ($s) => $s === 'late')->count(),
            'excused' => $allStatuses->filter(fn ($s) => $s === 'excused')->count(),
            'absent'  => $allStatuses->filter(fn ($s) => $s === 'absent')->count(),
        ];

        $score = $summary['present'] + (0.75 * $summary['late']) + $summary['excused'];
        $summary['percent'] = $summary['total'] > 0 ? round(($score / $summary['total']) * 100, 1) : 0;

        return view('instructor_assigned_course.student_show', compact(
            'course',
            'student',
            'enrollment',
            'studentCourses',
            'records',
            'summary'
        ));
    }



    public function completeEnroll(Course $course, string $enroll)
    {
        $enrollRow = CourseEnroll::findOrFail($enroll);

        abort_unless((int) $enrollRow->course_id === (int) $course->id, 404);

        // already completed? just return
        if ($enrollRow->completed_at) {
            return back()->with('success', 'Already completed.');
        }

        $enrollRow->update([
            'completed_at' => now(),
            'completed_by' => auth()->id(),
            'certificate_no' => $this->generateCertificateNo(),
            'certificate_issued_at' => now(),
        ]);

        return back()->with('success', 'Student marked as completed. Certificate enabled.');
    }

    private function generateCertificateNo(): string
    {
        // Unique-ish, readable: CERT-2026-XXXXXX
        do {
            $no = 'CERT-' . now()->format('Y') . '-' . strtoupper(Str::random(6));
        } while (CourseEnroll::where('certificate_no', $no)->exists());

        return $no;
    }




}
