<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_info', function (Blueprint $table) {
            $table->string('youtube')->nullable()->after('linkedin');
            $table->string('thread')->nullable()->after('youtube');
        });
    }

    public function down(): void
    {
        Schema::table('admin_info', function (Blueprint $table) {
            $table->dropColumn(['youtube', 'thread']);
        });
    }
};
