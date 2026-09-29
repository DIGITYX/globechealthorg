<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Six additional 22-26 documents — same simplified LOR-style flow (institute
 * request → admin approve with eligibility + wallet debit → approved):
 *   Provisional Certificate, Character Certificate, Bonafide Certificate,
 *   Transfer Certificate, Course Completion Certificate, Attendance Certificate.
 *
 * One table per document (mirroring lor_22_26), a normal + express fee column
 * pair per document on document_fees_22_26, and wallet purpose enum values.
 */
return new class extends Migration
{
    /** [table, doc_no_column] pairs — doc numbers minted at approval. */
    public const TABLES = [
        'provisional_certificate_22_26' => 'certificate_no',
        'character_certificate_22_26' => 'certificate_no',
        'bonafide_certificate_22_26' => 'certificate_no',
        'transfer_certificate_22_26' => 'certificate_no',
        'course_completion_22_26' => 'certificate_no',
        'attendance_certificate_22_26' => 'certificate_no',
    ];

    /** Wallet purpose enum value per document. */
    public const PURPOSES = [
        'student_226_provisional',
        'student_226_character',
        'student_226_bonafide',
        'student_226_transfer',
        'student_226_course_completion',
        'student_226_attendance',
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

        // ── Fee columns on document_fees_22_26 (normal + express per doc) ──
        if (Schema::hasTable('document_fees_22_26')) {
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
                if (!Schema::hasColumn('document_fees_22_26', $col)) {
                    Schema::table('document_fees_22_26', function (Blueprint $t) use ($col) {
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
        $col = DB::select("SHOW COLUMNS FROM wallet_transactions LIKE 'purpose'");
        if (empty($col)) {
            return;
        }
        preg_match("/^enum\((.*)\)$/", $col[0]->Type, $m);
        if (empty($m[1])) {
            return;
        }
        $current = array_map(fn ($v) => trim($v, "'"), explode(',', $m[1]));
        $missing = array_values(array_diff($newPurposes, $current));
        if (empty($missing)) {
            return;
        }
        $all = array_merge($current, $missing);
        $enum = "enum('" . implode("','", $all) . "')";
        DB::statement("ALTER TABLE wallet_transactions MODIFY purpose {$enum} NULL");
    }

    public function down(): void
    {
        foreach (array_keys(self::TABLES) as $table) {
            Schema::dropIfExists($table);
        }
        // Fee columns + enum values intentionally kept (non-destructive).
    }
};
