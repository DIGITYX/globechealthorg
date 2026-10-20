<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The central Authentication-No registry (docs/DOCUMENT_AUTHENTICATION_SYSTEM.md §5).
 *
 * One row per document identity. It POINTS AT the existing per-section content
 * tables (source_table + source_id) and freezes a snapshot of the display
 * fields so the public verify page never joins to the 12 content tables.
 *
 * Additive only: this table never alters any already-generated document.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_authentications', function (Blueprint $table) {
            $table->id();

            $table->string('auth_no', 12)->unique();
            $table->string('document_serial_no', 40)->nullable();
            $table->string('section_code', 2);
            $table->string('document_code', 2);
            $table->string('student_section', 10);   // old / 22_26 / new

            $table->string('enrollment_no')->nullable();

            $table->string('source_table')->nullable();
            $table->unsignedBigInteger('source_id')->nullable();

            // Frozen snapshot of the display fields, captured at issue time.
            $table->string('student_name')->nullable();
            $table->string('student_id')->nullable();
            $table->string('course')->nullable();
            $table->string('session')->nullable();
            $table->date('issue_date')->nullable();
            $table->string('organisation_name')->nullable();

            $table->string('status', 20)->default('Active');

            $table->string('original_auth_no', 12)->nullable();

            $table->string('qr_url')->nullable();
            $table->string('qr_token')->nullable();
            $table->string('barcode_value', 40)->unique();

            $table->unsignedInteger('document_version')->default(1);

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();

            $table->timestamps();

            $table->index('enrollment_no');
            $table->index('original_auth_no');
            $table->index(['student_section', 'enrollment_no', 'document_code', 'document_version'], 'document_auth_logical_index');
            $table->index(['source_table', 'source_id'], 'document_auth_source_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_authentications');
    }
};
