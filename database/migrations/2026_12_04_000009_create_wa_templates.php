<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Free WhatsApp: ready-made messages opened in WhatsApp (wa.me) with one click, and a log of who was sent what. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wa_templates', function (Blueprint $t) {
            $t->id();
            $t->string('title', 120);
            $t->string('audience', 10);          // student | lead
            $t->text('body');
            $t->boolean('active')->default(true);
            $t->unsignedSmallInteger('sort')->default(0);
            $t->timestamps();
        });
        Schema::create('wa_sends', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wa_template_id')->nullable()->index();
            $t->string('to_type', 10);           // student | lead
            $t->string('to_key', 160);            // "source|enrollment" or lead id
            $t->string('phone', 15);
            $t->string('by_type', 10);
            $t->string('by_id', 120)->nullable();
            $t->dateTime('created_at');
            $t->index(['to_type', 'to_key']);
            $t->index(['created_at']);
        });

        $now = now();
        $rows = [
            ['student', 'Fee reminder', "Namaskar {name} ({enrollment}),\nthis is a reminder from {org} that your fee for {course} is due. Please pay at your centre or in the student portal: {portal}\nIf you have already paid, please ignore this message."],
            ['student', 'Exam coming up', "Namaskar {name},\nyour exam for {course} is coming up. Please check the date, time and admit card in the student portal: {portal}\nAll the best! — {org}"],
            ['student', 'Result published', "Namaskar {name} ({enrollment}),\nyour result for {course} is now published. You can see it in the student portal: {portal}\n— {org}"],
            ['student', 'Documents pending', "Namaskar {name} ({enrollment}),\nsome of your admission documents are still pending. Please give them at your centre or upload them in the student portal: {portal}\n— {org}"],
            ['student', 'Online class today', "Namaskar {name},\nyou have an online class for {course} today. Join from the student portal: {portal}\n— {org}"],
            ['student', 'Certificate ready', "Namaskar {name} ({enrollment}),\nyour certificate for {course} is ready. Please contact your centre ({centre}) to collect it.\n— {org}"],
            ['lead', 'Could not reach you', "Namaskar {name}, this is {me} from {org}. I tried to call you about your admission enquiry{course_in}. When is a good time to call you?"],
            ['lead', 'Course details & apply link', "Namaskar {name}, thank you for talking with us. As discussed, here is the link to apply online{course_in}: {apply}\nFor any help, reply here. — {me}, {org}"],
            ['lead', 'Visit reminder', "Namaskar {name}, this is a reminder of your visit to {org} for admission counselling{course_in}. Please bring your mark sheets and ID proof. — {me}"],
            ['lead', 'Welcome after admission', "Namaskar {name}, welcome to {org}! Your admission is done. You will get your enrollment number and student portal details soon. — {me}"],
        ];
        foreach ($rows as $i => [$aud, $title, $body]) {
            DB::table('wa_templates')->insert(['title' => $title, 'audience' => $aud, 'body' => $body, 'active' => true, 'sort' => $i, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('wa_sends');
        Schema::dropIfExists('wa_templates');
    }
};
