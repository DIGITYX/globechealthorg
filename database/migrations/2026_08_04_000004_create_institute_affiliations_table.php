<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institute_affiliations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id');
            $table->string('affiliation_type')->nullable();
            $table->string('scope_of_affiliation')->nullable();
            $table->string('level_of_courses')->nullable();
            $table->timestamps();

            $table->foreign('institute_id')
                ->references('id')
                ->on('add_institute')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institute_affiliations');
    }
};
