<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ERP — office visitor register and asset register (additive).
 * Visitors: who came, whom they met, in and out times. Only what the front desk needs;
 * phone numbers are cleared automatically after 180 days.
 * Assets: what the institute owns, where it is, who looks after it, warranty,
 * service, repairs and disposal (disposal needs the admin).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('erp_visitors', function (Blueprint $t) {
            $t->id();
            $t->string('pass_no', 20)->unique();                 // V-YYMMDD-NNN
            $t->string('name', 120);
            $t->string('phone', 20)->nullable();
            $t->string('coming_from', 150)->nullable();
            $t->string('purpose', 20);
            $t->string('to_meet', 120)->nullable();
            $t->unsignedTinyInteger('people')->default(1);
            $t->string('id_seen', 30)->nullable();               // type of ID shown, never the number
            $t->string('status', 10)->default('in')->index();    // expected, in, out, cancelled
            $t->date('visit_date')->index();
            $t->dateTime('in_at')->nullable();
            $t->dateTime('out_at')->nullable();
            $t->string('note', 300)->nullable();
            $t->string('created_by_type', 10);
            $t->unsignedBigInteger('created_by');
            $t->timestamps();
        });
        Schema::create('erp_assets', function (Blueprint $t) {
            $t->id();
            $t->string('code', 30)->unique();
            $t->string('name', 150);
            $t->string('category', 60)->index();
            $t->string('brand_model', 150)->nullable();
            $t->string('serial_no', 100)->nullable()->index();
            $t->string('location', 150)->nullable()->index();
            $t->string('custodian', 120)->nullable();
            $t->unsignedSmallInteger('quantity')->default(1);
            $t->date('purchase_date')->nullable();
            $t->string('vendor', 150)->nullable();
            $t->decimal('cost', 12, 2)->nullable();
            $t->unsignedTinyInteger('life_years')->default(5);  // for the book value estimate (straight line)
            $t->string('bill_path')->nullable();
            $t->date('warranty_until')->nullable()->index();
            $t->date('next_service_on')->nullable()->index();
            $t->string('status', 20)->default('in_use')->index(); // in_use, in_store, repair, dispose_requested, disposed
            $t->string('condition', 10)->default('good');           // good, fair, poor
            $t->string('notes', 500)->nullable();
            $t->dateTime('disposed_at')->nullable();
            $t->string('disposal_note', 300)->nullable();
            $t->string('created_by_type', 10);
            $t->unsignedBigInteger('created_by');
            $t->timestamps();
        });
        Schema::create('erp_asset_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('erp_asset_id')->constrained('erp_assets')->cascadeOnDelete();
            $t->string('type', 20);                              // added, moved, repair, service, status, edited, dispose_request, disposed
            $t->string('note', 300)->nullable();
            $t->decimal('cost', 12, 2)->nullable();
            $t->string('actor_type', 10);
            $t->unsignedBigInteger('actor_id');
            $t->string('actor_name')->nullable();
            $t->dateTime('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('erp_asset_events');
        Schema::dropIfExists('erp_assets');
        Schema::dropIfExists('erp_visitors');
    }
};
