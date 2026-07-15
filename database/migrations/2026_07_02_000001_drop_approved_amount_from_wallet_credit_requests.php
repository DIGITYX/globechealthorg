<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallet_credit_requests', function (Blueprint $table) {
            if (Schema::hasColumn('wallet_credit_requests', 'approved_amount')) {
                $table->dropColumn('approved_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('wallet_credit_requests', function (Blueprint $table) {
            $table->decimal('approved_amount', 12, 2)->nullable();
        });
    }
};
