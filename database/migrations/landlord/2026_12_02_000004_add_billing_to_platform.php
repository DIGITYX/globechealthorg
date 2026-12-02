<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Institute self-service billing: an institute admin sends a payment proof
 * (a pending subscription with a screenshot); the platform's own payment
 * details live in platform_settings.
 */
return new class extends Migration
{
    protected $connection = 'landlord';

    public function up(): void
    {
        Schema::connection('landlord')->table('subscriptions', function (Blueprint $t) {
            $t->string('proof_path')->nullable()->after('notes');
            $t->string('submitted_by')->nullable()->after('proof_path');
            $t->dateTime('submitted_at')->nullable()->after('submitted_by');
        });
        Schema::connection('landlord')->create('platform_settings', function (Blueprint $t) {
            $t->string('key', 60)->primary();
            $t->text('value')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('landlord')->dropIfExists('platform_settings');
        Schema::connection('landlord')->table('subscriptions', fn (Blueprint $t) => $t->dropColumn(['proof_path', 'submitted_by', 'submitted_at']));
    }
};
