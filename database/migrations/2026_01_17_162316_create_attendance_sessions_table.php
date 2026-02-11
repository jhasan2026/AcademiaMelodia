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
     * - Attendance sessions are created per course per date.
     * - `marked_by` references a user (role = instructor).
     * - SQLite-safe foreign keys and indexing applied.
     */
    public function up(): void
    {
        Schema::create('attendance_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Course::class)
                ->constrained()
                ->cascadeOnDelete();

            $table->date('attendance_date');

            // Instructor (user) who marked attendance
            $table->foreignId('marked_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('note')->nullable();
            $table->timestamps();

            // Prevent duplicate attendance sessions for same course & date
            $table->unique(['course_id', 'attendance_date']);

            // Helpful indexes
            $table->index('marked_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_sessions');
    }
};
