<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institute_wallets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id')->unique();
            $table->foreign('institute_id')
                ->references('id')
                ->on('add_institute')
                ->onDelete('cascade');
            $table->decimal('balance', 12, 2)->unsigned()->default(0.00);
            $table->decimal('total_credited', 12, 2)->unsigned()->default(0.00);
            $table->decimal('total_debited', 12, 2)->unsigned()->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institute_wallets');
    }
};
