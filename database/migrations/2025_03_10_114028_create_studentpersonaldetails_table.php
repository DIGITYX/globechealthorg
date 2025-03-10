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
            $table->text('applicant-first-name')->nullable();
            $table->text('applicant-last-name')->nullable();
            $table->text('applicant-father-name')->nullable();
            $table->text('applicant-mother-name')->nullable();
            $table->string('applicant-mobile-no')->nullable();
            $table->text('applicant-email-id')->nullable();
            $table->string('applicant-aadhaar-no')->nullable();
            $table->text('applicant-caste')->nullable();
            $table->text('applicant-gender')->nullable();
            $table->text('applicant-religion')->nullable();
            $table->text('applicant-physicallychallenged')->nullable();
            $table->text('applicant-blood-grp')->nullable();
            $table->text('applicant-course-department')->nullable();
            $table->text('applicant-nationality')->nullable();
            $table->text('applicant-address')->nullable();
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studentpersonaldetails');
    }
};
