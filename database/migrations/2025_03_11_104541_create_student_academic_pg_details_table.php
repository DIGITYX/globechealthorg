<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_academic_pg_details', function (Blueprint $table) {
            $table->id();
            $table->string('student_enrollment_no_two');
            $table->string('professionalinstitution')->nullable();
            $table->string('professionalboard')->nullable();
            $table->unsignedInteger('professionalfullmarks')->nullable();
            $table->unsignedInteger('professionalmarksobtained')->nullable();
            $table->string('professionalsupporteddocument')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_academic_pg_details');
    }
};
