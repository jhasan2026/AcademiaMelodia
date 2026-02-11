<?php

namespace Database\Factories;

use App\Models\Assignment;
use App\Models\AssignmentQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssignmentQuestion>
 */
class AssignmentQuestionFactory extends Factory
{
    protected $model = AssignmentQuestion::class;

    public function definition(): array
    {
        $qType = $this->faker->randomElement(['mcq', 'tf', 'short']);

        // Ensure an assignment exists (seed/test safe)
        $assignment = Assignment::query()->inRandomOrder()->first()
            ?? Assignment::factory()->create();

        // MCQ: options stored as JSON and correct_answer stores the option key/index
        if ($qType === 'mcq') {
            $options = [
                'A' => $this->faker->sentence(3),
                'B' => $this->faker->sentence(3),
                'C' => $this->faker->sentence(3),
                'D' => $this->faker->sentence(3),
            ];

            $correctKey = $this->faker->randomElement(array_keys($options));

            return [
                'assignment_id'   => $assignment->id,
                'type'            => 'mcq',
                'prompt'          => $this->faker->sentence(10),
                'options'         => $options,
                'correct_answer'  => $correctKey,
                'points'          => $this->faker->numberBetween(1, 5),
            ];
        }

        if ($qType === 'tf') {
            $correct = $this->faker->randomElement(['true', 'false']);

            return [
                'assignment_id'   => $assignment->id,
                'type'            => 'tf',
                'prompt'          => $this->faker->sentence(10),
                'options'         => null,
                'correct_answer'  => $correct,
                'points'          => $this->faker->numberBetween(1, 5),
            ];
        }

        // short answer (manual grading)
        return [
            'assignment_id'   => $assignment->id,
            'type'            => 'short',
            'prompt'          => $this->faker->sentence(10),
            'options'         => null,
            'correct_answer'  => null,
            'points'          => $this->faker->numberBetween(1, 5),
        ];
    }

    public function mcq(): static
    {
        return $this->state(function () {
            $options = [
                'A' => $this->faker->sentence(3),
                'B' => $this->faker->sentence(3),
                'C' => $this->faker->sentence(3),
                'D' => $this->faker->sentence(3),
            ];

            return [
                'type'           => 'mcq',
                'options'        => $options,
                'correct_answer' => $this->faker->randomElement(array_keys($options)),
            ];
        });
    }

    public function tf(): static
    {
        return $this->state(fn () => [
            'type'           => 'tf',
            'options'        => null,
            'correct_answer' => $this->faker->randomElement(['true', 'false']),
        ]);
    }

    public function short(): static
    {
        return $this->state(fn () => [
            'type'           => 'short',
            'options'        => null,
            'correct_answer' => null,
        ]);
    }
}
