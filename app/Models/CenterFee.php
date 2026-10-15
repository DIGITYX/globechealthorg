<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CenterFee extends Model
{
    use HasFactory;

    protected $table = 'center_fees';

    protected $fillable = [
        'department',
        'course',
        'duration',
        'center_fee1',
        'center_fee2',
        'center_fee3',
        'old_fee1',
        'old_fee2',
        'old_fee3',
        'consultant_fee',
    ];

    /** Old fee tiers available for allotment on an institute (new-student flow). */
    public const OLD_FEE_TYPES = ['old_fee1', 'old_fee2', 'old_fee3'];

    protected function casts(): array
    {
        return [
            'center_fee1'    => 'decimal:2',
            'center_fee2'    => 'decimal:2',
            'center_fee3'    => 'decimal:2',
            'old_fee1'       => 'decimal:2',
            'old_fee2'       => 'decimal:2',
            'old_fee3'       => 'decimal:2',
            'consultant_fee' => 'decimal:2',
        ];
    }

    public static function oldFeeTypeLabel(?string $feeType): string
    {
        return match ($feeType) {
            'old_fee1' => 'Old Fee 1',
            'old_fee2' => 'Old Fee 2',
            'old_fee3' => 'Old Fee 3',
            default    => 'Old Fee',
        };
    }

    /**
     * Old fee for a concluded session — taken from the institute's allotted old
     * fee tier (old_fee_type) instead of a single course-level old fee.
     * Falls back to the baseline (first) tier when no tier is allotted yet.
     */
    public static function resolveOldFee(self $feeRow, AddInstitute $institute): float
    {
        $feeType = $institute->old_fee_type;
        if ($feeType && in_array($feeType, self::OLD_FEE_TYPES, true)) {
            return (float) $feeRow->{$feeType};
        }

        return (float) $feeRow->old_fee1;
    }

    public function departmentInfo()
    {
        return $this->belongsTo(CreateDepartment::class, 'department', 'academic_department_name');
    }

    public function courseInfo()
    {
        return $this->belongsTo(CreateCourse::class, 'course', 'academic_course_name');
    }

    /**
     * Determine whether a given session should use center fee pricing.
     *
     * Priority:
     * 1. If the session is explicitly marked `is_current` by admin → current.
     * 2. If the session's end_date is today or in the future → current
     *    (handles ongoing sessions where admin forgot to toggle the flag,
     *     and future sessions that institutes are enrolling into).
     * 3. Only sessions whose end_date is fully in the past get old_fee.
     */
    private static function isCurrentSession(?string $sessionName): bool
    {
        if (!$sessionName) {
            return false;
        }

        $session = AcademicSession::where('session_name', $sessionName)->first();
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
     * Fetch the fee row for a course, matching by (course, duration) when the
     * duration is known. Falls back to a name-only match for legacy data.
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

        return $query->first();
    }

    /**
     * Resolve the applicable fee for a given institute and session.
     */
    public static function resolveForAdmission(AddInstitute $institute, string $courseName, ?string $sessionName = null, ?string $duration = null): float
    {
        $feeRow = self::feeRowFor($courseName, $duration);
        if (!$feeRow) {
            return (float) (CreateCourse::where('academic_course_name', $courseName)->value('academic_total_fees') ?? 0);
        }

        if (!self::isCurrentSession($sessionName)) {
            return self::resolveOldFee($feeRow, $institute);
        }

        $feeType = $institute->center_fee_type;
        return match ($feeType) {
            'center1' => (float) $feeRow->center_fee1,
            'center2' => (float) $feeRow->center_fee2,
            'center3' => (float) $feeRow->center_fee3,
            default   => (float) (CreateCourse::where('academic_course_name', $courseName)->value('academic_total_fees') ?? 0),
        };
    }

    /**
     * Return structured fee info for a given institute + course + session.
     * Used by the ResolveFee API for the live fee preview in the admission form.
     */
    public static function resolveInfo(AddInstitute $institute, string $courseName, ?string $sessionName = null, ?string $duration = null): array
    {
        $feeRow      = self::feeRowFor($courseName, $duration);
        $fallbackFee = (float) (CreateCourse::where('academic_course_name', $courseName)->value('academic_total_fees') ?? 0);

        if (!$feeRow) {
            return [
                'fee'                => $fallbackFee,
                'fee_label'          => 'Standard Fee',
                'is_current_session' => null,
                'center_fee_type'    => $institute->center_fee_type,
                'has_center_fee'     => false,
            ];
        }

        $isCurrent = self::isCurrentSession($sessionName);
        $feeType   = $institute->center_fee_type;

        if (!$isCurrent) {
            $oldFeeType = $institute->old_fee_type;
            return [
                'fee'                => self::resolveOldFee($feeRow, $institute),
                'fee_label'          => $oldFeeType
                    ? self::oldFeeTypeLabel($oldFeeType) . ' (Allotted)'
                    : 'Old Fee (Session Concluded)',
                'is_current_session' => false,
                'center_fee_type'    => $feeType,
                'old_fee_type'       => $oldFeeType,
                'has_center_fee'     => true,
            ];
        }

        // Build a label that indicates ongoing vs future
        $sessionRecord = AcademicSession::where('session_name', $sessionName)->first();
        $sessionLabel  = 'Current Session';
        if ($sessionRecord && $sessionRecord->start_date) {
            $sessionStart = Carbon::parse($sessionRecord->start_date)->startOfDay();
            if (now()->startOfDay()->lessThan($sessionStart)) {
                $sessionLabel = 'Upcoming Session';
            }
        }

        [$fee, $label] = match ($feeType) {
            'center1' => [(float) $feeRow->center_fee1, "Center Fee 1 ({$sessionLabel})"],
            'center2' => [(float) $feeRow->center_fee2, "Center Fee 2 ({$sessionLabel})"],
            'center3' => [(float) $feeRow->center_fee3, "Center Fee 3 ({$sessionLabel})"],
            default   => [$fallbackFee, "Standard Fee ({$sessionLabel})"],
        };

        return [
            'fee'                => $fee,
            'fee_label'          => $label,
            'is_current_session' => true,
            'center_fee_type'    => $feeType,
            'has_center_fee'     => true,
        ];
    }
}
