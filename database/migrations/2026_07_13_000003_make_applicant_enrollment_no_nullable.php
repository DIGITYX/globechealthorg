<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
            $table->string('applicant_enrollment_no', 255)->nullable()->change();
        });

        Schema::table('studentpersonaldetails', function (Blueprint $table) {
            $table->string('applicant_enrollment_no', 255)->nullable()->change();
        });

        Schema::table('online_applications', function (Blueprint $table) {
            $table->string('online_applicant_enrollment_no', 255)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
            $table->string('applicant_enrollment_no', 255)->nullable(false)->change();
        });

        Schema::table('studentpersonaldetails', function (Blueprint $table) {
            $table->string('applicant_enrollment_no', 255)->nullable(false)->change();
        });

        Schema::table('online_applications', function (Blueprint $table) {
            $table->string('online_applicant_enrollment_no', 255)->nullable(false)->change();
        });
    }
};
