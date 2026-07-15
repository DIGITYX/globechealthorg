<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admit_cards', function (Blueprint $table) {
            $table->string('year')->nullable()->after('exam_held');
            $table->string('semester')->nullable()->after('year');
        });
    }

    public function down(): void
    {
        Schema::table('admit_cards', function (Blueprint $table) {
            $table->dropColumn(['year', 'semester']);
        });
    }
};
