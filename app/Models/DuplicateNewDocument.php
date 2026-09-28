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
