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
            $table->string('video_img_tag')->nullable();
            $table->string('video_img')->nullable();
            $table->string('video_url')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('youtube_contents');
    }
};
