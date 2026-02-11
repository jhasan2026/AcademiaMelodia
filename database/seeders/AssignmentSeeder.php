<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\AssignmentQuestion;
use App\Models\LessonMaterial;
use App\Models\User;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    public function run(): void
    {
        // Pick an instructor/admin as created_by (fallback to first user)
        $teacherId = User::query()
            ->whereIn('role', ['admin', 'instructor'])
            ->value('id')
            ?? User::query()->value('id');

        // If there are no users at all, create an instructor user
        if (!$teacherId) {
            $teacherId = User::factory()->create(['role' => 'instructor'])->id;
        }

        LessonMaterial::query()->get()->each(function (LessonMaterial $material) use ($teacherId) {
            // If you re-run seeding, avoid duplicates per lesson
            if (Assignment::query()->where('lesson_id', $material->id)->exists()) {
                return;
            }

            $count = rand(2, 5);

            $assignments = Assignment::factory()
                ->count($count)
                ->create([
                    'lesson_id'   => $material->id,
                    'created_by'  => $teacherId,
                ]);

            foreach ($assignments as $a) {
                if ($a->type === 'quiz') {
                    AssignmentQuestion::factory()
                        ->count(rand(3, 8))
                        ->create(['assignment_id' => $a->id]);
                }
            }
        });
    }
}
