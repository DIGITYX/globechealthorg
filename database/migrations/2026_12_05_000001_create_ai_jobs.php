<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Local AI (Ollama on our own server): each request is a job the page polls. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_jobs', function (Blueprint $t) {
            $t->id();
            $t->string('kind', 20);
            $t->text('input');
            $t->mediumText('output')->nullable();
            $t->string('status', 10)->default('queued');   // queued | running | done | failed
            $t->string('error', 255)->nullable();
            $t->string('by_type', 10);
            $t->unsignedBigInteger('by_id')->nullable();
            $t->unsignedInteger('tokens')->nullable();
            $t->decimal('seconds', 7, 1)->nullable();
            $t->dateTime('created_at');
            $t->dateTime('finished_at')->nullable();
            $t->index(['by_type', 'by_id', 'created_at']);
            $t->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_jobs');
    }
};
