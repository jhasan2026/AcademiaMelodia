<?php

namespace Database\Factories;

use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AttendanceSession>
 */
class AttendanceSessionFactory extends Factory
{
    protected $model = AttendanceSession::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id'        => Course::factory(),
            'attendance_date'  => now()->subDays(rand(0, 10))->toDateString(),
            'marked_by'        => User::factory(),
            'note'             => $this->faker->sentence(),
        ];
    }
}
