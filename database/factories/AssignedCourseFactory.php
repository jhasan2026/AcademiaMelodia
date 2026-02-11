<?php

namespace Database\Factories;

use App\Models\AssignedCourse;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssignedCourse>
 */
class AssignedCourseFactory extends Factory
{
    protected $model = AssignedCourse::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Ensure required related records exist
        $course = Course::query()->inRandomOrder()->first()
            ?? Course::factory()->create();

        $instructorUser = User::query()
            ->where('role', 'instructor')
            ->inRandomOrder()
            ->first()
            ?? User::factory()->create(['role' => 'instructor']);

        return [
            'course_id'     => $course->id,
            // assigned_courses.instructor_id references users.id
            'instructor_id' => $instructorUser->id,
        ];
    }
}
