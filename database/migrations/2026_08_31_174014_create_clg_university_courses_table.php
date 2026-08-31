<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clg_university_courses', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->text('course');
            $table->text('duration')->nullable();
            $table->text('eligibility')->nullable();
            $table->text('certification_body')->nullable();
            $table->integer('deleted')->default(0);
            $table->integer('student_fees')->nullable();
            $table->integer('center_new_student_fees')->nullable();
            $table->integer('center_old_student_fees')->nullable();
            $table->integer('admission_fees')->nullable();
            $table->string('department')->nullable(); // Linked to create_department.academic_department_name
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clg_university_courses');
    }
};
