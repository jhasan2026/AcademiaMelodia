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
     * - SQLite does NOT support column positioning (after()).
     * - Columns are appended safely without order guarantees.
     */
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Calendar & meeting metadata
            $table->string('calendar_color')->nullable(); // e.g. "#3b82f6"
            $table->string('timezone')->nullable();       // e.g. "Asia/Dhaka"
            $table->string('meeting_link')->nullable();   // Zoom / Meet link
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn([
                'calendar_color',
                'timezone',
                'meeting_link'
            ]);
        });
    }
};
