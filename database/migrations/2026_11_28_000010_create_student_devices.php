<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Single device sign-in for students: the one device (browser) a student is
 * signed in on. A new sign-in replaces the token, which signs the older
 * device out on its next request.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_devices', function (Blueprint $t) {
            $t->id();
            $t->string('student_key', 140)->unique();   // <source>|<enrollment no.>
            $t->string('token', 64);
            $t->string('device', 120)->nullable();
            $t->string('ip', 45)->nullable();
            $t->dateTime('signed_in_at');
            $t->unsignedInteger('sign_ins')->default(1);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_devices');
    }
};
