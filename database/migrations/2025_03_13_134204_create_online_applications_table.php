<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('online_applications', function (Blueprint $table) {
            $table->id();
            $table->string('online_applicant_enrollment_no')->unique();
            $table->bigInteger('online_applicant_applicstion_no')->unique();
            $table->string('online_applicant_name');
            $table->string('online_applicant_father_name');
            $table->string('online_applicant_mother_name');
            $table->string('online_applicant_mobile_no', 10);
            $table->string('online_applicant_email_id');
            $table->string('online_applicant_aadhaar', 12);
            $table->string('online_applicant_caste');
            $table->string('online_applicant_gender');
            $table->string('online_applicant_religion');
            $table->string('online_applicant_physical_status');
            $table->string('online_applicant_bg');
            $table->string('online_applicant_cd');
            $table->string('online_applicant_nationality');
            $table->string('online_applicant_district');
            $table->string('online_applicant_village');
            $table->string('online_applicant_city');
            $table->string('online_applicant_zip', 6);
            $table->string('online_applicant_chcourse');
            $table->string('online_applicant_csession');
            $table->string('online_applicant_chmonths');
            $table->date('online_applicant_dob');
            $table->string('online_applicant_post');
            $table->string('online_applicant_state');
            $table->string('online_applicant_profile')->nullable();
            $table->string('online_applicant_aadhaar_document')->nullable();
            $table->string('applicant_institute');
            $table->string('status')->default('pending');
            $table->text('rejected_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('online_applications');
    }
};
