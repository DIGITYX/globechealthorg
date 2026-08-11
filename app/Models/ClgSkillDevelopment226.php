<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgSkillDevelopment226 extends Model
{
    protected $table = "clg_skill_development_22_26";

    protected $fillable = [
        'short_name', 'department', 'course', 'duration', 'eligibility',
        'deleted', 'student_fees', 'center_new_student_fees',
        'center_old_student_fees', 'consultant_fees',
    ];

    public $timestamps = false;

    /**
     * A course has many subjects (via clg_subject_22_26.course which stores the skill_development id).
     */
    public function subjects()
    {
        return $this->hasMany(ClgSubject226::class, 'course', 'id');
    }

    /**
     * A course belongs to a department through subjects.
     */
    public function department()
    {
        return $this->hasOneThrough(
            ClgDepartment226::class,
            ClgSubject226::class,
            'course',          // Foreign key on clg_subject_22_26
            'department',      // Local key on clg_department_22_26 (column name)
            'id',              // Local key on clg_skill_development_22_26
            'department'       // Foreign key on clg_subject_22_26 (department name)
        );
    }

    /**
     * Determine whether a session (from the 22-26 academics module, session_22_26 table)
     * should be treated as the current session for fee purposes.
     *
     * The "set current" flag is OPTIONAL in the 22-26 module — only the explicit
     * is_current flag counts. When no session is marked current, every session is
     * treated as old (no date-based fallback).
     */
    private static function isCurrent226Session(?string $sessionName): bool
    {
        if (!$sessionName) {
            return false;
        }

        return ClgSession226::where('session_name', $sessionName)
            ->where('is_current', true)
            ->exists();
    }

    /**
     * Resolve the applicable fee for a 22-26 student admission based on session.
     */
    public static function resolve226FeeForAdmission(string $courseName, ?string $sessionName = null): float
    {
        $course = self::where('course', $courseName)->where('deleted', 0)->first();
        if (!$course) {
            return 0.0;
        }

        if (self::isCurrent226Session($sessionName)) {
            return (float) ($course->center_new_student_fees ?? $course->student_fees ?? 0);
        }

        return (float) ($course->center_old_student_fees ?? $course->student_fees ?? 0);
    }

    /**
     * Return structured fee info for a 22-26 student course + session.
     */
    public static function resolve226FeeInfo(string $courseName, ?string $sessionName = null): array
    {
        $course = self::where('course', $courseName)->where('deleted', 0)->first();

        if (!$course) {
            return [
                'fee'                => 0.0,
                'fee_label'          => 'No Fee Configured',
                'is_current_session' => null,
                'has_center_fee'     => false,
            ];
        }

        $isCurrent = self::isCurrent226Session($sessionName);

        if ($isCurrent) {
            return [
                'fee'                => (float) ($course->center_new_student_fees ?? $course->student_fees ?? 0),
                'fee_label'          => 'New Center Fee (Current Session)',
                'is_current_session' => true,
                'has_center_fee'     => true,
            ];
        }

        return [
            'fee'                => (float) ($course->center_old_student_fees ?? $course->student_fees ?? 0),
            'fee_label'          => 'Old Fee (Session Concluded)',
            'is_current_session' => false,
            'has_center_fee'     => true,
        ];
    }
}
