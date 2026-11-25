<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Online examination form applications — the public /exam-form form (Navbar →
 * Student Support → online exam form fill up). Each row is one submitted form:
 * every answer is kept in `payload` and every uploaded file in `files`
 * (field key => stored path), the same shape the affiliation applications use,
 * so the admin review pane can list and open a submission the same way.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_form_applications', function (Blueprint $table) {
            $table->id();
            // Application number handed to the candidate, e.g. GAHSC-EXM-2026-482913.
            $table->string('reference')->unique();
            $table->string('name')->nullable();
            $table->string('mobile', 40)->nullable();
            $table->string('email')->nullable();
            $table->string('enrollment_no')->nullable();
            $table->string('department')->nullable();
            $table->string('course')->nullable();
            $table->string('exam_type')->nullable();
            $table->string('term')->nullable();
            $table->string('session')->nullable();
            $table->string('center')->nullable();
            $table->decimal('fee_total', 10, 2)->nullable();
            $table->string('pay_mode')->nullable();
            $table->string('pay_state')->nullable();
            // Every answered field of the form (one key per field).
            $table->json('payload')->nullable();
            // field key => storage path (always a list of paths).
            $table->json('files')->nullable();
            $table->string('status')->default('pending')->index();
            $table->text('review_note')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_form_applications');
    }
};
