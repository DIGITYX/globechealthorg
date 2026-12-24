<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * AI lecture media per study-material unit (made by `php artisan lms:media`):
 * audio (MP3) and video (slides + voice, MP4) in storage/app/lms-media/<id>/.
 * media_hash = hash of the text the media was made from; a changed text is remade automatically.
 * also_keys = the subject's ALSO names (for links from the public programme pages).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('lms_materials')) {
            return;
        }
        Schema::table('lms_materials', function (Blueprint $t) {
            if (!Schema::hasColumn('lms_materials', 'also_keys')) {
                $t->text('also_keys')->nullable()->after('subject_key');
            }
            if (!Schema::hasColumn('lms_materials', 'media_hash')) {
                $t->string('media_hash', 64)->nullable()->after('is_published');
                $t->string('media_status', 16)->nullable()->after('media_hash');   // ready | failed
                $t->text('media_error')->nullable()->after('media_status');
                $t->unsignedInteger('audio_sec')->nullable()->after('media_error');
                $t->unsignedSmallInteger('slides')->nullable()->after('audio_sec');
                $t->timestamp('media_at')->nullable()->after('slides');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('lms_materials')) {
            return;
        }
        Schema::table('lms_materials', function (Blueprint $t) {
            foreach (['also_keys', 'media_hash', 'media_status', 'media_error', 'audio_sec', 'slides', 'media_at'] as $c) {
                if (Schema::hasColumn('lms_materials', $c)) {
                    $t->dropColumn($c);
                }
            }
        });
    }
};
