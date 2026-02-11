<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Notes (SQLite):
     * - Avoid enum() for compatibility; use string + comment and validate in app.
     * - Ensure foreign key is created properly with constrained().
     */
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            // If this is the admin/instructor who created the course
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();

            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('duration_week');
            $table->string('instrument_name');
            $table->string('instrument_image')->nullable();

            // SQLite: prefer decimal over float for stable storage
            $table->decimal('rating', 3, 2)->default(0);

            $table->unsignedInteger('payment');
            $table->unsignedInteger('room_number')->nullable();

            // SQLite-friendly: string instead of enum
            $table->string('course_level')->comment('beginner|intermediate|advanced');

            $table->timestamps();

            // Helpful indexes (optional, minimal impact)
            $table->index('course_level');
            $table->index('instrument_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
