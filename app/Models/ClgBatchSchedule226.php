<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgBatchSchedule226 extends Model
{
    protected $table = "batch_schedule_22_26";

    protected $fillable = [
        'department', 'course', 'session', 'batch_month', 'status',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    public function departmentInfo()
    {
        return $this->belongsTo(ClgDepartment226::class, 'department', 'department');
    }

    public function courseInfo()
    {
        return $this->belongsTo(ClgSkillDevelopment226::class, 'course', 'id');
    }

    /**
     * Active batch months for a department + course + session.
     *
     * The batch_schedule_22_26.course column stores either the course name or the
     * skill-development id, so both are matched. When nothing matches the exact
     * department, falls back to any active months for the session + course.
     */
    public static function activeMonthsFor(?string $department, string $course, string $session): array
    {
        $courseRow = ClgSkillDevelopment226::where('course', $course)->where('deleted', 0)->first();
        $courseId = $courseRow ? $courseRow->id : null;

        $courseMatch = function ($q) use ($course, $courseId) {
            $q->where('course', $course);
            if ($courseId) {
                $q->orWhere('course', (string) $courseId);
            }
        };

        $base = self::where('session', $session)
            ->where('status', 'active')
            ->where($courseMatch);

        $months = (clone $base)
            ->where('department', $department)
            ->distinct()
            ->pluck('batch_month')
            ->values();

        if ($months->isEmpty()) {
            $months = $base->distinct()
                ->pluck('batch_month')
                ->values();
        }

        // Calendar order (January → December), not alphabetical.
        return \App\Support\MonthHelper::calendarSort($months->all());
    }
}
