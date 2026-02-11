<?php

namespace Database\Factories;

use App\Models\Instructor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Instructor>
 */
class InstructorFactory extends Factory
{
    protected $model = Instructor::class;

    public function definition(): array
    {
        // Ensure linked user has instructor role (important for your logic)
        $user = User::query()
            ->where('role', 'instructor')
            ->inRandomOrder()
            ->first()
            ?? User::factory()->create(['role' => 'instructor']);

        return [
            'user_id'          => $user->id,
            'bio'              => $this->faker->paragraph(),
            'specialization'   => $this->faker->words(3, true),
            'experience_years' => $this->faker->numberBetween(1, 20),
            'profile_pic'      => 'images/default.jpg',
        ];
    }
}
