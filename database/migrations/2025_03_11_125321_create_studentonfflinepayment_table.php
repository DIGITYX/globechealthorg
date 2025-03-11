<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studentonfflinepayment', function (Blueprint $table) {
            $table->id();
            $table->string('supported-document')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studentonfflinepayment');
    }
};
