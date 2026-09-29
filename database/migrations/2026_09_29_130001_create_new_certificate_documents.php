<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Six additional NEW STUDENT documents — exact mirror of the 22-26
 * certificate documents (provisional/character/bonafide/transfer/
 * course-completion/attendance): institute request → admin approve with
 * eligibility + wallet debit → both panels view the approved doc.
 *
 * One table per document (mirroring lor_new), a normal + express fee column
 * pair per document on document_fees_new, and wallet purpose enum values.
 */
return new class extends Migration
{
    /** [table, doc_no_column] pairs — doc numbers minted at approval. */
    public const TABLES = [
        'provisional_certificate_new' => 'certificate_no',
        'character_certificate_new' => 'certificate_no',
        'bonafide_certificate_new' => 'certificate_no',
        'transfer_certificate_new' => 'certificate_no',
        'course_completion_new' => 'certificate_no',
        'attendance_certificate_new' => 'certificate_no',
    ];

    /** Wallet purpose enum value per document. */
    public const PURPOSES = [
        'student_new_provisional',
        'student_new_character',
        'student_new_bonafide',
        'student_new_transfer',
        'student_new_course_completion',
        'student_new_attendance',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $table => $noCol) {
            if (!Schema::hasTable($table)) {
                Schema::create($table, function (Blueprint $t) use ($noCol) {
                    $t->id();
                    $t->unsignedBigInteger('institute_id');
                    $t->string('institute_name');
                    $t->string('enrollment_no');
                    $t->string('student_name');
                    $t->string('course')->nullable();
                    $t->string('department')->nullable();

                    // Lifecycle: request → approved | rejected (LOR-style)
                    $t->enum('status', ['request', 'approved', 'rejected'])->default('request');
                    $t->string('mode', 10)->default('normal');          // processing mode at request time
                    $t->decimal('amount', 10, 2)->nullable();           // fee debited at approval
                    $t->unsignedBigInteger('wallet_txn_id')->nullable();
                    $t->string($noCol)->nullable();                     // doc number minted at approval
                    $t->date('issue_date')->nullable();
                    $t->string('serial_no', 20)->nullable();            // site-wide unique
                    $t->string('barcode', 30)->nullable();              // site-wide unique
                    $t->text('rejection_reason')->nullable();

                    $t->timestamp('requested_at')->nullable();
                    $t->timestamp('approved_at')->nullable();

                    $t->timestamps();

                    $t->index('enrollment_no');
                    $t->index('institute_id');
                    $t->index('status');
                });
            }
        }

        // ── Fee columns on document_fees_new (normal + express per doc) ──
        if (Schema::hasTable('document_fees_new')) {
            $feeCols = [
                'provisional_new_fee',
                'provisional_new_fee_express',
                'provisional_duplicate_fee',
                'provisional_duplicate_fee_express',
                'character_new_fee',
                'character_new_fee_express',
                'character_duplicate_fee',
                'character_duplicate_fee_express',
                'bonafide_new_fee',
                'bonafide_new_fee_express',
                'bonafide_duplicate_fee',
                'bonafide_duplicate_fee_express',
                'transfer_new_fee',
                'transfer_new_fee_express',
                'transfer_duplicate_fee',
                'transfer_duplicate_fee_express',
                'course_completion_new_fee',
                'course_completion_new_fee_express',
                'course_completion_duplicate_fee',
                'course_completion_duplicate_fee_express',
                'attendance_new_fee',
                'attendance_new_fee_express',
                'attendance_duplicate_fee',
                'attendance_duplicate_fee_express',
            ];
            foreach ($feeCols as $col) {
                if (!Schema::hasColumn('document_fees_new', $col)) {
                    Schema::table('document_fees_new', function (Blueprint $t) use ($col) {
                        $t->decimal($col, 10, 2)->default(0)->after('migration_duplicate_fee_express');
                    });
                }
            }
        }

        // ── Wallet purpose enum values ──
        $this->extendWalletPurposes(self::PURPOSES);
    }

    /**
     * Append purposes to the wallet_transactions purpose ENUM (idempotent —
     * re-reads the current enum and only adds missing values).
     */
    private function extendWalletPurposes(array $newPurposes): void
    {
        $rows = DB::select('SHOW COLUMNS FROM wallet_transactions WHERE Field = ?', ['purpose']);
        if (empty($rows)) {
            return;
        }

        preg_match('/^enum\((.*)\)$/', $rows[0]->Type, $m);
        $existing = str_getcsv($m[1] ?? '', ',', "'");

        $missing = array_values(array_diff($newPurposes, $existing));
        if (empty($missing)) {
            return;
        }

        $all = array_merge($existing, $missing);
        $enum = 'enum(' . implode(',', array_map(
            fn ($v) => "'" . str_replace("'", "''", $v) . "'",
            $all
        )) . ")";

        DB::statement("ALTER TABLE wallet_transactions MODIFY purpose {$enum} NOT NULL");
    }

    public function down(): void
    {
        foreach (array_keys(self::TABLES) as $table) {
            Schema::dropIfExists($table);
        }
    }
};
