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
     * - Instructors are assumed to be users with role = instructor.
     * - Foreign keys are explicitly constrained for SQLite compatibility.
     */
    public function up(): void
    {
        Schema::create('assigned_courses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_id')
                ->constrained()
                ->cascadeOnDelete();

            // Refers to users table (role = instructor)
            $table->foreignId('instructor_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

            // Prevent assigning the same instructor to the same course twice
            $table->unique(['course_id', 'instructor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assigned_courses');
    }
};
