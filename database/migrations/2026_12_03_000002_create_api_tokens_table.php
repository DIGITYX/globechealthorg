<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Mobile app sign-ins (Student API v1). Only a SHA-256 hash of each bearer
 * token is kept. A token lasts 90 days and ends earlier on logout, when an
 * admin revokes it, or when the student signs in on another device
 * (device_token no longer matches student_devices).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_tokens', function (Blueprint $t) {
            $t->id();
            $t->char('token_hash', 64)->unique();
            $t->string('subject_type', 20)->default('student');
            $t->string('student_source', 20);
            $t->string('enrollment_no', 100);
            $t->string('name', 200)->nullable();
            $t->string('device', 120)->nullable();
            $t->string('device_token', 64)->nullable();
            $t->string('ip', 45)->nullable();
            $t->dateTime('last_used_at')->nullable();
            $t->dateTime('expires_at');
            $t->dateTime('revoked_at')->nullable();
            $t->string('revoked_reason', 40)->nullable();
            $t->timestamps();
            $t->index(['student_source', 'enrollment_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_tokens');
    }
};
