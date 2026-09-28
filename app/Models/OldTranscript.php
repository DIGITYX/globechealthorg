<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OldTranscript extends Model
{
    protected $table = 'old_transcripts';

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
        'transcript_no',
        'issue_date',
        'amount',
        'wallet_txn_id',
        'rejection_reason',
        'requested_at',
        'request_approved_at',
        'hours_submitted_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'amount' => 'decimal:2',
            'requested_at' => 'datetime',
            'request_approved_at' => 'datetime',
            'hours_submitted_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function subjects()
    {
        return $this->hasMany(OldTranscriptSubject::class, 'old_transcript_id');
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_id');
    }

    /**
     * True when this student already has an approved transcript (duplicates are
     * not allowed — first transcript only). Section-aware: a student can have
     * one 'old' transcript; 22-26 students have their own.
     */
    public static function hasApprovedTranscript(string $enrollmentNo, string $section = 'old'): bool
    {
        return self::where('enrollment_no', $enrollmentNo)
            ->where('section', $section)
            ->where('status', self::STATUS_APPROVED)
            ->exists();
    }

    /**
     * True when there is an active (in-flight) transcript request for the student.
     */
    public static function hasActiveRequest(string $enrollmentNo, string $section = 'old'): bool
    {
        return self::where('enrollment_no', $enrollmentNo)
            ->where('section', $section)
            ->whereIn('status', [self::STATUS_REQUEST, self::STATUS_PENDING, self::STATUS_SUBMITTED])
            ->exists();
    }
}
