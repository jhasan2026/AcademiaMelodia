<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseEnroll;
use App\Models\Student;
use Illuminate\Database\Seeder;

class CourseEnrollSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure at least 2 students exist
        $students = Student::query()->orderBy('id')->take(2)->get();
        if ($students->count() < 2) {
            Student::factory()->count(2 - $students->count())->create();
            $students = Student::query()->orderBy('id')->take(2)->get();
        }

        $student1Id = (int) $students[0]->id;
        $student2Id = (int) $students[1]->id;

        // Ensure at least 10 courses exist
        $needed = 10;
        $existing = Course::query()->count();
        if ($existing < $needed) {
            Course::factory()->count($needed - $existing)->create();
        }

        $courseIds = Course::query()->orderBy('id')->pluck('id')->values();

        $assignUnique = function (int $studentId, array $statusToCount) use ($courseIds): void {
            // Pick unique course IDs for this student
            $totalNeeded = array_sum($statusToCount);
            $picked = $courseIds->shuffle()->take($totalNeeded)->values();

            $cursor = 0;
            foreach ($statusToCount as $status => $count) {
                $ids = $picked->slice($cursor, $count)->all();
                $cursor += $count;

                foreach ($ids as $courseId) {
                    // create only once (no duplicates for same student+course)
                    CourseEnroll::firstOrCreate(
                        ['student_id' => $studentId, 'course_id' => $courseId],
                        ['enroll_status' => $status]
                    );
                }
            }
        };

        // STUDENT 1: 2 pending, 2 approved, 1 rejected (all unique courses)
        $assignUnique($student1Id, [
            'pending'  => 2,
            'approved' => 2,
            'rejected' => 1,
        ]);

        // STUDENT 2: 2 approved, 3 rejected (all unique courses)
        $assignUnique($student2Id, [
            'approved' => 2,
            'rejected' => 3,
        ]);

        // Force: Student 1 must be enrolled in FIRST course (approved)
        $firstCourseId = (int) ($courseIds->first() ?? 0);
        if ($firstCourseId > 0) {
            CourseEnroll::updateOrCreate(
                ['student_id' => $student1Id, 'course_id' => $firstCourseId],
                ['enroll_status' => 'approved']
            );
        }
    }
}
