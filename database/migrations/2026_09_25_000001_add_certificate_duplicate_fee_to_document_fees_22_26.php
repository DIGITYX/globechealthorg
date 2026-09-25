<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dedicated Certificate duplicate fee for the 22-26 section — same as the
     * old-student (document_fees) and new-student (document_fees_new) screens.
     * Until a value is saved, the certificate duplicate keeps falling back to
     * the marksheet duplicate fee.
     */
    public function up(): void
    {
        if (Schema::hasTable('document_fees_22_26') && !Schema::hasColumn('document_fees_22_26', 'certificate_duplicate_fee')) {
            Schema::table('document_fees_22_26', function (Blueprint $table) {
                $table->decimal('certificate_duplicate_fee', 10, 2)->default(0)->after('marksheet_duplicate_fee');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('document_fees_22_26') && Schema::hasColumn('document_fees_22_26', 'certificate_duplicate_fee')) {
            Schema::table('document_fees_22_26', function (Blueprint $table) {
                $table->dropColumn('certificate_duplicate_fee');
            });
        }
    }
};
