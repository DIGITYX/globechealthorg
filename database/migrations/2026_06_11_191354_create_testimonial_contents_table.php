<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create("testimonial_contents", function (Blueprint $table) {
            $table->id();
            $table->string("testimonial_name");
            $table->string("testimonial_designation");
            $table->text("testimonial_review");
            $table
                ->tinyInteger("testimonial_rating")
                ->default(5)
                ->comment("1-5");
            $table->string("testimonial_image")->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("testimonial_contents");
    }
};
