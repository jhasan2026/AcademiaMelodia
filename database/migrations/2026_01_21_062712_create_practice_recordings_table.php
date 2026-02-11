<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('practice_recordings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained('lesson_materials')->nullOnDelete();

            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();

            $table->string('title')->nullable();
            $table->text('notes')->nullable();

            $table->string('audio_path');
            $table->string('audio_original_name')->nullable();
            $table->unsignedBigInteger('audio_size_bytes')->nullable();
            $table->string('audio_mime')->nullable();

            // Rating + feedback
            $table->unsignedInteger('rating')->nullable()->comment('1-5 or 1-10 based on your UI');
            $table->text('feedback')->nullable();
            $table->foreignId('rated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('rated_at')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['course_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_recordings');
    }
};
