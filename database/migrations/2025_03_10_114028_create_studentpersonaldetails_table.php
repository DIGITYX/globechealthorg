<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studentpersonaldetails', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('application_no')->unique();
            $table->string('applicant_enrollment_no')->unique();
            $table->string('applicant_first_name');
            $table->string('applicant_last_name');
            $table->string('applicant_father_name');
            $table->string('applicant_mother_name');
            $table->string('applicant_mobile_no', 10);
            $table->string('applicant_email_id');
            $table->string('applicant_aadhaar_no', 12);
            $table->string('applicant_caste');
            $table->string('applicant_gender');
            $table->string('applicant_religion');
            $table->string('applicant_physicallychallenged');
            $table->string('applicant_blood_grp');
            $table->string('applicant_course_department');
            $table->string('applicant_course');
            $table->string('applicant_course_month');
            $table->string('applicant_course_session');
            $table->string('applicant_nationality');
            $table->string('applicant_district');
            $table->string('applicant_village');
            $table->string('applicant_post');
            $table->string('applicant_state');
            $table->string('applicant_city');
            $table->string('applicant_zip', 6);
            $table->date('applicant_dob');
            $table->string('applicant_profile')->nullable();
            $table->string('applicant_aadhaar')->nullable();
            $table->string('institute_name');
            $table->string('status')->default('pending');
            $table->text('rejected_reason')->nullable();
            $table->string('serial_no')->nullable();
            $table->string('certificate_no')->nullable();
            $table->string('barcode_no')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studentpersonaldetails');
    }
};
