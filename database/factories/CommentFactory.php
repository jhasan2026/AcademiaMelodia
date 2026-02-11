<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    protected $model = Comment::class;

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

        $user = User::query()->inRandomOrder()->first()
            ?? User::factory()->create();

        return [
            'course_id' => $course->id,
            'user_id'   => $user->id,
            'comment'   => $this->faker->paragraph(),
            'rating'    => $this->faker->numberBetween(1, 5), // rating 1–5
        ];
    }
}
