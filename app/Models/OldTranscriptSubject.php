<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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

    /**
     * The marksheet carried a theory paper. A subject whose theory columns are
     * both empty (practical-only, e.g. hospital training) has no theory hours
     * to enter and prints "-" in that column.
     */
    public function hasTheory(): bool
    {
        return $this->theory_max_marks !== null || $this->theory_marks !== null;
    }

    /** The marksheet carried a practical paper. */
    public function hasPractical(): bool
    {
        return $this->practical_max_marks !== null || $this->practical_marks !== null;
    }

    /** Hours still missing for a part this subject actually has. */
    public function hoursMissing(): bool
    {
        return ($this->hasTheory() && $this->theory_hours === null)
            || ($this->hasPractical() && $this->practical_hours === null);
    }

    /** Query form of hoursMissing(), used by the list counters. */
    public function scopeHoursMissing(Builder $query): void
    {
        $query->where(function ($q) {
            $q->where(function ($theory) {
                $theory->where(fn ($m) => $m->whereNotNull('theory_max_marks')->orWhereNotNull('theory_marks'))
                    ->whereNull('theory_hours');
            })->orWhere(function ($practical) {
                $practical->where(fn ($m) => $m->whereNotNull('practical_max_marks')->orWhereNotNull('practical_marks'))
                    ->whereNull('practical_hours');
            });
        });
    }
}
