<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** An institute's own mail server (optional): emails then go from its own address. */
return new class extends Migration
{
    protected $connection = 'landlord';

    public function up(): void
    {
        Schema::connection('landlord')->table('tenants', function (Blueprint $t) {
            $t->string('mail_from_address', 190)->nullable();
            $t->string('mail_host', 190)->nullable();
            $t->unsignedSmallInteger('mail_port')->nullable();
            $t->string('mail_encryption', 8)->nullable();
            $t->string('mail_username', 190)->nullable();
            $t->text('mail_password')->nullable();   // encrypted
        });
    }

    public function down(): void
    {
        Schema::connection('landlord')->table('tenants', fn (Blueprint $t) => $t->dropColumn(['mail_from_address', 'mail_host', 'mail_port', 'mail_encryption', 'mail_username', 'mail_password']));
    }
};
