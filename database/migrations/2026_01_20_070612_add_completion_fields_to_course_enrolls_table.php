<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_enrolls', function (Blueprint $table) {
            $table->timestamp('completed_at')->nullable()->after('enroll_status');
            $table->foreignId('completed_by')->nullable()->after('completed_at')->constrained('users')->nullOnDelete();
            $table->string('certificate_no')->nullable()->unique()->after('completed_by');
            $table->timestamp('certificate_issued_at')->nullable()->after('certificate_no');
        });
    }

    public function down(): void
    {
        Schema::table('course_enrolls', function (Blueprint $table) {
            $table->dropConstrainedForeignId('completed_by');
            $table->dropColumn(['completed_at', 'certificate_no', 'certificate_issued_at']);
        });
    }
};
