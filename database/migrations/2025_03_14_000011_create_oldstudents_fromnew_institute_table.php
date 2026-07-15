<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('oldstudents_fromnew_institute', function (Blueprint $table) {
            $table->id();
            $table->string('enrollment_no')->unique();
            $table->bigInteger('application_no')->unique();
            $table->string('old_name');
            $table->string('old_fathername');
            $table->string('old_mothername');
            $table->string('old_email');
            $table->string('old_mobile_number', 10);
            $table->string('old_aadhaar_no', 12);
            $table->string('old_caste');
            $table->string('old_gender');
            $table->string('old_religion');
            $table->string('old_physicallychallenged');
            $table->string('old_blood_grp');
            $table->string('old_course_department');
            $table->string('old_course');
            $table->string('old_session');
            $table->string('old_months');
            $table->string('old_nationality');
            $table->string('old_centre');
            $table->date('old_dob');
            $table->string('old_profile_img');
            $table->string('old_aadhaar_img');
            $table->string('old_village');
            $table->string('old_post');
            $table->string('old_city');
            $table->string('old_district');
            $table->string('old_zip', 6);
            $table->string('old_state');
            $table->string('old_class_tenschoolorinstitution')->nullable();
            $table->string('old_class_tenboardorcouncil')->nullable();
            $table->unsignedInteger('old_class_tenfullmarks')->nullable();
            $table->unsignedInteger('old_class_tenmarksobtained')->nullable();
            $table->string('old_class_tensupporteddocument')->nullable();
            $table->string('old_class_twschoolinstitution')->nullable();
            $table->string('old_class_twboardorcouncil')->nullable();
            $table->unsignedInteger('old_class_twfullmarks')->nullable();
            $table->unsignedInteger('old_class_twmarksobtained')->nullable();
            $table->string('old_class_twsupporteddocument')->nullable();
            $table->string('old_class_professionalinstitution')->nullable();
            $table->string('old_class_professionalboard')->nullable();
            $table->unsignedInteger('old_class_professionalfullmarks')->nullable();
            $table->unsignedInteger('old_class_professionalmarksobtained')->nullable();
            $table->string('old_class_professionalsupporteddocument')->nullable();
            $table->string('applicant_transaction_id')->nullable();
            $table->string('applicant_transaction_supported_document')->nullable();
            $table->string('applicant_transaction_supported_document_offline')->nullable();
            $table->string('serial_no')->nullable();
            $table->string('bar_code')->nullable();
            $table->string('password');
            $table->string('status')->default('pending');
            $table->text('reject_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('oldstudents_fromnew_institute');
    }
};
