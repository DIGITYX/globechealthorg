<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Document processing mode snapshot on the wallet ledger.
 *
 * Every document debit already knows whether the institute picked Normal or
 * Express (the fee was resolved from it), but that choice lived only on the
 * document row, so the wallet transaction could not show it. Storing the mode
 * at debit time keeps the ledger self-describing: existing rows stay NULL
 * (no badge) and new rows carry the mode that was actually charged.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('wallet_transactions', 'document_mode')) {
            return;
        }

        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->string('document_mode', 10)->nullable()->after('reference_id');
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('wallet_transactions', 'document_mode')) {
            return;
        }

        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropColumn('document_mode');
        });
    }
};
