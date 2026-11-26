<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Online Exam email notifications. Every email is first written here and then
 * sent a few at a time, so a large exam never slows a page down, nothing is
 * sent twice (dedupe_key) and the office can see what went out.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_mail_outbox', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('exam_id')->nullable()->index();
            $t->string('kind', 20);                      // published | reminder | cancelled | submitted | result | examiner
            $t->string('recipient_type', 10);            // student | staff
            $t->string('student_source', 30)->nullable();
            $t->string('enrollment_no', 100)->nullable();
            $t->string('to_email')->nullable();
            $t->string('to_name')->nullable();
            $t->string('subject');
            $t->text('payload');                         // JSON snapshot of what the email says
            $t->string('status', 12)->default('queued'); // queued | sent | failed | no_email | skipped
            $t->unsignedTinyInteger('attempts')->default(0);
            $t->string('last_error', 500)->nullable();
            $t->string('delivered_to')->nullable();      // differs from to_email only on the test site
            $t->dateTime('sent_at')->nullable();
            $t->string('dedupe_key', 191)->unique();
            $t->timestamps();
            $t->index(['status', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_mail_outbox');
    }
};
