<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Marksheet duplicate fee for the 22-26 section. Marksheet has NO new
     * fee (issued only through the exam/approval flow) — duplicate only,
     * same as academic old.
     */
    public function up(): void
    {
        if (Schema::hasTable('document_fees_22_26') && !Schema::hasColumn('document_fees_22_26', 'marksheet_duplicate_fee')) {
            Schema::table('document_fees_22_26', function (Blueprint $table) {
                $table->decimal('marksheet_duplicate_fee', 10, 2)->default(0)->after('transcript_duplicate_fee');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('document_fees_22_26') && Schema::hasColumn('document_fees_22_26', 'marksheet_duplicate_fee')) {
            Schema::table('document_fees_22_26', function (Blueprint $table) {
                $table->dropColumn('marksheet_duplicate_fee');
            });
        }
    }
};
