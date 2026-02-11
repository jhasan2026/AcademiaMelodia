<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\AssignmentQuestion;
use App\Models\LessonMaterial;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuizAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure a lesson material exists (assignment requires lesson_id)
        $lesson = LessonMaterial::query()->first()
            ?? LessonMaterial::factory()->create();

        // Pick an instructor/admin as creator (fallback-safe)
        $creator = User::query()
            ->whereIn('role', ['admin', 'instructor'])
            ->first()
            ?? User::factory()->create(['role' => 'instructor']);

        // Create a published quiz assignment
        $quiz = Assignment::factory()
            ->quiz()
            ->create([
                'lesson_id'    => $lesson->id,
                'created_by'   => $creator->id,
                'is_published' => true,
            ]);

        // Attach questions
        AssignmentQuestion::factory()
            ->count(10)
            ->create([
                'assignment_id' => $quiz->id,
            ]);
    }
}
