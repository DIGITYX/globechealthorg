<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 22-26 marksheet tables, mirroring the old-student flow tables
     * (old_marksheet_semesters / old_marksheet_submits / legacy_marksheet_data)
     * so the 22-26 batch gets the exact same pending → saved → submitted →
     * approved/rejected marksheet pipeline as the old-student module.
     *
     * The legacy archive keeps a raw JSON copy of every row imported from the
     * root clg_new_marksheet_*.sql files (insurance, same as the old archive).
     */
    public function up(): void
    {
        if (!Schema::hasTable('old_marksheet_semesters_22_26')) {
            Schema::create('old_marksheet_semesters_22_26', function (Blueprint $table) {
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

                $table->unique(['enrollment_no', 'syllabus_year'], 'ms226_sem_enroll_syllabus_unique');
                $table->foreign('exam_held_id')
                    ->references('id')
                    ->on('exam_held_22_26')
                    ->onDelete('set null');
            });
        }

        if (!Schema::hasTable('old_marksheet_submits_22_26')) {
            Schema::create('old_marksheet_submits_22_26', function (Blueprint $table) {
                $table->id();
                $table->string('enrollment_no');
                $table->string('student_name');
                $table->string('father_name')->nullable();
                $table->string('course_name');
                $table->string('syllabus_year');
                $table->string('subject_name');
                $table->unsignedInteger('theory_max_marks')->nullable();
                $table->unsignedInteger('practical_max_marks')->nullable();
                $table->unsignedInteger('theory_marks')->nullable();
                $table->unsignedInteger('practical_marks')->nullable();
                $table->unsignedInteger('total_marks')->nullable();
                $table->string('result')->nullable();
                $table->string('grade')->nullable();
                $table->string('grade_point')->nullable();
                $table->date('exam_held_date')->nullable();
                $table->date('date_of_issue')->nullable();
                $table->date('main_dateofissue')->nullable();
                $table->date('main_examheld')->nullable();
                $table->string('serial_no')->nullable();
                $table->string('bar_code')->nullable();
                $table->unique(['enrollment_no', 'syllabus_year', 'subject_name'], 'ms226_sub_enroll_syllabus_subject_unique');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('legacy_marksheet_data_22_26')) {
            Schema::create('legacy_marksheet_data_22_26', function (Blueprint $table) {
                $table->id();
                $table->string('enrollment_no', 255)->default('');
                $table->string('syllabus_year', 255)->default('');
                $table->string('source_table', 255);
                $table->string('row_key', 255)->default('');
                $table->longText('raw_json');
                $table->timestamps();

                $table->unique(['enrollment_no', 'syllabus_year', 'source_table', 'row_key'], 'legacy_ms226_data_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('legacy_marksheet_data_22_26');
        Schema::dropIfExists('old_marksheet_submits_22_26');
        Schema::dropIfExists('old_marksheet_semesters_22_26');
    }
};
