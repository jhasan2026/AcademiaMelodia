<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Notes:
     * - `student_id` references users table (role = student).
     * - JSON is supported by SQLite (stored as TEXT).
     * - One submission per student per assignment enforced.
     */
    public function up(): void
    {
        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')
                ->constrained()
                ->cascadeOnDelete();

            // Student user (role = student)
            $table->foreignId('student_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Quiz answers (JSON)
            $table->json('answers')->nullable();

            // Audio submission fields
            $table->string('audio_path')->nullable();
            $table->string('audio_original_name')->nullable();
            $table->unsignedBigInteger('audio_size_bytes')->nullable();
            $table->string('audio_mime')->nullable();

            // Grading
            $table->unsignedInteger('score')->nullable();
            $table->text('feedback')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('graded_at')->nullable();

            $table->timestamps();

            // Prevent duplicate submissions
            $table->unique(['assignment_id', 'student_id']);

            // Helpful indexes
            $table->index('student_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignment_submissions');
    }
};
