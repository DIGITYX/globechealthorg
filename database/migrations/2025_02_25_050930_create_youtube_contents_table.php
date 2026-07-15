<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('youtube_contents', function (Blueprint $table) {
            $table->id();
            $table->string('video_img_tag');
            $table->string('video_url');
            $table->string('video_img');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('youtube_contents');
    }
};
