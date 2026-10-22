<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Public membership forms:
     *  - membership   : the Become a Member application
     *  - engagement   : the Member Engagement interest form
     *
     * The forms carry very different field sets, so every submitted field is
     * kept in the payload JSON and uploaded documents in files JSON. Only the
     * fields the admin list/filters need are lifted into real columns.
     */
    public function up(): void
    {
        if (Schema::hasTable('membership_submissions')) {
            return;
        }

        Schema::create('membership_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('membership')->index();
            $table->string('reference', 40)->unique();
            $table->string('membership_no', 40)->nullable()->unique();
            $table->string('name', 200)->nullable();
            $table->string('email', 200)->nullable();
            $table->string('mobile', 40)->nullable();
            $table->string('category', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->boolean('is_read')->default(false);
            $table->text('admin_note')->nullable();
            $table->text('review_note')->nullable();
            $table->longText('payload')->nullable();
            $table->longText('files')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_submissions');
    }
};
