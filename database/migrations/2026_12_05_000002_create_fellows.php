<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fellowship: fellows get a Fellowship Certificate and a Fellowship ID Card (no marksheet).
 * - fellows: one row per fellow, with the numbers printed on the certificate and card and a
 *   random token for the QR verification link.
 * - fellowship_settings: wording and the three signatories printed on the certificate.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('fellows')) {
            Schema::create('fellows', function (Blueprint $t) {
                $t->id();
                $t->unsignedInteger('seq');                       // running number within the year of conferment
                $t->string('fellow_no', 40)->unique();            // GAHSC/F/2026/0001 (Fellowship ID)
                $t->string('certificate_no', 40)->unique();       // GAHSC/FF/2026/000001
                $t->string('membership_no', 40)->nullable();      // GAHSC/M/2026/0001
                $t->string('verify_token', 40)->unique();         // in the QR link
                $t->string('name', 150);                          // as printed, with title (Dr. ...)
                $t->string('gender', 10)->nullable();             // male / female (his / her on the certificate)
                $t->date('dob')->nullable();
                $t->string('email', 150)->nullable();
                $t->string('mobile', 20)->nullable();
                $t->string('photo', 255)->nullable();             // public disk: fellows/...
                $t->string('fellowship_course', 200)->nullable(); // a course of the Fellowship department
                $t->string('field', 200);                         // "in the field of ..."
                $t->string('designation', 200)->nullable();      // line under FELLOW on the ID card
                $t->string('fellowship_type', 200);               // Fellow of ... (FGAHSC)
                $t->date('conferred_on');
                $t->string('place_of_issue', 120);
                $t->string('certificate_valid', 60)->default('Lifetime');
                $t->date('card_valid_until')->nullable();
                $t->string('status', 12)->default('active');      // active / revoked
                $t->string('revoked_reason', 255)->nullable();
                $t->string('created_by_type', 20)->nullable();
                $t->unsignedBigInteger('created_by')->nullable();
                $t->timestamps();
                $t->index(['conferred_on']);
                $t->index(['name']);
            });
        }
        if (!Schema::hasTable('fellowship_settings')) {
            Schema::create('fellowship_settings', function (Blueprint $t) {
                $t->string('key', 60)->primary();
                $t->text('value')->nullable();
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('fellowship_settings');
        Schema::dropIfExists('fellows');
    }
};
