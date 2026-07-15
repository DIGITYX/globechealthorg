<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('add_sign', function (Blueprint $table) {
            $table->string('stamp_pic')->nullable()->after('director_academics');
        });
    }

    public function down(): void
    {
        Schema::table('add_sign', function (Blueprint $table) {
            $table->dropColumn('stamp_pic');
        });
    }
};
