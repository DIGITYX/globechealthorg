<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgSubject extends Model
{
    protected $table = "clg_subject";

    protected $fillable = [
        'subject', 'subject_code', 'topic', 'courseName', 'department',
        'duration', 'term', 'theory_maximum_marks', 'practical_maximum_marks',
        'course', 'years', 'theory_maximum_hours', 'practical_maximum_hours',
        'status', 'deleted',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'created_at';

    private static array $durationMatchCache = [];

    /**
     * Subjects of a 22-26 course for one student. Some course names exist in
     * two durations (e.g. "Diploma in Optometry" 1 Year and 2 Years). When the
     * student's duration is known and the syllabus has rows for that duration,
     * only those rows are used; otherwise every row for the name is used
     * (the previous behaviour), so existing students are unaffected.
     */
    public function scopeForCourse($query, $courseName, $duration = null)
    {
        $query->where('courseName', $courseName);
        if (static::matchedDuration($courseName, $duration)) {
            $query->where('duration', $duration);
        }
        return $query;
    }

    /** The student's duration if the syllabus has rows for it, else null. */
    public static function matchedDuration($courseName, $duration): ?string
    {
        if (!$courseName || !$duration) {
            return null;
        }
        $key = $courseName . '|' . $duration;
        if (!array_key_exists($key, self::$durationMatchCache)) {
            self::$durationMatchCache[$key] = static::where('deleted', 0)
                ->where('courseName', $courseName)
                ->where('duration', $duration)
                ->exists();
        }
        return self::$durationMatchCache[$key] ? $duration : null;
    }

    /** old_duration of a 22-26 student by enrollment number (institute or admin entry). */
    public static function studentDuration226($enrollmentNo): ?string
    {
        if (!$enrollmentNo) {
            return null;
        }
        return OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)->value('old_duration')
            ?: OldStudentfromNew226::where('enrollment_no', $enrollmentNo)->value('old_duration')
            ?: null;
    }
}
