<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Express vs Normal document processing mode.
 *
 * Every fee table gains an *_express_fee column per existing fee column — the
 * existing columns KEEP their meaning (NORMAL fee), so no data moves. Express
 * defaults to 0 = "express not configured" (the established fee convention).
 *
 * Application tables gain a `mode` column ('normal' | 'express') on:
 *   - duplicate documents  (per-document mode),
 *   - duplicate applications (the application covers documents of one mode set;
 *     total_amount already snapshots the mode-aware sum),
 *   - first-issue documents (old/22-26/new transcripts, LOR/MOI/Migration/
 *     Consolidated).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── Fee tables: express columns for every existing fee column ──
        $this->addExpressColumns('document_fees', [
            'transcript_new_fee',
            'transcript_duplicate_fee',
            'marksheet_duplicate_fee',
            'certificate_duplicate_fee',
        ]);
        foreach (['document_fees_22_26', 'document_fees_new'] as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            $this->addExpressColumns($table, [
                'transcript_new_fee',
                'transcript_duplicate_fee',
                'marksheet_duplicate_fee',
                'certificate_duplicate_fee',
                'lor_new_fee',
                'lor_duplicate_fee',
                'moi_new_fee',
                'moi_duplicate_fee',
                'consolidated_new_fee',
                'consolidated_duplicate_fee',
                'migration_new_fee',
                'migration_duplicate_fee',
            ]);
        }

        // ── Mode columns on duplicate documents ──
        foreach (['old_duplicate_documents', 't226_duplicate_documents', 'new_duplicate_documents'] as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            if (!Schema::hasColumn($table, 'mode')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->string('mode', 10)->default('normal')->after('fee');
                });
            }
        }

        // ── Mode columns on duplicate applications ──
        foreach (['old_duplicate_applications', 't226_duplicate_applications', 'new_duplicate_applications'] as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            if (!Schema::hasColumn($table, 'mode')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->string('mode', 10)->default('normal')->after('total_amount');
                });
            }
        }

        // ── Mode columns on first-issue documents ──
        foreach ([
            'old_transcripts', 'lor_22_26', 'moi_22_26', 'migration_22_26',
            'consolidated_marksheet_22_26', 'lor_new', 'moi_new', 'migration_new',
            'consolidated_marksheet_new',
        ] as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            if (!Schema::hasColumn($table, 'mode')) {
                // First-issue rows snapshot their fee at approve time (amount).
                Schema::table($table, function (Blueprint $t) {
                    $t->string('mode', 10)->default('normal')->after('status');
                });
            }
        }
    }

    /**
     * Add {name}_express_fee for each given fee column — idempotent. MySQL DDL
     * is non-transactional, so a partially-applied run must be safe to re-run.
     */
    private function addExpressColumns(string $table, array $feeColumns): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }

        foreach ($feeColumns as $col) {
            if (!Schema::hasColumn($table, $col)) {
                continue; // source fee column missing — nothing to mirror
            }
            $expressCol = $col . '_express';
            if (Schema::hasColumn($table, $expressCol)) {
                continue;
            }
            Schema::table($table, function (Blueprint $t) use ($col, $expressCol) {
                $t->decimal($expressCol, 10, 2)->default(0)->after($col);
            });
        }
    }

    public function down(): void
    {
        // Not destructively reversible — express columns/modes carry config and
        // application history. Intentionally a no-op.
    }
};
