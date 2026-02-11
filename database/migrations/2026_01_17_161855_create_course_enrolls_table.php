<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Course;
use App\Models\Student;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Notes (SQLite):
     * - enum() replaced with string() for compatibility.
     * - Explicit constrained() added for foreign keys.
     */
    public function up(): void
    {
        Schema::create('course_enrolls', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Course::class)
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignIdFor(Student::class)
                ->constrained()
                ->cascadeOnDelete();

            // SQLite-friendly status field
            $table->string('enroll_status')
                ->default('pending')
                ->comment('pending|approved|rejected');

            $table->timestamps();

            // Prevent duplicate enrollment requests
            $table->unique(['course_id', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_enrolls');
    }
};
