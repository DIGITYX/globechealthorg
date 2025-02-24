<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_contents', function (Blueprint $table) {
            $table->id();
            $table->text('landing_headline')->nullable();
            $table->text('landing_videotagline')->nullable();
            $table->string('landing_videofile')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_contents');
    }
};
