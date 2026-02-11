<?php

namespace Database\Seeders;

use App\Models\AssignedCourse;
use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Database\Seeder;

class AssignedCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure at least one instructor exists
        $instructor = Instructor::query()->inRandomOrder()->first()
            ?? Instructor::factory()->create();

        // Get some courses (adjust limit if you want more)
        $courses = Course::query()->take(2)->get();

        foreach ($courses as $course) {
            AssignedCourse::firstOrCreate(
                [
                    'course_id'     => $course->id,
                    'instructor_id' => $instructor->user_id, // matches assigned_courses FK
                ]
            );
        }
    }
}
