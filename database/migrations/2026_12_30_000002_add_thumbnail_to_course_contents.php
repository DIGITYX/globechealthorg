<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A small copy of each course poster, for the cards on /courses.
 *
 * The full poster is about 120 KB; with 38 cards on one page that is several
 * megabytes a phone would download to show thumbnails a few hundred pixels
 * wide. The card uses this column when it is set and falls back to the full
 * image when it is not, so an older row keeps working untouched.
 *
 * down() is deliberately empty — nothing is ever dropped.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_contents', function (Blueprint $table) {
            if (!Schema::hasColumn('course_contents', 'course_img_thumb')) {
                $table->string('course_img_thumb')->nullable()->after('course_img');
            }
        });
    }

    public function down(): void
    {
        // Nothing is dropped.
    }
};
