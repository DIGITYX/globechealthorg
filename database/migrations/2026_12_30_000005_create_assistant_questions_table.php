<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Every question put to the site assistant, and whether it could be answered.
 *
 * The unanswered ones are the point: they tell the office what people come to
 * the site looking for and do not find. Nothing personal is kept — no name, no
 * email, no student record — only the question itself and a coarse source.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('assistant_questions')) {
            return;
        }

        Schema::create('assistant_questions', function (Blueprint $table) {
            $table->id();
            $table->string('question', 500);
            $table->string('topic')->nullable();
            $table->string('course')->nullable();
            $table->boolean('answered')->default(false);
            $table->string('audience')->default('visitor'); // visitor | student | centre
            $table->string('ip', 45)->nullable();
            $table->timestamps();

            $table->index(['answered', 'created_at']);
            $table->index('topic');
        });
    }

    /**
     * Deliberately empty: the owner's rule is that nothing is ever dropped.
     * Rolling this migration back must not take the office's record of what
     * people asked with it.
     */
    public function down(): void
    {
    }
};
