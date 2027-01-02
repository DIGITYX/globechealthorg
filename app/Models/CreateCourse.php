<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateCourse extends Model
{
    use HasFactory;
    public $table = 'create_courses';
    protected $fillable = [
        'department', 'choose_course', 'academic_course_name', 'academic_course_short_name',
        'choose_eligibility', 'choose_duration', 'course_hours', 'course_level', 'choose_sem_or_year', 'choose_sem_or_year_count',
        'academic_admission_fees', 'academic_registration_fees', 'academic_semoryearly_fees',
        'academic_total_fees',
        'programme_overview', 'programme_objectives', 'learning_outcomes',
        'career_opportunities', 'employment_sectors',
    ];

    /**
     * How a course's length is filtered.
     *
     * Duration only. This used to be COALESCE(NULLIF(course_level, ''),
     * choose_duration), which listed a course by its NSQF level whenever it
     * had one. That was self-consistent but it broke the filter: 28 of the
     * 192 courses carry a level, so they vanished from their own duration
     * bucket. Picking "6 Months" returned 26 of the 45 courses that really
     * are six months long, "1 Year" 83 of 88, "3 Months" 37 of 41, and the
     * dropdown offered "Level 4.5" (27) and "Level 5" (1) as if those were
     * lengths of time. The level is still shown - see durationLabel() - it
     * is just no longer what a course is filed under.
     */
    public const DURATION_FACET = "choose_duration";

    /**
     * How a course's length is shown: the duration, and the NSQF level after
     * it when the course has one ("6 Months - Level 4.5", with a middle dot).
     * Both facts, so nothing is lost by filing courses under the duration
     * alone. Every public page that prints this reads it from here, so the
     * catalogue, the department tables and the two detail pages cannot
     * drift apart.
     */
    public function getDurationLabelAttribute(): string
    {
        $parts = array_filter([
            trim((string) $this->choose_duration),
            trim((string) $this->course_level),
        ], fn ($p) => $p !== '');

        return implode(" \u{B7} ", $parts);
    }

    /** 1 Month -> 3 Months -> 6 Months -> 1 Year -> 2 Years, then anything else. */
    private const DURATION_ORDER = "CASE "
        . "WHEN choose_duration LIKE '%year%' AND choose_duration LIKE '%month%' "
        . "  THEN CAST(choose_duration AS UNSIGNED) * 12 + CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(choose_duration, ' ', -2), ' ', 1) AS UNSIGNED) "
        . "WHEN choose_duration LIKE '%year%' "
        . "  THEN CAST(choose_duration AS UNSIGNED) * 12 "
        . "WHEN choose_duration LIKE '%month%' "
        . "  THEN CAST(choose_duration AS UNSIGNED) "
        . "ELSE 999999 END ASC";

    /** Shortest course first, then by name. */
    public function scopeOrderByDuration($query)
    {
        return $query->orderByRaw(self::DURATION_ORDER)->orderBy('academic_course_name');
    }

    /** Only the duration values that courses actually have, in reading order. */
    public function scopeOnlyFacet($query, string $value)
    {
        return $query->whereRaw(self::DURATION_FACET . ' = ?', [$value]);
    }

    /**
     * The duration values offered, optionally within one department, shortest
     * first. Built from the courses themselves, so a dropdown can never offer
     * a choice that returns nothing - and now, never hide one that should.
     *
     * @return \Illuminate\Support\Collection<int, string>
     */
    public static function durationFacets(?string $department = null)
    {
        return static::query()
            ->when($department !== null, fn ($q) => $q->where('department', $department))
            ->selectRaw(self::DURATION_FACET . ' as choose_duration')
            ->distinct()
            ->orderByRaw(self::DURATION_ORDER)
            ->pluck('choose_duration')
            ->filter(fn ($d) => trim((string) $d) !== '')
            ->values();
    }

    public function departmentInfo()
    {
        return $this->belongsTo(CreateDepartment::class, 'department', 'academic_department_name');
    }

    public function syllabuses()
    {
        return $this->hasMany(Syllabus::class, 'course', 'academic_course_name');
    }

    public function students()
    {
        return $this->hasMany(StudentPersonalDetails::class, 'applicant_course', 'academic_course_name');
    }

    public function instituteStudents()
    {
        return $this->hasMany(InstituteStudentPersonalDetails::class, 'applicant_course', 'academic_course_name');
    }

    public function oldStudents()
    {
        return $this->hasMany(OldStudentfromNew::class, 'old_course', 'academic_course_name');
    }

    public function oldInstituteStudents()
    {
        return $this->hasMany(OldStudentfromInstituteNew::class, 'old_course', 'academic_course_name');
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class, 'course', 'academic_course_name');
    }
}
