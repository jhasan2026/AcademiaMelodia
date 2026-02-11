<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Course;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Notes:
     * - Uses foreignIdFor() with constrained() for proper FK handling.
     * - Safe for SQLite.
     */
    public function up(): void
    {
        Schema::create('course_topics', function (Blueprint $table) {
            $table->id();
            $table->string('topic');

            // Each topic belongs to a course
            $table->foreignIdFor(Course::class)
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamps();

            // Optional but useful for lookups
            $table->index('course_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_topics');
    }
};
