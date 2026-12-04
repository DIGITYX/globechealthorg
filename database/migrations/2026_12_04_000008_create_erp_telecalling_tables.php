<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Telecalling on top of the CRM: structured call log, call scripts, per-lead call counters. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('erp_lead_calls', function (Blueprint $t) {
            $t->id();
            $t->foreignId('erp_lead_id')->constrained('erp_leads')->cascadeOnDelete();
            $t->string('by_type', 10);
            $t->unsignedBigInteger('by_id')->nullable();
            $t->string('outcome', 20);
            $t->boolean('connected')->default(false);
            $t->unsignedSmallInteger('minutes')->nullable();
            $t->string('note', 1000)->nullable();
            $t->dateTime('created_at');
            $t->index(['by_type', 'by_id', 'created_at']);
            $t->index(['created_at']);
        });

        Schema::create('erp_call_scripts', function (Blueprint $t) {
            $t->id();
            $t->string('title', 120);
            $t->string('course')->nullable();        // empty = for every enquiry
            $t->text('body');
            $t->boolean('active')->default(true);
            $t->unsignedSmallInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::table('erp_leads', function (Blueprint $t) {
            $t->unsignedSmallInteger('call_count')->default(0)->after('next_followup_at');
            $t->unsignedTinyInteger('no_answer_streak')->default(0)->after('call_count');
            $t->dateTime('last_called_at')->nullable()->after('no_answer_streak');
            $t->string('last_outcome', 20)->nullable()->after('last_called_at');
        });
    }

    public function down(): void
    {
        Schema::table('erp_leads', fn (Blueprint $t) => $t->dropColumn(['call_count', 'no_answer_streak', 'last_called_at', 'last_outcome']));
        Schema::dropIfExists('erp_call_scripts');
        Schema::dropIfExists('erp_lead_calls');
    }
};
