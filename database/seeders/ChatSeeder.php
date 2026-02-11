<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChatSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        if ($users->count() < 3) {
            $this->command->warn('Not enough users to seed chat.');
            return;
        }

        /* ------------------------------
         | 1️⃣ Direct (1:1) conversations
         ------------------------------*/
        $users->shuffle()->chunk(2)->each(function ($pair) {
            $pair = $pair->values(); // ✅ reindex keys to 0,1

            if ($pair->count() < 2) return;

            DB::transaction(function () use ($pair) {
                $u1 = $pair->get(0);
                $u2 = $pair->get(1);

                $conversation = Conversation::create([
                    'is_group' => false,
                    'created_by' => $u1->id,
                ]);

                $conversation->participants()->attach([
                    $u1->id => ['last_read_at' => now()],
                    $u2->id => ['last_read_at' => now()->subMinutes(rand(5, 60))],
                ]);

                $messages = Message::factory()
                    ->count(rand(5, 15))
                    ->make([
                        'conversation_id' => $conversation->id,
                    ]);

                foreach ($messages as $msg) {
                    $msg->sender_id = collect([$u1->id, $u2->id])->random();
                    $msg->save();
                }

                $conversation->update([
                    'last_message_at' => $conversation->messages()->latest()->value('created_at'),
                ]);
            });
        });


        /* ------------------------------
         | 2️⃣ Group conversations
         ------------------------------*/
        Conversation::factory()
            ->count(2)
            ->group()
            ->create()
            ->each(function ($conversation) use ($users) {

                $members = $users->random(rand(3, min(6, $users->count())));

                $conversation->participants()->attach(
                    $members->mapWithKeys(fn ($u) => [
                        $u->id => [
                            'role' => 'member',
                            'last_read_at' => now()->subMinutes(rand(1, 120)),
                        ]
                    ])
                );

                $messages = Message::factory()
                    ->count(rand(10, 25))
                    ->make([
                        'conversation_id' => $conversation->id,
                    ]);

                foreach ($messages as $msg) {
                    $msg->sender_id = $members->random()->id;
                    $msg->save();
                }

                $conversation->update([
                    'last_message_at' => $conversation->messages()->latest()->value('created_at'),
                ]);
            });

        $this->command->info('✅ Chat conversations & messages seeded successfully.');
    }
}
