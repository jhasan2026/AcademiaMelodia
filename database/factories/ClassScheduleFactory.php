<?php

namespace Database\Factories;

use App\Models\ClassSchedule;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassScheduleFactory extends Factory
{
    protected $model = ClassSchedule::class;

    public function definition(): array
    {
        $starts = $this->faker->dateTimeBetween('+1 day', '+30 days');
        $ends = (clone $starts);
        $ends->modify('+1 hour');

        return [
            'course_id' => Course::factory(),
            'created_by' => User::factory(),

            'title' => $this->faker->sentence(3),
            'provider' => $this->faker->randomElement(['zoom', 'google_meet', 'teams', 'other']),
            'meeting_url' => $this->faker->url(),
            'meeting_id' => (string) $this->faker->numberBetween(100000000, 999999999),
            'passcode' => (string) $this->faker->numberBetween(100000, 999999),

            'starts_at' => $starts,
            'ends_at' => $ends,

            'notes' => $this->faker->optional()->sentence(12),
        ];
    }
}
