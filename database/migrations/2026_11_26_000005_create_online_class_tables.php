<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Online Class (Google Meet). Links are entered by the admin / Academic
 * Admin / teacher and labelled MANUAL LINK (no Google API connected).
 * Students reach a class only through the portal's Join button, which checks
 * the student and the time and records the join. Datetimes are UTC.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('online_classes', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('subject')->nullable();
            $t->string('course_name')->index();
            $t->string('session')->nullable();
            $t->string('batch_month', 30)->nullable();
            $t->string('institute_name')->nullable();
            $t->unsignedBigInteger('teacher_id')->nullable()->index();   // staff_members.id (role teacher)
            $t->dateTime('starts_at')->index();
            $t->unsignedSmallInteger('duration_min');
            $t->string('meet_url', 255)->nullable();
            $t->string('link_source', 10)->default('manual');            // manual (Google API not connected)
            $t->text('description')->nullable();
            $t->string('status', 12)->default('scheduled');               // scheduled | cancelled
            $t->string('cancel_reason')->nullable();
            $t->string('series_key', 40)->nullable()->index();           // weekly repeats share one key
            $t->string('created_by_type', 10);
            $t->unsignedBigInteger('created_by');
            $t->timestamps();
        });

        Schema::create('online_class_materials', function (Blueprint $t) {
            $t->id();
            $t->foreignId('class_id')->constrained('online_classes')->cascadeOnDelete();
            $t->string('title');
            $t->string('file_path')->nullable();     // private disk
            $t->string('url', 500)->nullable();
            $t->string('added_by_type', 10);
            $t->unsignedBigInteger('added_by');
            $t->timestamps();
        });

        Schema::create('online_class_attendance', function (Blueprint $t) {
            $t->id();
            $t->foreignId('class_id')->constrained('online_classes')->cascadeOnDelete();
            $t->string('student_source', 30);
            $t->string('enrollment_no', 100);
            $t->string('student_name')->nullable();
            $t->dateTime('first_joined_at')->nullable();   // Join button through the portal
            $t->unsignedSmallInteger('join_count')->default(0);
            $t->string('status', 10)->nullable();          // present | absent (teacher's mark)
            $t->string('note')->nullable();
            $t->string('marked_by_type', 10)->nullable();
            $t->unsignedBigInteger('marked_by')->nullable();
            $t->timestamps();
            $t->unique(['class_id', 'student_source', 'enrollment_no'], 'online_class_att_unique');
        });
    }

    public function down(): void
    {
        foreach (['online_class_attendance', 'online_class_materials', 'online_classes'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
