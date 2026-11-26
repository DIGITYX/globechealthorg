<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Online Exam / Online Class, step 1.
 *
 * staff_members: logins for exam staff and teachers (Employee Login). A new
 * table, so the admin and institute logins are untouched.
 *
 * exam_mode_overrides: the admin's decision (online / offline exam) for a
 * student whose admission channel is not clear from the source table,
 * always with a reason. Student records themselves are never modified.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('staff_members')) {
            Schema::create('staff_members', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('mobile', 20)->nullable();
                $table->string('password');
                // exam_controller | examiner | invigilator | academic_admin | teacher
                $table->string('role', 30)->index();
                // Invigilators / teachers may be tied to one study centre (institute name).
                $table->string('institute_name')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamp('last_login_at')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('exam_mode_overrides')) {
            Schema::create('exam_mode_overrides', function (Blueprint $table) {
                $table->id();
                $table->string('student_source', 30);   // login type, e.g. admin, old_admin, 226_admin
                $table->string('enrollment_no', 100);
                $table->string('mode', 10);              // online | offline
                $table->text('reason');
                $table->unsignedBigInteger('decided_by')->nullable();
                $table->timestamps();
                $table->unique(['student_source', 'enrollment_no']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_mode_overrides');
        Schema::dropIfExists('staff_members');
    }
};
