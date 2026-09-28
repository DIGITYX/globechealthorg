<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * STUDENT 22-26 DUPLICATE document application — mirrors OldDuplicateApplication.
 * One application can cover multiple document copies (each semester marksheet
 * is its own copy); admin approval debits the total fee and stamps every
 * document with its own date of issue + unique duplicate number.
 */
class Duplicate226Application extends Model
{
    protected $table = 't226_duplicate_applications';

    public const STATUS_REQUEST = 'request';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'institute_id',
        'institute_name',
        'enrollment_no',
        'student_name',
        'course',
        'department',
        'status',
        'mode',
        'total_amount',
        'wallet_txn_id',
        'rejection_reason',
        'requested_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'requested_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function documents()
    {
        return $this->hasMany(Duplicate226Document::class, 'application_id');
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_id');
    }

    /**
     * True when this enrollment has an in-flight (pending) application that
     * already covers one of the given doc types.
     */
    public static function hasPendingFor(string $enrollmentNo, array $docTypes): bool
    {
        return self::where('enrollment_no', $enrollmentNo)
            ->where('status', self::STATUS_REQUEST)
            ->whereHas('documents', fn ($q) => $q->whereIn('doc_type', $docTypes))
            ->exists();
    }

    /**
     * How many times a doc type has been generated for an enrollment —
     * the number of approved duplicate documents so far ("Duplicate generated
     * N times so far." on the institute form, generation number on the doc).
     */
    public static function duplicateCount(string $enrollmentNo, string $docType): int
    {
        if (trim($enrollmentNo) === '') {
            return 0;
        }

        return self::where('t226_duplicate_applications.enrollment_no', $enrollmentNo)
            ->where('t226_duplicate_applications.status', self::STATUS_APPROVED)
            ->where('t226_duplicate_documents.doc_type', $docType)
            ->join('t226_duplicate_documents', 't226_duplicate_documents.application_id', '=', 't226_duplicate_applications.id')
            ->count('t226_duplicate_documents.id');
    }

    /**
     * Generation number of ONE duplicate document (1st, 2nd, 3rd copy…),
     * ranked among approved duplicates of the same type for the enrollment —
     * for marksheets the source semester is matched so each semester counts
     * its own generations.
     */
    public static function generationFor(Duplicate226Document $doc): int
    {
        $query = self::where('t226_duplicate_applications.enrollment_no', $doc->application->enrollment_no ?? '')
            ->where('t226_duplicate_applications.status', self::STATUS_APPROVED)
            ->where('t226_duplicate_documents.doc_type', $doc->doc_type)
            ->join('t226_duplicate_documents', 't226_duplicate_documents.application_id', '=', 't226_duplicate_applications.id');

        if ($doc->source_id) {
            $query->where('t226_duplicate_documents.source_id', $doc->source_id);
        }

        return $query->where('t226_duplicate_documents.id', '<=', $doc->id)
            ->count('t226_duplicate_documents.id');
    }

    /**
     * Ids of the approved duplicate documents of one type for an enrollment
     * (used to mark the original doc menus with "duplicate generated").
     */
    public static function duplicateDocIds(string $enrollmentNo, string $docType): array
    {
        return self::where('t226_duplicate_applications.enrollment_no', $enrollmentNo)
            ->where('t226_duplicate_applications.status', self::STATUS_APPROVED)
            ->where('t226_duplicate_documents.doc_type', $docType)
            ->join('t226_duplicate_documents', 't226_duplicate_documents.application_id', '=', 't226_duplicate_applications.id')
            ->pluck('t226_duplicate_documents.id')
            ->all();
    }
}
