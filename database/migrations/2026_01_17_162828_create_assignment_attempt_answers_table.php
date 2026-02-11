<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// database/migrations/2026_01_10_100002_create_assignment_attempt_answers_table.php

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Notes:
     * - Stores per-question answers for each assignment attempt.
     * - Supports MCQ, true/false, and short-answer types.
     * - SQLite-safe foreign keys and constraints.
     */
    public function up(): void
    {
        Schema::create('assignment_attempt_answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_attempt_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('assignment_question_id')
                ->constrained('assignment_questions')
                ->cascadeOnDelete();

            // For short / true-false answers
            $table->text('answer')->nullable();

            // For MCQ (stores option key/index)
            $table->string('option_key')->nullable();

            $table->boolean('is_correct')->nullable();
            $table->unsignedInteger('earned_points')->default(0);

            $table->timestamps();

            // One answer per question per attempt
            $table->unique(
                ['assignment_attempt_id', 'assignment_question_id'],
                'attempt_question_unique'
            );

            // Helpful index
            $table->index('assignment_attempt_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignment_attempt_answers');
    }
};
