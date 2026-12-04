<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** API keys entered by the admin (Integrations page), encrypted with APP_KEY. */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('app_secrets')) {
            Schema::create('app_secrets', function (Blueprint $table) {
                $table->id();
                $table->string('name', 80)->unique();
                $table->text('value');
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_secrets');
    }
};
