<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Full self-study material, written once per subject (one row per unit) and
 * copied into every course module of that subject as a lesson
 * (lms_lessons.material_id). Editing the material updates every course.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('lms_materials')) {
            Schema::create('lms_materials', function (Blueprint $t) {
                $t->id();
                $t->string('subject_title');
                $t->string('subject_key', 191)->index();
                $t->unsignedSmallInteger('position');
                $t->string('title');
                $t->longText('body');
                $t->unsignedInteger('words')->default(0);
                $t->boolean('is_published')->default(true);
                $t->timestamps();
                $t->unique(['subject_key', 'position']);
            });
        }
        if (!Schema::hasColumn('lms_lessons', 'material_id')) {
            Schema::table('lms_lessons', function (Blueprint $t) {
                $t->unsignedBigInteger('material_id')->nullable()->index()->after('lms_module_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('lms_lessons', 'material_id')) {
            Schema::table('lms_lessons', function (Blueprint $t) {
                $t->dropIndex(['material_id']);
                $t->dropColumn('material_id');
            });
        }
        Schema::dropIfExists('lms_materials');
    }
};
