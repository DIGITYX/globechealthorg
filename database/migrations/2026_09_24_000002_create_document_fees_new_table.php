<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Document fees for the NEW STUDENT section — one global row, separate from
 * the old-student and 22-26 fee tables. Transcript (new/duplicate), marksheet
 * duplicate, certificate duplicate, LOR, MOI, Consolidated Marksheet and
 * Migration Card (each new + duplicate).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('document_fees_new')) {
            Schema::create('document_fees_new', function (Blueprint $table) {
                $table->id();
                $table->decimal('transcript_new_fee', 10, 2)->default(0);
                $table->decimal('transcript_duplicate_fee', 10, 2)->default(0);
                $table->decimal('marksheet_duplicate_fee', 10, 2)->default(0);
                $table->decimal('certificate_duplicate_fee', 10, 2)->default(0);
                $table->decimal('lor_new_fee', 10, 2)->default(0);
                $table->decimal('lor_duplicate_fee', 10, 2)->default(0);
                $table->decimal('moi_new_fee', 10, 2)->default(0);
                $table->decimal('moi_duplicate_fee', 10, 2)->default(0);
                $table->decimal('consolidated_new_fee', 10, 2)->default(0);
                $table->decimal('consolidated_duplicate_fee', 10, 2)->default(0);
                $table->decimal('migration_new_fee', 10, 2)->default(0);
                $table->decimal('migration_duplicate_fee', 10, 2)->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('document_fees_new');
    }
};
