<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Live invigilation. Signals and photos are evidence for a person to review;
 * nothing here passes or fails a student automatically.
 *  - exam_attempts: live camera state, last face count, and the human review.
 *  - exam_proctor_snapshots: only the start photo and photos taken with a
 *    signal (no face, more than one face, after leaving the tab). Files live on
 *    the private disk and are deleted 30 days after results are released.
 *  - exam_proctor_notes: invigilator notes, and warnings shown to the student.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_attempts', function (Blueprint $t) {
            $t->string('cam_state', 10)->nullable()->after('overlap_pct');      // on | off | denied | none
            $t->unsignedTinyInteger('last_faces')->nullable()->after('cam_state');
            $t->string('review_status', 12)->nullable()->after('final_score');  // cleared | concern
            $t->text('review_note')->nullable()->after('review_status');
            $t->string('reviewed_by_type', 10)->nullable()->after('review_note');
            $t->unsignedBigInteger('reviewed_by')->nullable()->after('reviewed_by_type');
            $t->dateTime('reviewed_at')->nullable()->after('reviewed_by');
        });

        Schema::create('exam_proctor_snapshots', function (Blueprint $t) {
            $t->id();
            $t->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
            $t->string('reason', 20);                  // start | no_face | multi_face | after_tab | camera_back
            $t->unsignedTinyInteger('faces')->nullable();
            $t->string('path');
            $t->unsignedInteger('bytes')->default(0);
            $t->dateTime('created_at');
            $t->index(['attempt_id', 'id']);
        });

        Schema::create('exam_proctor_notes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
            $t->string('kind', 10);                    // note | warning
            $t->string('body', 500);
            $t->string('author_type', 10);
            $t->unsignedBigInteger('author_id')->nullable();
            $t->dateTime('created_at');
            $t->dateTime('seen_at')->nullable();       // warnings: when the student's screen showed it
            $t->index(['attempt_id', 'kind', 'seen_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_proctor_notes');
        Schema::dropIfExists('exam_proctor_snapshots');
        Schema::table('exam_attempts', function (Blueprint $t) {
            $t->dropColumn(['cam_state', 'last_faces', 'review_status', 'review_note', 'reviewed_by_type', 'reviewed_by', 'reviewed_at']);
        });
    }
};
