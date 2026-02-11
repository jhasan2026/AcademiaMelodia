<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ConversationFactory extends Factory
{
    protected $model = Conversation::class;

    public function definition(): array
    {
        return [
            'is_group' => false,
            'name' => null,
            'avatar_path' => null,
            'created_by' => User::inRandomOrder()->value('id'),
            'last_message_at' => null,
        ];
    }

    public function group(): static
    {
        return $this->state(fn () => [
            'is_group' => true,
            'name' => $this->faker->words(3, true),
        ]);
    }
}
