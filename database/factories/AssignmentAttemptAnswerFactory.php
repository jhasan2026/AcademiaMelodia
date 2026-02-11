<?php

namespace Database\Factories;

use App\Models\AssignmentAttempt;
use App\Models\AssignmentAttemptAnswer;
use App\Models\AssignmentQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssignmentAttemptAnswer>
 */
class AssignmentAttemptAnswerFactory extends Factory
{
    protected $model = AssignmentAttemptAnswer::class;

    public function definition(): array
    {
        return [
            'assignment_attempt_id'  => AssignmentAttempt::factory(),
            'assignment_question_id' => AssignmentQuestion::factory(),
            'answer'                 => null,
            'option_key'             => 'A',
            'is_correct'             => true,
            'earned_points'          => 10,
        ];
    }
}
