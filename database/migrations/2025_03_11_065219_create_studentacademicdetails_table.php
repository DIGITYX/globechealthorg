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
            $table->text('class-ten-school-institution')->nullable();
            $table->text('class-ten-board-council')->nullable();
            $table->integer('class-ten-full-marks')->nullable();
            $table->integer('class-ten-marks-obtained')->nullable();
            $table->string('class-ten-supported-document')->nullable();
            $table->text('class-tw-school-institution')->nullable();
            $table->text('class-tw-board-council')->nullable();
            $table->integer('class-tw-full-marks')->nullable();
            $table->integer('class-tw-marks-obtained')->nullable();
            $table->string('class-tw-supported-document')->nullable();
            $table->text('professional-institution')->nullable();
            $table->text('professional-board')->nullable();
            $table->integer('professional-fullmarks')->nullable();
            $table->integer('professional-marks-obtained')->nullable();
            $table->string('professional-marks-document')->nullable();
            $table->integer('student-personal-id')->nullable();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('studentacademicdetails');
    }
};
