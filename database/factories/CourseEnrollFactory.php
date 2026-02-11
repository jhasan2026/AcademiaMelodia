<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\CourseEnroll;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseEnroll>
 */
class CourseEnrollFactory extends Factory
{
    protected $model = CourseEnroll::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Ensure related records exist (seed/test safe)
        $course = Course::query()->inRandomOrder()->first()
            ?? Course::factory()->create();

        $student = Student::query()->inRandomOrder()->first()
            ?? Student::factory()->create();

        return [
            'course_id'     => $course->id,
            'student_id'    => $student->id,
            // must match enum in migration: pending|approved|rejected
            'enroll_status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
        ];
    }
}
