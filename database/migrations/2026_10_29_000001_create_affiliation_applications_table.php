<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Online affiliation applications — the public "Application for Affiliation"
 * form (Institute Zone → online affiliation). Each row is one submitted form:
 * the whole form is kept in `payload` (one key per field) and every uploaded
 * document in `files` (field key => stored path). Only the handful of values
 * the admin list filters/searches on are real columns.
 *
 * Approving an application creates the institute in `add_institute` (the same
 * table the admin "add institute" form writes to), so the approved institute
 * shows up in View Institute — see AffiliationApplication::approve().
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliation_applications', function (Blueprint $table) {
            $table->id();
            // Application number handed to the applicant, e.g. GAHSC-AFF-2026-482913.
            $table->string('reference')->unique();
            $table->string('org_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('state')->nullable();
            $table->string('head_name')->nullable();
            // Every answered field of the multi-step form.
            $table->json('payload')->nullable();
            // field key => storage path (multi-file fields store an array).
            $table->json('files')->nullable();
            $table->string('status')->default('pending')->index();
            $table->boolean('is_read')->default(false);
            $table->text('review_note')->nullable();
            // The institute created on approval.
            $table->unsignedBigInteger('institute_id')->nullable()->index();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliation_applications');
    }
};
