<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
            $table->string('applicant_course_year', 50)->nullable()->after('applicant_course_session');
        });

        Schema::table('studentpersonaldetails', function (Blueprint $table) {
            $table->string('applicant_course_year', 50)->nullable()->after('applicant_course_session');
        });
    }

    public function down(): void
    {
        Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
            $table->dropColumn('applicant_course_year');
        });

        Schema::table('studentpersonaldetails', function (Blueprint $table) {
            $table->dropColumn('applicant_course_year');
        });
    }
};
