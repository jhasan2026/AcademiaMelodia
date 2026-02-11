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
     * - Avoid enum() for compatibility; use string + comment and validate at app level.
     * - Foreign key drop order matters; drop child tables first in down().
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');

            // SQLite-friendly: use string instead of enum
            $table->string('role')->comment('admin|instructor|student');

            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();

            // Keep nullable; add FK for integrity (null on user delete)
            $table->foreignId('user_id')->nullable()->index()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // SQLite-friendly: use string instead of enum
            $table->string('gender')->default('male')->comment('male|female|other');

            // Avoid default date if you prefer nullable; keeping your idea intact
            $table->date('date_of_birth')->default('2000-01-01');

            // Default empty string is fine; nullable optional
            $table->string('profile_pic')->nullable()->default('');

            $table->timestamps();
        });

        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('bio')->nullable();
            $table->text('specialization')->nullable();
            $table->unsignedInteger('experience_years')->nullable();
            $table->string('profile_pic')->nullable()->default('');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * Drop in reverse order of creation to satisfy SQLite FK constraints.
     */
    public function down(): void
    {
        Schema::dropIfExists('instructors');
        Schema::dropIfExists('students');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
