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
     * - unsignedTinyInteger is fully supported by SQLite.
     * - Rating range (1–5) should be enforced at application/validation level.
     */
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            // Rating from 0–5 (0 = not rated yet)
            $table->unsignedTinyInteger('rating')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn('rating');
        });
    }
};
