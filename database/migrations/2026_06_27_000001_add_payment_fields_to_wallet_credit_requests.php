<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallet_credit_requests', function (Blueprint $table) {
            $table->string('payment_reference')->nullable()->after('approved_amount');
            $table->string('payment_mode')->nullable()->after('payment_reference');
            $table->date('payment_date')->nullable()->after('payment_mode');
        });
    }

    public function down(): void
    {
        Schema::table('wallet_credit_requests', function (Blueprint $table) {
            $table->dropColumn(['payment_reference', 'payment_mode', 'payment_date']);
        });
    }
};