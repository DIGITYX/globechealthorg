<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passout_students', function (Blueprint $table) {
            $table->id();
            $table->string('enrollment_no')->unique();
            $table->string('student_name');
            $table->string('father_name');
            $table->string('course_name');
            $table->string('institute_name');
            $table->string('student_type'); // admin | institute | online
            $table->string('status')->default('pending'); // pending | approved | rejected
            $table->text('rejected_reason')->nullable();
            $table->string('consolidated_marksheet_no')->nullable();
            $table->string('migration_no')->nullable();
            $table->string('transcript_no')->nullable();
            $table->string('certificate_no')->nullable();
            $table->date('passout_date')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passout_students');
    }
};
