<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnroll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseEnrollController extends Controller
{
    public function create(Course $course)
    {
        return view('course_enroll.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $user = Auth::user();
        abort_if(!$user || !$user->student, 403);

        // Prevent duplicate enrollment requests
        $exists = CourseEnroll::where('course_id', $course->id)
            ->where('student_id', $user->student->id)
            ->exists();

        if ($exists) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'You already requested enrollment for this course.');
        }

        CourseEnroll::create([
            'course_id'      => $course->id,
            'student_id'     => $user->student->id,
            'enroll_status'  => 'pending',
        ]);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Enrollment request sent successfully.');
    }

    public function index()
    {
        $user = Auth::user();
        abort_if(!$user || !$user->student, 403);

        $courses = Course::whereHas('enrollments', function ($query) use ($user) {
            $query->where('student_id', $user->student->id)
                ->where('enroll_status', 'approved');
        })
            ->latest()->paginate(25);

        return view('course_enroll.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $user = Auth::user();

        return view('course_enroll.show', compact('course', 'user'));
    }

    /**
     * Admin view: list all enrollment requests.
     */
    public function enroll()
    {
        $course_enrolments = CourseEnroll::with(['course', 'student.user'])
            ->orderByRaw("
                CASE enroll_status
                    WHEN 'pending' THEN 1
                    WHEN 'approved' THEN 2
                    WHEN 'rejected' THEN 3
                    ELSE 4
                END
            ")
            ->get();

        return view('course_enroll.enroll', compact('course_enrolments'));
    }

    public function approve(CourseEnroll $courseEnroll)
    {
        if ($courseEnroll->enroll_status !== 'pending') {
            return back()->with('error', 'Enrollment already processed.');
        }

        $courseEnroll->update([
            'enroll_status' => 'approved',
        ]);

        return back()->with('success', 'Enrollment approved successfully.');
    }

    public function reject(CourseEnroll $courseEnroll)
    {
        if ($courseEnroll->enroll_status !== 'pending') {
            return back()->with('error', 'Enrollment already processed.');
        }

        $courseEnroll->update([
            'enroll_status' => 'rejected',
        ]);

        return back()->with('success', 'Enrollment rejected.');
    }

    public function course_materials(Course $course)
    {
        $user = Auth::user();
        abort_if(!$user || !$user->student, 403);

        $studentId = $user->student->id;
        $userId = $user->id;

        // Security: ensure the student is approved in this course
        $isApproved = CourseEnroll::where('course_id', $course->id)
            ->where('student_id', $studentId)
            ->where('enroll_status', 'approved')
            ->exists();

        abort_unless($isApproved, 403);

        $materials = $course->lessonMaterials()
            ->latest()
            ->get();

        $assignments = $course->assignments()
            ->with(['lesson', 'questions'])
            ->latest()
            ->get()
            ->map(function ($a) use ($userId) {
                $a->my_submission = $a->submissions()
                    ->where('student_id', $userId)
                    ->first();

                return $a;
            });

        return view('course_enroll.course_materials', compact('course', 'materials', 'assignments'));
    }
}
