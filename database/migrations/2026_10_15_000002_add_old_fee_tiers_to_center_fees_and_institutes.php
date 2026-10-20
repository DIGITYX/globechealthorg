<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * New-student center fee now carries three OLD fee tiers (like the three
     * center fee tiers), and an institute can be allotted one of them. When a
     * concluded (old) session is chosen on a new-student admission, the fee
     * comes from the institute's allotted old fee tier.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('center_fees', 'old_fee1')) {
            Schema::table('center_fees', function (Blueprint $table) {
                $table->decimal('old_fee1', 10, 2)->unsigned()->default(0)->after('center_fee3');
                $table->decimal('old_fee2', 10, 2)->unsigned()->default(0)->after('old_fee1');
                $table->decimal('old_fee3', 10, 2)->unsigned()->default(0)->after('old_fee2');
            });
        }

        // Backfill the three tiers from the legacy single old_fee column so no
        // existing pricing is lost. (The legacy column is kept for compatibility,
        // but the app now reads old_fee1 / old_fee2 / old_fee3.)
        if (Schema::hasColumn('center_fees', 'old_fee')) {
            DB::table('center_fees')->update([
                'old_fee1' => DB::raw('old_fee'),
                'old_fee2' => DB::raw('old_fee'),
                'old_fee3' => DB::raw('old_fee'),
            ]);
        }

        if (!Schema::hasColumn('add_institute', 'old_fee_type')) {
            Schema::table('add_institute', function (Blueprint $table) {
                // Allotted OLD fee tier for the NEW-student center fee (center_fees.old_fee1/2/3).
                $table->enum('old_fee_type', ['old_fee1', 'old_fee2', 'old_fee3'])
                    ->nullable()
                    ->after('center_fee_type');
            });
        }
    }

    public function down(): void
    {
        Schema::table('center_fees', function (Blueprint $table) {
            $table->dropColumn(['old_fee1', 'old_fee2', 'old_fee3']);
        });

        Schema::table('add_institute', function (Blueprint $table) {
            $table->dropColumn('old_fee_type');
        });
    }
};
