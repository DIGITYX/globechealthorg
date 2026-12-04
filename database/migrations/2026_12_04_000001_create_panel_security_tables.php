<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Security for the admin, study-centre and staff panels:
 * - panel_two_factor: authenticator-app (TOTP) secret per user, encrypted, plus hashed recovery codes.
 * - panel_sessions: every signed-in browser, so a user can see them and sign them out.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('panel_two_factor')) {
            Schema::create('panel_two_factor', function (Blueprint $table) {
                $table->id();
                $table->string('guard', 20);
                $table->string('user_id', 64);
                $table->text('secret');                       // encrypted with APP_KEY
                $table->text('recovery_codes')->nullable();   // JSON list of sha256 hashes
                $table->unsignedBigInteger('last_step')->nullable(); // last accepted 30-second step (no reuse)
                $table->timestamp('confirmed_at')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamps();
                $table->unique(['guard', 'user_id']);
            });
        }

        if (!Schema::hasTable('panel_sessions')) {
            Schema::create('panel_sessions', function (Blueprint $table) {
                $table->id();
                $table->string('guard', 20);
                $table->string('user_id', 64);
                $table->char('token_hash', 64)->unique();
                $table->char('device_hash', 64);
                $table->string('device', 120)->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent', 500)->nullable();
                $table->timestamp('created_at')->nullable();
                $table->timestamp('last_seen_at')->nullable();
                $table->timestamp('revoked_at')->nullable();
                $table->string('revoked_reason', 40)->nullable();
                $table->index(['guard', 'user_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('panel_sessions');
        Schema::dropIfExists('panel_two_factor');
    }
};
