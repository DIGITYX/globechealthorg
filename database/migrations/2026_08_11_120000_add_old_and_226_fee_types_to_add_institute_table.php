<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('add_institute', function (Blueprint $table) {
            // Allotted fee tier for OLD-student admissions (academic old center fee:
            // old_center_fees.old_fee1 / old_fee2 / old_fee3 / consultant_fee)
            $table->enum('old_center_fee_type', ['old_fee1', 'old_fee2', 'old_fee3', 'consultant_fee'])
                ->nullable()
                ->after('center_fee_type');

            // Allotted fee tier for 22-26 admissions (academic 22-26 center fee:
            // old_center_fees_22_26.old_fee1 / old_fee2 / old_fee3 / new_fee / consultant_fee)
            $table->enum('fee_226_type', ['old_fee1', 'old_fee2', 'old_fee3', 'new_fee', 'consultant_fee'])
                ->nullable()
                ->after('old_center_fee_type');
        });
    }

    public function down(): void
    {
        Schema::table('add_institute', function (Blueprint $table) {
            $table->dropColumn(['old_center_fee_type', 'fee_226_type']);
        });
    }
};
