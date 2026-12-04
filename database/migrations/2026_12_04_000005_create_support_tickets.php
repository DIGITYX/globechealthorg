<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Help & support tickets: students and study centres write to the office
 * (documents, corrections, fees, portal, exam, grievances…); the admin and the
 * staff of that area answer from the Help desk. Academic questions stay in Doubts.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $t) {
            $t->id();
            $t->string('requester_type', 10);                 // student | centre
            $t->string('requester_key', 140)->index();        // student: source|enrollment; centre: institute id
            $t->string('requester_name')->nullable();
            $t->string('requester_email')->nullable();
            $t->string('institute_name')->nullable()->index();
            $t->string('category', 20)->index();
            $t->string('subject', 200);
            $t->string('status', 10)->default('open')->index();   // open, replied, resolved
            $t->string('priority', 10)->default('normal');         // normal, high, urgent
            $t->string('assigned_type', 10)->nullable();           // staff | admin
            $t->unsignedBigInteger('assigned_id')->nullable()->index();
            $t->string('assigned_name')->nullable();
            $t->dateTime('due_at')->nullable()->index();           // first answer expected by (UTC)
            $t->dateTime('first_reply_at')->nullable();
            $t->dateTime('last_activity_at')->nullable();
            $t->dateTime('resolved_at')->nullable();
            $t->unsignedTinyInteger('rating')->nullable();
            $t->string('rating_note', 300)->nullable();
            $t->timestamps();
        });
        Schema::create('support_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ticket_id')->constrained('support_tickets')->cascadeOnDelete();
            $t->string('author_type', 10);                    // student, centre, staff, admin
            $t->unsignedBigInteger('author_id')->nullable();
            $t->string('author_name')->nullable();
            $t->text('body');
            $t->boolean('internal')->default(false);          // staff-only note
            $t->string('file_path')->nullable();
            $t->string('file_name')->nullable();
            $t->dateTime('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_messages');
        Schema::dropIfExists('support_tickets');
    }
};
