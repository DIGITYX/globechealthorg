<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Regional-language copies of the study material, made offline on our own
 * server (`php artisan lms:translate`). One row per unit per language.
 *
 * source_hash = hash of the English text the copy was made from, engine = the
 * translator that made it, so a changed unit or a better engine is re-done
 * automatically. is_published stays false until a person who reads the
 * language has checked the unit: a machine translation of medical notes is
 * never shown to a student unchecked.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('lms_material_translations')) {
            return;
        }
        Schema::create('lms_material_translations', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('material_id')->index();
            $t->string('lang', 8);
            $t->string('title')->nullable();
            $t->longText('body')->nullable();
            $t->unsignedInteger('words')->default(0);
            $t->unsignedInteger('chars')->default(0);
            $t->unsignedInteger('segments')->default(0);
            $t->string('source_hash', 64)->nullable();
            $t->string('engine', 48)->nullable();
            $t->string('status', 16)->nullable();          // ready | failed
            $t->text('error')->nullable();
            $t->unsignedSmallInteger('terms_kept')->default(0);
            $t->unsignedSmallInteger('terms_lost')->default(0);
            $t->boolean('is_published')->default(false);
            $t->string('checked_by')->nullable();
            $t->timestamp('checked_at')->nullable();
            $t->timestamp('translated_at')->nullable();
            $t->timestamps();
            $t->unique(['material_id', 'lang']);
        });
    }

    /** Nothing is ever dropped here: the translations stay even if the feature is rolled back. */
    public function down(): void
    {
    }
};
