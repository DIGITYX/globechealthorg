<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Gives the "trending courses" cards a real title, a link to the course master
 * and a way to be hidden or reordered.
 *
 * Until now the card heading came from course_img_tags, which the admin form
 * fills with SEO keywords — so a card could show a whole keyword list as its
 * title. course_title holds the heading; course_img_tags goes back to being
 * what it says it is.
 *
 * academic_course_id points at create_courses, so a card's detail page can show
 * the real duration, eligibility, overview, outcomes and careers instead of
 * prose written by hand. It is nullable: a poster for a course that is not in
 * the master yet still works, it just shows less.
 *
 * is_visible lets a card be taken off the site without deleting the row.
 * down() is deliberately empty — nothing is ever dropped.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_contents', function (Blueprint $table) {
            if (!Schema::hasColumn('course_contents', 'course_title')) {
                $table->string('course_title')->nullable()->after('id');
            }
            if (!Schema::hasColumn('course_contents', 'academic_course_id')) {
                $table->unsignedBigInteger('academic_course_id')->nullable()->after('course_description');
            }
            if (!Schema::hasColumn('course_contents', 'poster_key')) {
                $table->string('poster_key', 100)->nullable()->after('academic_course_id');
            }
            if (!Schema::hasColumn('course_contents', 'display_order')) {
                $table->integer('display_order')->default(0)->after('poster_key');
            }
            if (!Schema::hasColumn('course_contents', 'is_visible')) {
                $table->boolean('is_visible')->default(true)->after('display_order');
            }
        });

        if (!$this->hasIndex('course_contents', 'course_contents_poster_key_unique')) {
            Schema::table('course_contents', function (Blueprint $table) {
                $table->unique('poster_key', 'course_contents_poster_key_unique');
            });
        }

        if (!$this->hasIndex('course_contents', 'course_contents_visible_order_index')) {
            Schema::table('course_contents', function (Blueprint $table) {
                $table->index(['is_visible', 'display_order'], 'course_contents_visible_order_index');
            });
        }
    }

    public function down(): void
    {
        // Nothing is dropped: the columns stay so no card loses its title.
    }

    private function hasIndex(string $table, string $index): bool
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', $table)
            ->where('index_name', $index)
            ->exists();
    }
};
