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
            $table->bigInteger('online_applicant_enrollment_no')->nullable();
            $table->text('online_applicant_name')->nullable();
            $table->text('online_applicant_father_name')->nullable();
            $table->text('online_applicant_mother_name')->nullable();
            $table->integer('online_applicant_mobile_no')->nullable();
            $table->text('online_applicant_email_id')->nullable();
            $table->integer('online_applicant_aadhaar')->nullable();
            $table->text('online_applicant_caste')->nullable();
            $table->text('online_applicant_gender')->nullable();
            $table->text('online_applicant_religion')->nullable();
            $table->text('online_applicant_physical_status')->nullable();
            $table->text('online_applicant_bg')->nullable();
            $table->text('online_applicant_cd')->nullable();
            $table->text('online_applicant_nationality')->nullable();
            $table->text('online_applicant_district')->nullable();
            $table->text('online_applicant_village')->nullable();
            $table->text('online_applicant_city')->nullable();
            $table->integer('online_applicant_zip')->nullable();
            $table->text('online_applicant_chcourse')->nullable();
            $table->text('online_applicant_csession')->nullable();
            $table->text('online_applicant_chmonths')->nullable();
            $table->integer('online_applicant_dob')->nullable();
            $table->text('online_applicant_post')->nullable();
            $table->text('online_applicant_state')->nullable();
            $table->string('online_applicant_profile')->nullable();
            $table->string('online_applicant_aadhaar_document')->nullable();
            $table->integer('online_applicant_applicstion_no')->nullable();
            $table->text('online_applicant_address')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('online_applications');
    }
};
