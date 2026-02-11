<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\CourseTopic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseTopic>
 */
class CourseTopicFactory extends Factory
{
    protected $model = CourseTopic::class;

    public function definition(): array
    {
        // Ensure a course exists (seed/test safe)
        $course = Course::query()->inRandomOrder()->first()
            ?? Course::factory()->create();

        return [
            'topic'     => $this->faker->sentence(3),
            'course_id' => $course->id,
        ];
    }
}
