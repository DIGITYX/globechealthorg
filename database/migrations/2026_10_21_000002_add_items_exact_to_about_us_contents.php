<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Item sections (FAQ lists, cards, chips, steps...) were always merged
     * over the design defaults by position, so an admin could edit an item
     * but never remove one — the default row came back on the next render.
     *
     * Once the admin adds or removes a row for a section, that section's
     * saved list becomes authoritative; items_exact records that.
     */
    public function up(): void
    {
        if (!Schema::hasTable('about_us_contents') || Schema::hasColumn('about_us_contents', 'items_exact')) {
            return;
        }

        Schema::table('about_us_contents', function (Blueprint $table) {
            $table->boolean('items_exact')->default(false)->after('items');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('about_us_contents') || !Schema::hasColumn('about_us_contents', 'items_exact')) {
            return;
        }

        Schema::table('about_us_contents', function (Blueprint $table) {
            $table->dropColumn('items_exact');
        });
    }
};
