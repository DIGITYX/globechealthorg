<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Student 22-26 section — mirrors the old-student module:
     *
     *  - clg_admission_22_26                 : raw archive of the source clg_admission rows
     *                                           (parsed from clg_admission.sql). Never edited.
     *  - oldstudents_fromnew_22_26           : admin-direct admissions (approved immediately).
     *  - oldstudents_fromnew_institute_22_26 : institute-submitted admissions (pending → approved /
     *                                           rejected) PLUS the imported "old" students
     *                                           (status approved, legacy_clg_admission_id set → Old badge).
     */
    public function up(): void
    {
        Schema::create('clg_admission_22_26', function (Blueprint $table) {
            $table->integer('id')->primary(); // keep source ids
            $table->text('email_id')->nullable();
            $table->text('mobile_no')->nullable();
            $table->text('center_name')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->integer('status')->default(0);
            $table->integer('deleted')->default(0);
            $table->text('profile')->nullable();
            $table->text('password')->nullable();
            $table->text('admission_no')->nullable();
            $table->text('qualification')->nullable();
            $table->text('department')->nullable();
            $table->text('course')->nullable();
            $table->text('session')->nullable();
            $table->text('name')->nullable();
            $table->text('father_name')->nullable();
            $table->text('mother_name')->nullable();
            $table->text('address')->nullable();
            $table->text('states')->nullable();
            $table->text('pin')->nullable();
            $table->text('caste')->nullable();
            $table->text('religion')->nullable();
            $table->text('gender')->nullable();
            $table->text('challenged')->nullable();
            $table->text('nationality')->nullable();
            $table->text('aadhaar_number')->nullable();
            $table->date('dob')->nullable();
            $table->integer('approved')->nullable();
            $table->integer('rejected')->nullable();
            $table->integer('pending')->nullable();
            $table->text('duration')->nullable();
            $table->text('months')->nullable();
            $table->text('adhaar_pdf')->nullable();
            $table->text('enrollment_number')->nullable();
            $table->text('departmentName')->nullable();
            $table->text('courseName')->nullable();
            $table->text('center')->nullable();
            $table->text('blood')->nullable();
            $table->text('present_address')->nullable();
            $table->text('present_state')->nullable();
            $table->text('present_pin_code')->nullable();
            $table->text('session_session')->nullable();
            $table->text('certificate_serial_no')->nullable();
            $table->text('certificate_no')->nullable();
            $table->text('marksheet')->nullable();
            $table->text('certificate')->nullable();
            $table->text('id_card')->nullable();
            $table->text('admit_card')->nullable();
        });

        Schema::create('oldstudents_fromnew_22_26', function (Blueprint $table) {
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
            $table->date('old_dob')->nullable();
            $table->string('old_profile_img')->nullable();
            $table->string('old_aadhaar_img')->nullable();
            $table->string('old_village')->nullable();
            $table->string('old_post')->nullable();
            $table->string('old_city')->nullable();
            $table->string('old_district')->nullable();
            $table->string('old_zip', 6)->nullable();
            $table->string('old_state')->nullable();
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

        Schema::create('oldstudents_fromnew_institute_22_26', function (Blueprint $table) {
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
            $table->date('old_dob')->nullable();
            $table->string('old_profile_img')->nullable();
            $table->string('old_aadhaar_img')->nullable();
            $table->string('old_village')->nullable();
            $table->string('old_post')->nullable();
            $table->string('old_city')->nullable();
            $table->string('old_district')->nullable();
            $table->string('old_zip', 6)->nullable();
            $table->string('old_state')->nullable();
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
            $table->unsignedBigInteger('legacy_clg_admission_id')->nullable();
            $table->index('legacy_clg_admission_id', 's226_inst_legacy_ia_idx');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clg_admission_22_26');
        Schema::dropIfExists('oldstudents_fromnew_22_26');
        Schema::dropIfExists('oldstudents_fromnew_institute_22_26');
    }
};
