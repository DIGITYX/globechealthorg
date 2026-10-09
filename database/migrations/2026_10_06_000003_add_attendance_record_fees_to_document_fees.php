<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Attendance-record fees on both document-fee screens.
 *
 * These are the subject-wise attendance RECORD, which is a different document
 * from the existing `attendance_new_fee` (that one prices the Attendance
 * Certificate). Namespaced as `attendance_record_*` so the two never collide.
 *
 * Existing columns keep their meaning (NORMAL fee) and express defaults to 0,
 * matching the convention every other fee column in this codebase follows.
 *
 * A duplicate fee is included because the record takes part in the standard
 * Duplicate Document flow alongside transcript, marksheet and the certificates.
 */
return new class extends Migration
{
    private const COLUMNS = ['attendance_record_new_fee', 'attendance_record_duplicate_fee'];

    public function up(): void
    {
        foreach (['document_fees_22_26', 'document_fees_new'] as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach (self::COLUMNS as $col) {
                if (!Schema::hasColumn($table, $col)) {
                    Schema::table($table, function (Blueprint $t) use ($col) {
                        $t->decimal($col, 10, 2)->default(0);
                    });
                }
                if (!Schema::hasColumn($table, $col . '_express')) {
                    Schema::table($table, function (Blueprint $t) use ($col) {
                        $t->decimal($col . '_express', 10, 2)->default(0);
                    });
                }
            }
        }
    }

    public function down(): void
    {
        // Carries live configuration; not destructively reversible.
    }
};
