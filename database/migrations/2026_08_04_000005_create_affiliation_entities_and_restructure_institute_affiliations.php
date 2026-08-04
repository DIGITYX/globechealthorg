<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Master list of affiliation options (managed in admin → Institute → affiliation details)
        Schema::create('affiliation_entities', function (Blueprint $table) {
            $table->id();
            $table->string('field_type'); // affiliation_type | scope_of_affiliation | level_of_courses
            $table->string('value');
            $table->timestamps();
        });

        // Restructure institute_affiliations: one row per selected option per institute
        Schema::dropIfExists('institute_affiliations');
        Schema::create('institute_affiliations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id');
            $table->string('field_type'); // affiliation_type | scope_of_affiliation | level_of_courses
            $table->string('value');
            $table->timestamps();

            $table->foreign('institute_id')
                ->references('id')
                ->on('add_institute')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliation_entities');

        Schema::dropIfExists('institute_affiliations');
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
};
