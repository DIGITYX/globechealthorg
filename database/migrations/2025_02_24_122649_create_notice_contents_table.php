<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notice_contents', function (Blueprint $table) {
            $table->id();
            $table->string('notice_content');
            $table->string('notice_file');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notice_contents');
    }
};
