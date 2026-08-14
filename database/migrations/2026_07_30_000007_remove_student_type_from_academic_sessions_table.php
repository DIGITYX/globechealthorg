<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('academic_sessions', 'student_type')) {
                $table->dropColumn('student_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('academic_sessions', function (Blueprint $table) {
            $table->enum('student_type', ['new_student', 'old_student'])->default('new_student')->after('status');
        });
    }
};
