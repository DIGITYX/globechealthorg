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
     * How a course's length is shown and filtered.
     *
     * A course that carries an NSQF level is listed by that level ("Level
     * 4.5"); everything else by its duration ("6 Months"). One expression for
     * the department page and the all-courses catalogue, so the two can never
     * drift apart.
     */
    public const DURATION_FACET = "COALESCE(NULLIF(course_level, ''), choose_duration)";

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

    /** Only the duration/level values that courses actually have, in reading order. */
    public function scopeOnlyFacet($query, string $value)
    {
        return $query->whereRaw(self::DURATION_FACET . ' = ?', [$value]);
    }

    /**
     * The duration/level values offered, optionally within one department.
     * Durations first (shortest first), then levels (lowest first).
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
            ->sortBy(
                fn ($d) => str_starts_with((string) $d, 'Level')
                    ? '1' . sprintf('%08.2f', (float) substr((string) $d, 6))
                    : '0',
                SORT_STRING
            )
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
