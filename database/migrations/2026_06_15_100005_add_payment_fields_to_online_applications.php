<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('online_applications', function (Blueprint $table) {
            $table->string('payment_status')->nullable()->after('status');
            $table->string('payment_mode')->nullable()->after('payment_status');
            $table->string('payment_transaction_id')->nullable()->after('payment_mode');
            $table->string('payment_document')->nullable()->after('payment_transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('online_applications', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'payment_mode', 'payment_transaction_id', 'payment_document']);
        });
    }
};
