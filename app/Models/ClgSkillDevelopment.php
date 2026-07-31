<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class ClgSkillDevelopment extends Model
{
    protected $table = "clg_skill_development";

    protected $fillable = [
        'short_name', 'department', 'course', 'duration', 'eligibility', 'certification_body',
        'deleted', 'student_fees', 'center_new_student_fees',
        'center_old_student_fees', 'consultant_fees',
    ];

    public $timestamps = false;

    /**
     * A course has many subjects (via clg_subject_old.course which stores the skill_development id).
     */
    public function subjects()
    {
        return $this->hasMany(ClgSubjectOld::class, 'course', 'id');
    }

    /**
     * A course belongs to a department through subjects.
     */
    public function department()
    {
        return $this->hasOneThrough(
            ClgDepartmentOld::class,
            ClgSubjectOld::class,
            'course',          // Foreign key on clg_subject_old
            'department',      // Local key on clg_department_old (column name)
            'id',              // Local key on clg_skill_development
            'department'       // Foreign key on clg_subject_old (department name)
        );
    }

    /**
     * Determine whether a session (from the OLD academics module, session_old table)
     * should be treated as the current session for fee purposes.
     *
     * Priority:
     * 1. If the session is explicitly marked `is_current` → current.
     * 2. If the session's end_date is today or in the future → current
     *    (handles ongoing/future sessions where the flag isn't toggled).
     * 3. Only sessions whose end_date is fully in the past get the old fee.
     */
    private static function isCurrentOldSession(?string $sessionName): bool
    {
        if (!$sessionName) {
            return false;
        }

        $session = ClgSessionOld::where('session_name', $sessionName)->first();
        if (!$session) {
            return false;
        }

        // Explicit admin flag always counts
        if ($session->is_current) {
            return true;
        }

        // If session hasn't ended yet (ongoing or future), it's current for fee purposes
        if ($session->end_date) {
            return now()->startOfDay()->lessThanOrEqualTo(
                Carbon::parse($session->end_date)->endOfDay()
            );
        }

        return false;
    }

    /**
     * Resolve the applicable fee for an OLD student admission based on session.
     *
     * Current session  → center_new_student_fees (new center fee)
     * Concluded session → center_old_student_fees (old fee)
     * Falls back to student_fees when the fee columns are empty.
     */
    public static function resolveOldFeeForAdmission(string $courseName, ?string $sessionName = null): float
    {
        $course = self::where('course', $courseName)->where('deleted', 0)->first();
        if (!$course) {
            return 0.0;
        }

        if (self::isCurrentOldSession($sessionName)) {
            return (float) ($course->center_new_student_fees ?? $course->student_fees ?? 0);
        }

        return (float) ($course->center_old_student_fees ?? $course->student_fees ?? 0);
    }

    /**
     * Return structured fee info for an OLD student course + session.
     * Used by the ResolveOldFee API for the live fee preview in the old admission form.
     */
    public static function resolveOldFeeInfo(string $courseName, ?string $sessionName = null): array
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

        $isCurrent = self::isCurrentOldSession($sessionName);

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
