<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_credit_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id');
            $table->foreign('institute_id')
                ->references('id')
                ->on('add_institute')
                ->onDelete('cascade');
            $table->decimal('requested_amount', 12, 2);
            $table->decimal('approved_amount', 12, 2)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('institute_note')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamp('requested_at')->useCurrent();
            $table->timestamp('actioned_at')->nullable();
            $table->unsignedBigInteger('actioned_by')->nullable();
            $table->foreign('actioned_by')
                ->references('id')
                ->on('admins_credentials')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_credit_requests');
    }
};
