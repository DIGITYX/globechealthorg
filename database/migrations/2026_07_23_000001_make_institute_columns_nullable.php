<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Online applications: applicant_institute can be null when department has no institute allocation
        Schema::table('online_applications', function (Blueprint $table) {
            if (Schema::hasColumn('online_applications', 'applicant_institute')) {
                $table->string('applicant_institute')->nullable()->change();
            }
        });

        // Student personal details (admin added): institute_name can be null
        Schema::table('studentpersonaldetails', function (Blueprint $table) {
            if (Schema::hasColumn('studentpersonaldetails', 'institute_name')) {
                $table->string('institute_name')->nullable()->change();
            }
        });

        // Institute student personal details: institute_name can be null
        Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
            if (Schema::hasColumn('institutestudentpersonaldetails', 'institute_name')) {
                $table->string('institute_name')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('online_applications', function (Blueprint $table) {
            if (Schema::hasColumn('online_applications', 'applicant_institute')) {
                $table->string('applicant_institute')->nullable(false)->change();
            }
        });

        Schema::table('studentpersonaldetails', function (Blueprint $table) {
            if (Schema::hasColumn('studentpersonaldetails', 'institute_name')) {
                $table->string('institute_name')->nullable(false)->change();
            }
        });

        Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
            if (Schema::hasColumn('institutestudentpersonaldetails', 'institute_name')) {
                $table->string('institute_name')->nullable(false)->change();
            }
        });
    }
};
