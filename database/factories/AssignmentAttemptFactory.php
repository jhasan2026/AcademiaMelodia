<?php

namespace Database\Factories;

use App\Models\Assignment;
use App\Models\AssignmentAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssignmentAttempt>
 */
class AssignmentAttemptFactory extends Factory
{
    protected $model = AssignmentAttempt::class;

    public function definition(): array
    {
        return [
            'assignment_id' => Assignment::factory(),
            'user_id'       => User::factory(),
            'started_at'    => now(),
            'submitted_at'  => now()->addMinutes(5),
            'score'         => 80,
            'max_score'     => 100,
            'is_late'       => false,
        ];
    }
}
