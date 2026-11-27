<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Online Class emails use the same outbox as the exam emails. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_mail_outbox', function (Blueprint $t) {
            $t->unsignedBigInteger('class_id')->nullable()->after('exam_id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('exam_mail_outbox', function (Blueprint $t) {
            $t->dropIndex(['class_id']);
            $t->dropColumn('class_id');
        });
    }
};
