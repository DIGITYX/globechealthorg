<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 22-26 academic documents have their OWN fee table (mirroring
     * document_fees) — old students never have LOR/MOI/Consolidated
     * Marksheet/Migration Card, so those fees don't belong in the shared
     * old-student table. New + duplicate fee for every document.
     */
    public function up(): void
    {
        if (!Schema::hasTable('document_fees_22_26')) {
            Schema::create('document_fees_22_26', function (Blueprint $table) {
                $table->id();
                $table->decimal('transcript_new_fee', 10, 2)->default(0);
                $table->decimal('transcript_duplicate_fee', 10, 2)->default(0);
                // Marksheet has NO new fee (marksheets are issued only through the
                // exam/approval flow) — duplicate fee only, same as academic old.
                $table->decimal('marksheet_duplicate_fee', 10, 2)->default(0);
                $table->decimal('lor_new_fee', 10, 2)->default(0);           // LOR — Letter of Recommendation
                $table->decimal('lor_duplicate_fee', 10, 2)->default(0);
                $table->decimal('moi_new_fee', 10, 2)->default(0);           // MOI — Medium of Instruction
                $table->decimal('moi_duplicate_fee', 10, 2)->default(0);
                $table->decimal('consolidated_new_fee', 10, 2)->default(0);  // Consolidated Marksheet
                $table->decimal('consolidated_duplicate_fee', 10, 2)->default(0);
                $table->decimal('migration_new_fee', 10, 2)->default(0);     // Migration Card
                $table->decimal('migration_duplicate_fee', 10, 2)->default(0);
                $table->timestamps();
            });

            DB::table('document_fees_22_26')->insert([
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('document_fees_22_26');
    }
};
