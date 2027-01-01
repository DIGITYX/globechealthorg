<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Two public services the Council was missing: a downloads library (brochures,
 * forms, circulars) and a place to report a fake centre, certificate or fee
 * demand.
 *
 * A fraud report is evidence about a person or a centre, so nothing here is ever
 * removed: a report that turns out to be unfounded is closed with a status and a
 * note, and a download that is withdrawn is switched off, not deleted. down() is
 * empty for the same reason.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('downloads')) {
            Schema::create('downloads', function (Blueprint $t) {
                $t->id();
                $t->string('title', 200);
                $t->text('description')->nullable();
                $t->string('category', 60);
                $t->string('file_path', 255);
                $t->string('file_name', 255);          // the name a visitor's browser saves it as
                $t->unsignedBigInteger('file_size')->default(0);
                $t->string('file_mime', 100)->nullable();
                $t->boolean('is_active')->default(true);
                $t->unsignedInteger('position')->default(0);
                $t->unsignedInteger('hits')->default(0);
                $t->unsignedBigInteger('uploaded_by')->nullable();
                $t->timestamps();
                $t->index(['is_active', 'category']);
            });
        }

        if (!Schema::hasTable('fraud_reports')) {
            Schema::create('fraud_reports', function (Blueprint $t) {
                $t->id();
                $t->string('kind', 40);                // fake centre, fake certificate, extra fee demanded, ...
                $t->string('subject', 200);
                $t->text('details');
                $t->string('about_centre', 200)->nullable();
                $t->string('about_person', 200)->nullable();
                $t->string('about_document', 100)->nullable();   // an enrollment or certificate number
                // A person reporting a centre they study at has something to lose,
                // so the contact fields are optional and an anonymous report is
                // accepted and acted on.
                $t->boolean('is_anonymous')->default(false);
                $t->string('reporter_name', 120)->nullable();
                $t->string('reporter_phone', 20)->nullable();
                $t->string('reporter_email', 150)->nullable();
                $t->string('evidence_path', 255)->nullable();
                $t->string('evidence_name', 255)->nullable();
                $t->string('status', 20)->default('new');
                $t->text('office_note')->nullable();
                $t->unsignedBigInteger('handled_by')->nullable();
                $t->timestamp('handled_at')->nullable();
                $t->string('ip', 45)->nullable();
                $t->timestamps();
                $t->index('status');
            });
        }
    }

    public function down(): void
    {
        // Nothing is ever dropped here.
    }
};
