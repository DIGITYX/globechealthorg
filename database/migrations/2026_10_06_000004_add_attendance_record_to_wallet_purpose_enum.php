<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Wallet purposes for the attendance record.
 *
 * The enum is rewritten in full every time a purpose is added, so it starts
 * from the current column definition rather than a hard-coded list — otherwise
 * this would silently drop any purpose added after it was written.
 */
return new class extends Migration
{
    public function up(): void
    {
        $current = DB::selectOne("SHOW COLUMNS FROM wallet_transactions LIKE 'purpose'");
        $values = [];
        if ($current && preg_match_all("/'([^']+)'/", (string) $current->Type, $m)) {
            $values = $m[1];
        }

        foreach (['student_226_attendance_record', 'student_new_attendance_record'] as $purpose) {
            if (!in_array($purpose, $values, true)) {
                $values[] = $purpose;
            }
        }

        $list = implode(',', array_map(fn ($v) => "'{$v}'", $values));
        DB::statement("ALTER TABLE wallet_transactions MODIFY purpose ENUM({$list}) NULL DEFAULT NULL");
    }

    public function down(): void
    {
        $current = DB::selectOne("SHOW COLUMNS FROM wallet_transactions LIKE 'purpose'");
        $values = [];
        if ($current && preg_match_all("/'([^']+)'/", (string) $current->Type, $m)) {
            $values = array_values(array_diff($m[1], ['student_226_attendance_record', 'student_new_attendance_record']));
        }

        $list = implode(',', array_map(fn ($v) => "'{$v}'", $values));
        DB::statement("ALTER TABLE wallet_transactions MODIFY purpose ENUM({$list}) NULL DEFAULT NULL");
    }
};
