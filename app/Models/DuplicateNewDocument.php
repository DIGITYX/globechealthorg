<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One document copy inside a NEW-STUDENT duplicate application —
 * mirrors Duplicate226Document.
 */
class DuplicateNewDocument extends Model
{
    protected $table = 'new_duplicate_documents';

    public const TYPE_TRANSCRIPT = 'transcript';
    public const TYPE_MARKSHEET = 'marksheet';
    public const TYPE_CERTIFICATE = 'certificate';
    public const TYPE_LOR = 'lor';
    public const TYPE_MOI = 'moi';
    public const TYPE_MIGRATION = 'migration';
    public const TYPE_CONSOLIDATED = 'consolidated';
    public const TYPE_PROVISIONAL = 'provisional';
    public const TYPE_CHARACTER = 'character';
    public const TYPE_BONAFIDE = 'bonafide';
    public const TYPE_TRANSFER = 'transfer';
    public const TYPE_COURSE_COMPLETION = 'course_completion';
    public const TYPE_ATTENDANCE = 'attendance';

    /** The six new-student certificate documents (same keys as CertNew::DOCS). */
    public const CERT_TYPES = [
        self::TYPE_PROVISIONAL,
        self::TYPE_CHARACTER,
        self::TYPE_BONAFIDE,
        self::TYPE_TRANSFER,
        self::TYPE_COURSE_COMPLETION,
        self::TYPE_ATTENDANCE,
    ];

    /** Map a duplicate doc_type to the CertNew doc key (identical here). */
    public static function certKeyFor(string $docType): ?string
    {
        return in_array($docType, self::CERT_TYPES, true) ? $docType : null;
    }

    protected $fillable = [
        'application_id',
        'doc_type',
        'source_id',
        'doc_label',
        'fee',
        'mode',
        'date_of_issue',
        'duplicate_no',
    ];

    protected function casts(): array
    {
        return [
            'fee' => 'decimal:2',
            'date_of_issue' => 'date',
        ];
    }

    public function application()
    {
        return $this->belongsTo(DuplicateNewApplication::class, 'application_id');
    }
}
