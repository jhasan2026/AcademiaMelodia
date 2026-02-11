<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Notes (SQLite):
     * - enum() replaced with string() for SQLite compatibility.
     * - Question type validation should be handled at application level.
     * - JSON column is supported by SQLite (stored as TEXT internally).
     */
    public function up(): void
    {
        Schema::create('assignment_questions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')
                ->constrained()
                ->cascadeOnDelete();

            // SQLite-friendly type field
            $table->string('type')
                ->comment('mcq|tf|short');

            $table->text('prompt');

            // For MCQ options (stored as JSON)
            $table->json('options')->nullable();

            // Correct answer (string covers all question types)
            $table->string('correct_answer')->nullable();

            $table->unsignedInteger('points')->default(1);

            $table->timestamps();

            // Helpful index
            $table->index('assignment_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignment_questions');
    }
};
