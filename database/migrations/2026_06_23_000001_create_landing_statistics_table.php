<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_statistics', function (Blueprint $table) {
            $table->id();
            $table->string('stat_key')->unique();
            $table->integer('stat_value')->nullable();
            $table->boolean('use_dynamic')->default(false);
            $table->timestamps();
        });

        DB::table('landing_statistics')->insert([
            ['stat_key' => 'courses', 'stat_value' => 4, 'use_dynamic' => false, 'created_at' => now(), 'updated_at' => now()],
            ['stat_key' => 'students', 'stat_value' => 2, 'use_dynamic' => false, 'created_at' => now(), 'updated_at' => now()],
            ['stat_key' => 'placements', 'stat_value' => 5, 'use_dynamic' => false, 'created_at' => now(), 'updated_at' => now()],
            ['stat_key' => 'members', 'stat_value' => 5, 'use_dynamic' => false, 'created_at' => now(), 'updated_at' => now()],
            ['stat_key' => 'study_centers', 'stat_value' => 2, 'use_dynamic' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_statistics');
    }
};