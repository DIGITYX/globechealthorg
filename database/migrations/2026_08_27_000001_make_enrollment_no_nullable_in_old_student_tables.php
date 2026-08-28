<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // oldstudents_fromnew_institute
        DB::statement('ALTER TABLE oldstudents_fromnew_institute DROP INDEX oldstudents_fromnew_institute_enrollment_no_unique');
        Schema::table('oldstudents_fromnew_institute', function (Blueprint $table) {
            $table->string('enrollment_no')->nullable()->change();
        });
        DB::statement('ALTER TABLE oldstudents_fromnew_institute ADD UNIQUE oldstudents_fromnew_institute_enrollment_no_unique(enrollment_no)');

        // oldstudents_fromnew_institute_22_26
        DB::statement('ALTER TABLE oldstudents_fromnew_institute_22_26 DROP INDEX oldstudents_fromnew_institute_22_26_enrollment_no_unique');
        Schema::table('oldstudents_fromnew_institute_22_26', function (Blueprint $table) {
            $table->string('enrollment_no')->nullable()->change();
        });
        DB::statement('ALTER TABLE oldstudents_fromnew_institute_22_26 ADD UNIQUE oldstudents_fromnew_institute_22_26_enrollment_no_unique(enrollment_no)');
    }

    public function down(): void
    {
        // oldstudents_fromnew_institute
        DB::statement('ALTER TABLE oldstudents_fromnew_institute DROP INDEX oldstudents_fromnew_institute_enrollment_no_unique');
        Schema::table('oldstudents_fromnew_institute', function (Blueprint $table) {
            $table->string('enrollment_no')->nullable(false)->change();
        });
        DB::statement('ALTER TABLE oldstudents_fromnew_institute ADD UNIQUE oldstudents_fromnew_institute_enrollment_no_unique(enrollment_no)');

        // oldstudents_fromnew_institute_22_26
        DB::statement('ALTER TABLE oldstudents_fromnew_institute_22_26 DROP INDEX oldstudents_fromnew_institute_22_26_enrollment_no_unique');
        Schema::table('oldstudents_fromnew_institute_22_26', function (Blueprint $table) {
            $table->string('enrollment_no')->nullable(false)->change();
        });
        DB::statement('ALTER TABLE oldstudents_fromnew_institute_22_26 ADD UNIQUE oldstudents_fromnew_institute_22_26_enrollment_no_unique(enrollment_no)');
    }
};
