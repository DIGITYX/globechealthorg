<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the "new fee" field to the Academics 22-26 center fee table.
     * Field order: old fee 1, old fee 2, old fee 3, new fee, consultant fee.
     */
    public function up(): void
    {
        Schema::table('old_center_fees_22_26', function (Blueprint $table) {
            if (!Schema::hasColumn('old_center_fees_22_26', 'new_fee')) {
                $table->decimal('new_fee', 10, 2)->unsigned()->default(0)->after('old_fee3');
            }
        });
    }

    public function down(): void
    {
        Schema::table('old_center_fees_22_26', function (Blueprint $table) {
            if (Schema::hasColumn('old_center_fees_22_26', 'new_fee')) {
                $table->dropColumn('new_fee');
            }
        });
    }
};
