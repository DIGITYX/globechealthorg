<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Online payments through Razorpay (centre wallet top-up, student portal activation).
 * Also lets the wallet ledger record an "online_payment" credit.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('online_payments')) {
            Schema::create('online_payments', function (Blueprint $table) {
                $table->id();
                $table->string('purpose', 30);                 // wallet_topup | portal_activation
                $table->string('payer_type', 20);              // center | student
                $table->string('payer_ref', 150);              // institute id, or "source|enrollment"
                $table->string('payer_name')->nullable();
                $table->unsignedInteger('amount_paise');
                $table->char('currency', 3)->default('INR');
                $table->string('rzp_order_id', 40)->unique();
                $table->string('rzp_payment_id', 40)->nullable()->unique();
                $table->string('status', 12)->default('created'); // created | paid | failed
                $table->string('method', 20)->nullable();      // upi, card, netbanking, wallet…
                $table->string('fulfil_ref', 60)->nullable();  // wallet transaction / activation id
                $table->string('error', 255)->nullable();
                $table->json('meta')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
                $table->index(['payer_type', 'payer_ref']);
                $table->index(['status', 'created_at']);
            });
        }

        if (Schema::hasTable('wallet_transactions') && DB::getDriverName() === 'mysql') {
            $type = (string) DB::table('information_schema.COLUMNS')->where('TABLE_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', 'wallet_transactions')->where('COLUMN_NAME', 'purpose')->value('COLUMN_TYPE');
            if (str_starts_with($type, 'enum(') && !str_contains($type, "'online_payment'")) {
                DB::statement('ALTER TABLE wallet_transactions MODIFY purpose ' . substr($type, 0, -1) . ",'online_payment') NULL");
            }
            $by = (string) DB::table('information_schema.COLUMNS')->where('TABLE_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', 'wallet_transactions')->where('COLUMN_NAME', 'performed_by_type')->value('COLUMN_TYPE');
            if (str_starts_with($by, 'enum(') && !str_contains($by, "'system'")) {
                DB::statement('ALTER TABLE wallet_transactions MODIFY performed_by_type ' . substr($by, 0, -1) . ",'system') NOT NULL");
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('online_payments');
    }
};
