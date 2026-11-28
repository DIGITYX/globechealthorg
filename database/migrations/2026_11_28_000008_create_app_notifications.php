<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * In-app notifications (the bell). Direct notices live in app_notifications;
 * student emails already in exam_mail_outbox are shown in the bell too.
 * notification_marks keeps when each person last opened the bell.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_notifications', function (Blueprint $t) {
            $t->id();
            $t->string('recipient', 140);     // student:<source>|<enr>, staff:<id>, role:<role>, admin
            $t->string('title', 200);
            $t->string('body', 500)->nullable();
            $t->string('url', 500)->nullable();
            $t->string('icon', 40)->nullable();
            $t->dateTime('created_at');
            $t->index(['recipient', 'id']);
        });
        Schema::create('notification_marks', function (Blueprint $t) {
            $t->string('viewer', 140)->primary();
            $t->dateTime('seen_at');
        });
        Schema::table('exam_mail_outbox', function (Blueprint $t) {
            $t->index(['student_source', 'enrollment_no', 'id'], 'outbox_student_idx');
        });
    }

    public function down(): void
    {
        Schema::table('exam_mail_outbox', fn (Blueprint $t) => $t->dropIndex('outbox_student_idx'));
        Schema::dropIfExists('notification_marks');
        Schema::dropIfExists('app_notifications');
    }
};
