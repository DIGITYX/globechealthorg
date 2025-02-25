<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('placementpartner_contents', function (Blueprint $table) {
            $table->id();
            $table->string('partner_name')->nullable();
            $table->string('partner_img')->nullable();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('placementpartner_contents');
    }
};
