<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The line shown under an institute's name (GAHSC: "An Autonomous Council Registered by Government of India"). */
return new class extends Migration
{
    protected $connection = 'landlord';

    public function up(): void
    {
        Schema::connection('landlord')->table('tenants', function (Blueprint $t) {
            $t->string('tagline', 160)->nullable()->after('short_name');
        });
    }

    public function down(): void
    {
        Schema::connection('landlord')->table('tenants', fn (Blueprint $t) => $t->dropColumn('tagline'));
    }
};
