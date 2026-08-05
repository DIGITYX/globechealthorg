<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('create_courses', 'course_hours')) {
            Schema::table('create_courses', function (Blueprint $table) {
                $table->string('course_hours')->nullable()->after('choose_duration');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('create_courses', 'course_hours')) {
            Schema::table('create_courses', function (Blueprint $table) {
                $table->dropColumn('course_hours');
            });
        }
    }
};
