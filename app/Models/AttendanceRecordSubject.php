<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One subject row inside an attendance record.
 *
 * `course_*_hours` are the syllabus totals frozen at approval and act as the
 * ceiling for the institute's `*_hours`; the percentages are derived from
 * those two pairs and recalculated whenever the hours change, so they can
 * never drift from the numbers they describe.
 */
class AttendanceRecordSubject extends Model
{
    protected $table = 'attendance_record_subjects';

    protected $fillable = [
        'attendance_record_id',
        'syllabus_year',
        'subject_code',
        'subject_name',
        'has_theory',
        'has_practical',
        'course_theory_hours',
        'course_practical_hours',
        'theory_hours',
        'practical_hours',
        'theory_percentage',
        'practical_percentage',
    ];

    protected function casts(): array
    {
        return [
            'course_theory_hours' => 'decimal:2',
            'course_practical_hours' => 'decimal:2',
            'theory_hours' => 'decimal:2',
            'practical_hours' => 'decimal:2',
            'theory_percentage' => 'decimal:2',
            'practical_percentage' => 'decimal:2',
            'has_theory' => 'boolean',
            'has_practical' => 'boolean',
        ];
    }

    public function record()
    {
        return $this->belongsTo(AttendanceRecord::class, 'attendance_record_id');
    }

    /**
     * Whether the subject's marksheet had a theory paper. NULL (rows frozen
     * before the flag existed) counts as present — the previous behaviour.
     */
    public function hasTheory(): bool
    {
        return $this->has_theory === null ? true : (bool) $this->has_theory;
    }

    /** Whether the subject's marksheet had a practical paper. */
    public function hasPractical(): bool
    {
        return $this->has_practical === null ? true : (bool) $this->has_practical;
    }

    /** Hours still missing for a part this subject actually has. */
    public function hoursMissing(): bool
    {
        return ($this->hasTheory() && $this->theory_hours === null)
            || ($this->hasPractical() && $this->practical_hours === null);
    }

    /** Percentage of the syllabus theory hours that were conducted. */
    public function theoryPercentage(): ?float
    {
        return self::percentage($this->theory_hours, $this->course_theory_hours);
    }

    /** Percentage of the syllabus practical hours that were conducted. */
    public function practicalPercentage(): ?float
    {
        return self::percentage($this->practical_hours, $this->course_practical_hours);
    }

    /**
     * Recompute and store this row's percentages from its current hours.
     * A syllabus total of 0 yields NULL (nothing to measure against) rather
     * than a divide-by-zero or a misleading 0%.
     */
    public function recalculatePercentages(): void
    {
        $this->theory_percentage = $this->theoryPercentage();
        $this->practical_percentage = $this->practicalPercentage();
    }

    /** Shared percentage rule: entered ÷ total × 100, rounded to 2dp. */
    public static function percentage($entered, $total): ?float
    {
        // NULL until the institute has entered the hours, and NULL when the
        // syllabus total is 0 (nothing to measure against) — never a fake 0%.
        if ($entered === null || $total === null) {
            return null;
        }

        $total = (float) $total;
        if ($total <= 0.0) {
            return null;
        }

        return round(((float) $entered / $total) * 100, 2);
    }
}
