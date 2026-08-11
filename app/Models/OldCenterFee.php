<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OldCenterFee extends Model
{
    use HasFactory;

    protected $table = 'old_center_fees';

    protected $fillable = [
        'department',
        'course',
        'old_fee1',
        'old_fee2',
        'old_fee3',
        'consultant_fee',
    ];

    protected function casts(): array
    {
        return [
            'old_fee1'       => 'decimal:2',
            'old_fee2'       => 'decimal:2',
            'old_fee3'       => 'decimal:2',
            'consultant_fee' => 'decimal:2',
        ];
    }

    /**
     * Fee tier columns available for allotment on the institute (old student flow).
     */
    public const FEE_TYPES = ['old_fee1', 'old_fee2', 'old_fee3', 'consultant_fee'];

    private static function feeTypeLabel(string $feeType): string
    {
        return match ($feeType) {
            'old_fee1'       => 'Old Fee 1',
            'old_fee2'       => 'Old Fee 2',
            'old_fee3'       => 'Old Fee 3',
            'consultant_fee' => 'Consultant Fee',
            default          => 'Old Center Fee',
        };
    }

    /**
     * Resolve the fee for an OLD-student admission based on the institute's
     * allotted old fee tier (old_center_fee_type) — NOT session based.
     *
     * Example: institute A is allotted "old fee 2" → every course cuts money
     * from old_center_fees.old_fee2 for that course.
     * Falls back to the course's clg_skill_development old fee when the fee row
     * or the allotted tier is missing.
     */
    public static function resolveForAdmission(AddInstitute $institute, string $courseName): float
    {
        $feeRow = self::where('course', $courseName)->first();
        $feeType = $institute->old_center_fee_type;

        if ($feeRow && $feeType && in_array($feeType, self::FEE_TYPES, true)) {
            return (float) $feeRow->{$feeType};
        }

        // Fallback: course-level old fee from the old academic module.
        $course = ClgSkillDevelopment::where('course', $courseName)->where('deleted', 0)->first();
        return (float) ($course->center_old_student_fees ?? $course->student_fees ?? 0);
    }

    /**
     * Structured fee info for the old-student admission form fee preview.
     */
    public static function resolveInfo(AddInstitute $institute, string $courseName): array
    {
        $fee = self::resolveForAdmission($institute, $courseName);
        $feeType = $institute->old_center_fee_type;

        return [
            'fee'            => $fee,
            'fee_label'      => $feeType ? self::feeTypeLabel($feeType) . ' (Allotted)' : 'Old Fee (Course Default)',
            'has_center_fee' => true,
        ];
    }
}
