<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Student;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Notes (SQLite):
     * - enum() replaced with string() for SQLite compatibility.
     * - Status values enforced at application/validation level.
     */
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('attendance_session_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignIdFor(Student::class)
                ->constrained()
                ->cascadeOnDelete();

            // SQLite-friendly status column
            $table->string('status')
                ->default('absent')
                ->comment('present|absent|late|excused');

            $table->time('check_in_time')->nullable();
            $table->text('remark')->nullable();
            $table->timestamps();

            // Prevent duplicate attendance per student per session
            $table->unique(['attendance_session_id', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
