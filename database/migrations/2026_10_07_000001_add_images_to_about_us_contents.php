<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('about_us_contents', function (Blueprint $table) {
            // Image gallery for a section (used by the footer "Activities"
            // pages — one or many uploaded images). Stored as a JSON array of
            // storage paths (e.g. ["activity-images/abc.jpg", ...]). Nullable
            // so every existing row and every non-image section is unaffected.
            $table->json('images')->nullable()->after('items');
        });
    }

    public function down(): void
    {
        Schema::table('about_us_contents', function (Blueprint $table) {
            $table->dropColumn('images');
        });
    }
};
