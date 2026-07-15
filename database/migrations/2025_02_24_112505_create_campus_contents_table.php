<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campus_contents', function (Blueprint $table) {
            $table->id();
            $table->string('img_tag');
            $table->string('campus_img');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campus_contents');
    }
};
