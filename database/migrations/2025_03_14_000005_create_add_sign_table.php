<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('add_sign', function (Blueprint $table) {
            $table->id();
            $table->string('examination_controller');
            $table->string('prepared_by');
            $table->string('checked_by');
            $table->string('verified_by')->nullable();
            $table->string('director_academics')->nullable();
            $table->string('stamp_pic')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('add_sign');
    }
};
