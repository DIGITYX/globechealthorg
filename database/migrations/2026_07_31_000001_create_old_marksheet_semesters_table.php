<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('old_marksheet_semesters')) {
            return;
        }

        Schema::create('old_marksheet_semesters', function (Blueprint $table) {
            $table->id();
            $table->string('enrollment_no', 255);
            $table->string('syllabus_year', 255);
            $table->string('semester_label', 255)->nullable();
            $table->enum('marksheet_status', ['pending', 'saved', 'submitted', 'approved', 'rejected'])
                ->default('pending');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejected_reason')->nullable();
            $table->unsignedBigInteger('exam_held_id')->nullable();
            $table->string('exam_held_date', 255)->nullable();
            $table->date('date_of_publication')->nullable();
            $table->date('date_of_issue')->nullable();
            $table->timestamps();

            $table->unique(['enrollment_no', 'syllabus_year'], 'old_ms_enroll_syllabus_unique');
            $table->foreign('exam_held_id')
                ->references('id')
                ->on('exam_held_old')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('old_marksheet_semesters');
    }
};
