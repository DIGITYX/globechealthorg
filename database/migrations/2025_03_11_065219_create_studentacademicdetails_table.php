<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studentacademicdetails', function (Blueprint $table) {
            $table->id();
            $table->string('student_enrollment_no_one');
            $table->string('class_ten_school_institution')->nullable();
            $table->string('class_ten_board_council')->nullable();
            $table->unsignedInteger('class_ten_full_marks')->nullable();
            $table->unsignedInteger('class_ten_marks_obtained')->nullable();
            $table->string('class_ten_supported_document')->nullable();
            $table->string('class_tw_school_institution')->nullable();
            $table->string('class_tw_board_council')->nullable();
            $table->unsignedInteger('class_tw_full_marks')->nullable();
            $table->unsignedInteger('class_tw_marks_obtained')->nullable();
            $table->string('class_tw_supported_document')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studentacademicdetails');
    }
};
