<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A subject-wise attendance record request for a 22-26 or new student.
 *
 * The attendance twin of {@see OldTranscript}: same status lifecycle, same
 * "first issue only" guard, same institute ownership scoping. What it does NOT
 * carry is marks — only subject hours and the percentages derived from them.
 */
class AttendanceRecord extends Model
{
    protected $table = 'attendance_records';

    public const STATUS_REQUEST = 'request';
    public const STATUS_PENDING = 'pending';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'section',
        'institute_id',
        'institute_name',
        'enrollment_no',
        'student_name',
        'course',
        'department',
        'status',
        'mode',
        'attendance_no',
        'issue_date',
        'amount',
        'wallet_txn_id',
        'total_percentage',
        'rejection_reason',
        'requested_at',
        'request_approved_at',
        'attendance_submitted_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'amount' => 'decimal:2',
            'total_percentage' => 'decimal:2',
            'requested_at' => 'datetime',
            'request_approved_at' => 'datetime',
            'attendance_submitted_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function subjects()
    {
        return $this->hasMany(AttendanceRecordSubject::class, 'attendance_record_id');
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_id');
    }

    /** Human label for the cohort, used in messages and the printable page. */
    public function sectionLabel(): string
    {
        return $this->section === 'new' ? 'New Student' : '22-26 Student';
    }

    /**
     * True when this student already has an approved attendance record — the
     * record is a first-issue document, so a second one is a duplicate and
     * must go through the duplicate-document flow instead.
     */
    public static function hasApproved(string $enrollmentNo, string $section): bool
    {
        return self::where('enrollment_no', $enrollmentNo)
            ->where('section', $section)
            ->where('status', self::STATUS_APPROVED)
            ->exists();
    }

    /** True when a request is already in flight (awaiting admin, or being filled in). */
    public static function hasActiveRequest(string $enrollmentNo, string $section): bool
    {
        return self::where('enrollment_no', $enrollmentNo)
            ->where('section', $section)
            ->whereIn('status', [self::STATUS_REQUEST, self::STATUS_PENDING, self::STATUS_SUBMITTED])
            ->exists();
    }
}
