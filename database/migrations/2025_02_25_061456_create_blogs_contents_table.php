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
            $table->string('blog_title')->nullable();
            $table->string('blog_content')->nullable();
            $table->string('blog_image')->nullable();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('blogs_contents');
    }
};
