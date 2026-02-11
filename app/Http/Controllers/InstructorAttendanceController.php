<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\AssignedCourse;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InstructorAttendanceController extends Controller
{
    /**
     * Ensure the current user is an instructor and is assigned to this course.
     *
     * Notes:
     * - assigned_courses.instructor_id references users.id (role = instructor)
     * - attendance_sessions stores course_id (not assigned_course_id)
     */
    protected function ensureInstructorAssigned(Course $course): AssignedCourse
    {
        $user = auth()->user();
        abort_unless($user, 403, 'Unauthorized.');

        // Instructor profile must exist (created via observer)
        abort_unless($user->instructor, 403, 'Instructor profile not found.');

        return AssignedCourse::where('course_id', $course->id)
            ->where('instructor_id', $user->instructor->id) // IMPORTANT: users.id
            ->firstOrFail();
    }

    public function index(Request $request, Course $course)
    {
        $assignedCourse = $this->ensureInstructorAssigned($course);

        $date = $request->filled('date')
            ? date('Y-m-d', strtotime($request->date))
            : now()->toDateString();

        $students = $course->approvedStudents()
            ->with('user')
            ->orderBy('students.id')
            ->get();

        $session = AttendanceSession::where('course_id', $course->id)
            ->whereDate('attendance_date', $date)
            ->with('records')
            ->first();

        $existing = [];
        if ($session) {
            foreach ($session->records as $r) {
                $existing[$r->student_id] = [
                    'status' => $r->status,
                    'remark' => $r->remark,
                    'check_in_time' => $r->check_in_time,
                ];
            }
        }

        return view('instructor.attendance.index', compact(
            'course',
            'assignedCourse',
            'students',
            'date',
            'session',
            'existing'
        ));
    }

    public function store(Request $request, Course $course)
    {
        $assignedCourse = $this->ensureInstructorAssigned($course);

        $validated = $request->validate([
            'attendance_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:2000'],
            'attendance' => ['required', 'array'],
            'attendance.*.status' => ['required', 'in:present,absent,late,excused'],
            'attendance.*.remark' => ['nullable', 'string', 'max:1000'],
            'attendance.*.check_in_time' => ['nullable', 'date_format:H:i'],
        ]);

        // Normalize to DATE string for your unique(course_id, attendance_date)
        $date = \Carbon\Carbon::parse($validated['attendance_date'])->toDateString();

        $studentIds = array_map('intval', array_keys($validated['attendance']));

        $approvedIds = $course->approvedStudents()
            ->whereIn('students.id', $studentIds)
            ->pluck('students.id')
            ->all();

        $approvedSet = array_flip($approvedIds);

        DB::transaction(function () use ($course, $date, $validated, $approvedSet) {

            // ✅ Atomic upsert prevents UNIQUE constraint crash
            DB::table('attendance_sessions')->upsert(
                [[
                    'course_id' => $course->id,
                    'attendance_date' => $date,
                    'marked_by' => auth()->id(),
                    'note' => $validated['note'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]],
                ['course_id', 'attendance_date'],          // unique index columns
                ['marked_by', 'note', 'updated_at']        // columns to update
            );

            // Fetch the session row (now guaranteed to exist)
            $session = AttendanceSession::where('course_id', $course->id)
                ->whereDate('attendance_date', $date)
                ->firstOrFail();

            foreach ($validated['attendance'] as $studentId => $row) {
                $studentId = (int) $studentId;

                if (!isset($approvedSet[$studentId])) {
                    continue;
                }

                AttendanceRecord::updateOrCreate(
                    [
                        'attendance_session_id' => $session->id,
                        'student_id' => $studentId,
                    ],
                    [
                        'status' => $row['status'],
                        'remark' => $row['remark'] ?? null,
                        'check_in_time' => $row['check_in_time'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->back()
            ->with('success', 'Attendance saved successfully.');
    }

}
