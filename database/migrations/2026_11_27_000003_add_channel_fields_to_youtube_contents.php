<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Popular Stories from the YouTube channel. Rows synced from the channel carry
 * the video id and its details; thumbnails come from YouTube's image CDN, so
 * video_img (an uploaded picture, used by manual rows) becomes optional.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('youtube_contents', function (Blueprint $t) {
            $t->string('video_img_tag')->nullable()->change();
            $t->string('video_img')->nullable()->change();
            $t->string('video_id', 20)->nullable()->unique()->after('id');
            $t->string('title')->nullable()->after('video_id');
            $t->text('description')->nullable()->after('title');
            $t->date('published_at')->nullable()->after('description');
            $t->unsignedInteger('duration_seconds')->nullable()->after('published_at');
            $t->unsignedInteger('views')->nullable()->after('duration_seconds');
            $t->boolean('is_short')->default(false)->after('views');
            $t->string('category', 30)->nullable()->after('is_short');
            $t->boolean('is_visible')->default(true)->after('category');
            $t->string('source', 10)->default('manual')->after('is_visible');   // manual | youtube
            $t->index(['is_visible', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::table('youtube_contents', function (Blueprint $t) {
            $t->dropIndex(['is_visible', 'published_at']);
            $t->dropUnique(['video_id']);
            $t->dropColumn(['video_id', 'title', 'description', 'published_at', 'duration_seconds', 'views', 'is_short', 'category', 'is_visible', 'source']);
        });
    }
};
