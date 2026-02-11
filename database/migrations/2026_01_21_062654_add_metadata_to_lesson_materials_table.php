<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('lesson_materials', function (Blueprint $table) {
            $table->string('original_name')->nullable()->after('file_path');
            $table->unsignedBigInteger('size_bytes')->nullable()->after('original_name');
            $table->string('mime')->nullable()->after('size_bytes');
            $table->string('category')->default('document')->comment('document|audio|video')->after('mime');

            $table->index(['course_id', 'category']);
        });
    }

    public function down(): void
    {
        Schema::table('lesson_materials', function (Blueprint $table) {
            $table->dropIndex(['course_id', 'category']);
            $table->dropColumn(['original_name', 'size_bytes', 'mime', 'category']);
        });
    }
};
