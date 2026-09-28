<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OldCenterFee226 extends Model
{
    use HasFactory;

    protected $table = 'old_center_fees_22_26';

    protected $fillable = [
        'department',
        'course',
        'duration',
        'old_fee1',
        'old_fee2',
        'old_fee3',
        'new_fee',
        'consultant_fee',
    ];

    protected function casts(): array
    {
        return [
            'old_fee1'       => 'decimal:2',
            'old_fee2'       => 'decimal:2',
            'old_fee3'       => 'decimal:2',
            'new_fee'        => 'decimal:2',
            'consultant_fee' => 'decimal:2',
        ];
    }

    /**
     * Fee tier columns available for allotment on the institute (22-26 student flow).
     * Includes the new_fee tier used when a session is marked "current".
     */
    public const FEE_TYPES = ['old_fee1', 'old_fee2', 'old_fee3', 'new_fee', 'consultant_fee'];

    private static function feeTypeLabel(string $feeType): string
    {
        return match ($feeType) {
            'old_fee1'       => 'Old Fee 1',
            'old_fee2'       => 'Old Fee 2',
            'old_fee3'       => 'Old Fee 3',
            'new_fee'        => 'New Fee',
            'consultant_fee' => 'Consultant Fee',
            default          => '22-26 Center Fee',
        };
    }

    /**
     * Whether the given 22-26 session is the one marked as "current".
     *
     * The "set current" flag is OPTIONAL in the 22-26 academics module:
     *  - No session marked current  → false for every session → OLD fee applies to all courses.
     *  - A session marked current   → true only for that exact session → NEW fee,
     *    every other session keeps the OLD fee.
     * No date-based fallback — the flag alone decides (per the 22-26 requirement).
     */
    public static function isCurrent226Session(?string $sessionName): bool
    {
        if (!$sessionName) {
            return false;
        }

        return ClgSession226::where('session_name', $sessionName)
            ->where('is_current', true)
            ->exists();
    }

    /**
     * Fetch the fee row for a course, matching by (course, duration) when the
     * duration is known — several courses share the same name across durations
     * (e.g. "Diploma in Optometry" as 1 Year and 2 Years). Falls back to a
     * name-only match for legacy rows/students without a stored duration.
     */
    public static function feeRowFor(string $courseName, ?string $duration = null): ?self
    {
        $query = self::where('course', $courseName);

        if ($duration !== null && trim((string) $duration) !== '') {
            $row = (clone $query)->where('duration', $duration)->first();
            if ($row) {
                return $row;
            }
        }

        // Fallback: name-only (picks the single row, or the first for legacy data)
        return $query->first();
    }

    /**
     * Resolve the fee for a 22-26 student admission based on the session + the
     * institute's allotted 22-26 fee tier (fee_226_type → old_center_fees_22_26).
     *
     *  - Selected session IS marked "current" → NEW fee (old_center_fees_22_26.new_fee)
     *  - Old session selected, or no current session set → OLD fee = the institute's
     *    allotted tier (old_fee1 / old_fee2 / old_fee3 / consultant_fee)
     *
     * Falls back to the course-level 22-26 fees when the fee row or the allotted
     * tier is missing.
     */
    public static function resolveForAdmission(AddInstitute $institute, string $courseName, ?string $sessionName = null, ?string $duration = null): float
    {
        $feeRow = self::feeRowFor($courseName, $duration);
        $isCurrent = self::isCurrent226Session($sessionName);
        $feeType = $institute->fee_226_type;

        // Current session selected → NEW fee (only when explicitly marked current
        // AND a new fee is actually configured; otherwise fall through to the tier)
        if ($isCurrent && $feeRow && $feeRow->new_fee !== null) {
            return (float) $feeRow->new_fee;
        }

        // Old session / no current session → institute's allotted 22-26 tier
        if ($feeRow && $feeType && in_array($feeType, self::FEE_TYPES, true)) {
            return (float) $feeRow->{$feeType};
        }

        // Fallback: course-level fees from the 22-26 academic module.
        $course = ClgSkillDevelopment226::where('course', $courseName)->where('deleted', 0)->first();
        if ($isCurrent) {
            return (float) ($course->center_new_student_fees ?? $course->student_fees ?? 0);
        }
        return (float) ($course->center_old_student_fees ?? $course->student_fees ?? 0);
    }

    /**
     * Structured fee info for the 22-26 admission form fee preview.
     */
    public static function resolveInfo(AddInstitute $institute, string $courseName, ?string $sessionName = null, ?string $duration = null): array
    {
        $feeRow = self::feeRowFor($courseName, $duration);
        $isCurrent = self::isCurrent226Session($sessionName);
        $feeType = $institute->fee_226_type;

        // Current session selected → NEW fee
        if ($isCurrent && $feeRow && $feeRow->new_fee !== null) {
            return [
                'fee'                => (float) $feeRow->new_fee,
                'fee_label'          => 'New Fee (Current Session)',
                'is_current_session' => true,
                'has_center_fee'     => true,
            ];
        }

        // Old session / no current session → allotted 22-26 tier
        if ($feeRow && $feeType && in_array($feeType, self::FEE_TYPES, true)) {
            return [
                'fee'                => (float) $feeRow->{$feeType},
                'fee_label'          => self::feeTypeLabel($feeType) . ' (Allotted)',
                'is_current_session' => false,
                'has_center_fee'     => true,
            ];
        }

        // Fallback: course-level fees from the 22-26 academic module.
        $course = ClgSkillDevelopment226::where('course', $courseName)->where('deleted', 0)->first();
        $fee = $isCurrent
            ? (float) ($course->center_new_student_fees ?? $course->student_fees ?? 0)
            : (float) ($course->center_old_student_fees ?? $course->student_fees ?? 0);

        return [
            'fee'                => $fee,
            'fee_label'          => $isCurrent ? 'New Fee (Current Session)' : 'Old Fee (Course Default)',
            'is_current_session' => $isCurrent,
            'has_center_fee'     => false,
        ];
    }
}
