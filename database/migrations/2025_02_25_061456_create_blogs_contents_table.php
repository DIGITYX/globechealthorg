<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blogs_contents', function (Blueprint $table) {
            $table->id();
            $table->string('blog_title');
            $table->text('blog_content');
            $table->string('blog_image');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs_contents');
    }
};
