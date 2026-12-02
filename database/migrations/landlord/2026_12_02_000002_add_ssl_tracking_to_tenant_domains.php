<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SSL for institutes' own web addresses: the server script
 * /usr/local/sbin/gahsc-tenant-ssl fills these in.
 */
return new class extends Migration
{
    protected $connection = 'landlord';

    public function up(): void
    {
        Schema::connection('landlord')->table('tenant_domains', function (Blueprint $t) {
            $t->string('ssl_note', 250)->nullable()->after('ssl_status');
            $t->dateTime('ssl_checked_at')->nullable()->after('ssl_note');
            $t->unsignedSmallInteger('ssl_attempts')->default(0)->after('ssl_checked_at');
            $t->date('ssl_expires_on')->nullable()->after('ssl_attempts');
        });
    }

    public function down(): void
    {
        Schema::connection('landlord')->table('tenant_domains', function (Blueprint $t) {
            $t->dropColumn(['ssl_note', 'ssl_checked_at', 'ssl_attempts', 'ssl_expires_on']);
        });
    }
};
