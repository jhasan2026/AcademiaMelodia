<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// database/migrations/2026_01_10_100001_create_assignment_attempts_table.php

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Notes:
     * - `user_id` refers to users table (role = student).
     * - Designed to support multiple attempts per assignment per student.
     * - Fully compatible with SQLite.
     */
    public function up(): void
    {
        Schema::create('assignment_attempts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')
                ->constrained()
                ->cascadeOnDelete();

            // Student user
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();

            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('max_score')->default(0);

            $table->boolean('is_late')->default(false);

            $table->timestamps();

            // Common lookup index
            $table->index(['assignment_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignment_attempts');
    }
};
