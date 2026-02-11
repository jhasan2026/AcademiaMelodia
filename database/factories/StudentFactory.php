<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        return [
            'gender'        => $this->faker->randomElement(['male', 'female']),
            'date_of_birth' => $this->faker->date('Y-m-d', '-18 years'),
            'profile_pic'   => 'images/default.jpg',
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Student $student) {
            if (! $student->user_id) {
                $user = User::factory()->student()->create();
                $student->user()->associate($user);
            }
        });
    }
}
