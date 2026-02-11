<?php

namespace Database\Seeders;

use App\Models\AssignedCourse;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\CourseEnroll;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /**
         * Ensure a course exists
         */
        $course = Course::query()->first()
            ?? Course::factory()->create();

        /**
         * Ensure an instructor user exists (role-safe)
         */
        $instructorUser = User::query()
            ->where('role', 'instructor')
            ->first()
            ?? User::factory()->create([
                'role'  => 'instructor',
                'email' => 'instructor@test.com',
            ]);

        /**
         * Assign course to instructor (avoid duplicates)
         * NOTE: assigned_courses.instructor_id references users.id
         */
        AssignedCourse::firstOrCreate([
            'course_id'     => $course->id,
            'instructor_id' => $instructorUser->id,
        ]);

        /**
         * Create students (profiles + users handled by factory/observer)
         */
        $students = Student::factory()->count(20)->create();

        /**
         * Enroll students (approved)
         */
        foreach ($students as $student) {
            CourseEnroll::firstOrCreate(
                [
                    'course_id'  => $course->id,
                    'student_id' => $student->id,
                ],
                [
                    'enroll_status' => 'approved',
                ]
            );
        }

        /**
         * Attendance sessions (last 5 days)
         */
        for ($i = 0; $i < 5; $i++) {
            $session = AttendanceSession::create([
                'course_id'       => $course->id,
                'attendance_date' => now()->subDays($i)->toDateString(),
                'marked_by'       => $instructorUser->id,
            ]);

            foreach ($students as $student) {
                AttendanceRecord::create([
                    'attendance_session_id' => $session->id,
                    'student_id'            => $student->id,
                    'status'                => collect(['present', 'absent', 'late', 'excused'])->random(),
                ]);
            }
        }
    }
}
