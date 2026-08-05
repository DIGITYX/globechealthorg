<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Enforce uniqueness of the course short name at the database level,
     * matching the existing unique index on academic_course_name.
     */
    public function up(): void
    {
        Schema::table('create_courses', function (Blueprint $table) {
            $table->unique('academic_course_short_name');
        });
    }

    public function down(): void
    {
        Schema::table('create_courses', function (Blueprint $table) {
            $table->dropUnique(['academic_course_short_name']);
        });
    }
};
