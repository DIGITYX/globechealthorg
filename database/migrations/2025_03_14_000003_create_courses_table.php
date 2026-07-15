<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('create_courses', function (Blueprint $table) {
            $table->id();
            $table->string('choose_course');
            $table->string('academic_course_name')->unique();
            $table->string('academic_course_short_name');
            $table->string('choose_eligibility');
            $table->string('choose_duration');
            $table->string('choose_sem_or_year');
            $table->string('choose_sem_or_year_count');
            $table->decimal('academic_admission_fees', 10, 2)->unsigned();
            $table->decimal('academic_registration_fees', 10, 2)->unsigned();
            $table->decimal('academic_semoryearly_fees', 10, 2)->unsigned();
            $table->decimal('academic_total_fees', 10, 2)->unsigned();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('create_courses');
    }
};
