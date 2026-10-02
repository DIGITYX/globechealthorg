<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('about_us_contents', function (Blueprint $table) {
            // Raw-HTML content box (admin pastes markup directly; rendered
            // unescaped on the frontend). Separate from `body`, which some
            // sections already use for a plain-text paragraph or, for footer
            // links, the link's destination URL. longtext (not text) so a
            // large HTML document is never at risk of a byte-length overflow.
            $table->longText('description')->nullable()->after('body');
        });
    }

    public function down(): void
    {
        Schema::table('about_us_contents', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
