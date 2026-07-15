<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_academicdetails', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('application_no');
            $table->string('last_qualification');
            $table->string('class_tenth')->nullable();
            $table->string('class_twelveth')->nullable();
            $table->string('diploma')->nullable();

            $table->foreign('application_no')
                  ->references('online_applicant_applicstion_no')
                  ->on('online_applications')
                  ->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_academicdetails');
    }
};
