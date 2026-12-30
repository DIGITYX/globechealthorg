<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Reviews written by the council's own students and study centres.
 *
 * The Testimonials section on the landing page could only be filled by hand in
 * the admin panel, so it stayed empty. A review now comes from a signed-in
 * student (so the name, enrollment number and course are the real ones on
 * record) or from a signed-in centre, waits as "pending", and only reaches the
 * website when the office approves it — at which point it is copied into
 * testimonial_contents, which is what the landing page reads.
 *
 * Nothing is deleted: a rejected review keeps its row and its reason.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('student_reviews')) {
            return;
        }
        Schema::create('student_reviews', function (Blueprint $t) {
            $t->id();
            $t->string('source', 10)->default('student');        // student / centre
            $t->string('enrollment_no', 60)->nullable();         // student reviews
            $t->string('student_type', 20)->nullable();          // which student table it came from
            $t->unsignedBigInteger('institute_id')->nullable();  // centre reviews
            $t->string('name', 150);
            $t->string('designation', 200)->nullable();          // course / centre name, as it prints
            $t->string('course', 200)->nullable();
            $t->unsignedTinyInteger('rating')->default(5);       // 1-5
            $t->text('review');
            $t->boolean('consent')->default(false);              // may we show the name on the website
            $t->string('status', 12)->default('pending');        // pending / approved / rejected
            $t->string('reject_reason', 255)->nullable();
            $t->timestamp('reviewed_at')->nullable();
            $t->unsignedBigInteger('reviewed_by')->nullable();
            $t->unsignedBigInteger('testimonial_id')->nullable();
            $t->string('ip', 45)->nullable();
            $t->timestamps();
            $t->index(['status', 'source']);
            $t->index(['enrollment_no']);
            $t->index(['institute_id']);
        });
    }

    public function down(): void
    {
        // Deliberately empty: reviews people wrote are never dropped.
    }
};
