<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * One row per subject in an attendance record.
 *
 * The syllabus hours (`course_*_hours`) are frozen when admin approves the
 * request — exactly like the transcript — and are the ceiling the institute's
 * entered hours are validated against. There are deliberately NO marks
 * columns: an attendance record carries hours and percentages only.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_record_subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('attendance_record_id');
            $table->foreign('attendance_record_id')
                ->references('id')
                ->on('attendance_records')
                ->onDelete('cascade');

            $table->string('syllabus_year')->nullable();
            $table->string('subject_code')->nullable();
            $table->string('subject_name');

            // Total subject hours from the syllabus — frozen at approval, shown
            // to the institute as the maximum they may enter.
            $table->decimal('course_theory_hours', 8, 2)->nullable();
            $table->decimal('course_practical_hours', 8, 2)->nullable();

            // Hours actually conducted, entered by the institute. NULL until then.
            $table->decimal('theory_hours', 8, 2)->nullable();
            $table->decimal('practical_hours', 8, 2)->nullable();

            // Stored so an approved record's percentages can never drift from
            // the hours they were derived from.
            $table->decimal('theory_percentage', 5, 2)->nullable();
            $table->decimal('practical_percentage', 5, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_record_subjects');
    }
};
