<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('create_courses', 'course_level')) {
            Schema::table('create_courses', function (Blueprint $table) {
                // e.g. "Level 4.5" — shown on the public course list instead of the duration
                $table->string('course_level', 50)->nullable()->after('course_hours');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('create_courses', 'course_level')) {
            Schema::table('create_courses', function (Blueprint $table) {
                $table->dropColumn('course_level');
            });
        }
    }
};
