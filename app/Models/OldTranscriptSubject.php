<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OldTranscriptSubject extends Model
{
    protected $table = 'old_transcript_subjects';

    protected $fillable = [
        'old_transcript_id',
        'syllabus_year',
        'subject_code',
        'subject_name',
        'theory_max_marks',
        'practical_max_marks',
        'theory_marks',
        'practical_marks',
        'grade',
        'theory_hours',
        'practical_hours',
        'course_theory_hours',
        'course_practical_hours',
    ];

    public function transcript()
    {
        return $this->belongsTo(OldTranscript::class, 'old_transcript_id');
    }
}
