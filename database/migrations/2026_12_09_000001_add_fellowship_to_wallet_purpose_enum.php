<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Wallet purpose for a centre's Fellowship admission (charged when the admin approves).
 * Rebuilt from the current column so no purpose added later is lost.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->rewrite(fn (array $v) => in_array('fellowship_admission_institute', $v, true) ? $v : [...$v, 'fellowship_admission_institute']);
    }

    public function down(): void
    {
        $this->rewrite(fn (array $v) => array_values(array_diff($v, ['fellowship_admission_institute'])));
    }

    private function rewrite(callable $change): void
    {
        $current = DB::selectOne("SHOW COLUMNS FROM wallet_transactions LIKE 'purpose'");
        if (!$current || !str_starts_with(strtolower((string) $current->Type), 'enum(') || !preg_match_all("/'([^']+)'/", (string) $current->Type, $m)) {
            return;   // not an enum (e.g. a plain string column): nothing to do
        }
        $list = implode(',', array_map(fn ($v) => "'{$v}'", $change($m[1])));
        DB::statement("ALTER TABLE wallet_transactions MODIFY purpose ENUM({$list}) NULL DEFAULT NULL");
    }
};
