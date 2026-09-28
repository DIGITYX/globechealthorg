<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OldDuplicateDocument extends Model
{
    protected $table = 'old_duplicate_documents';

    public const TYPE_TRANSCRIPT = 'transcript';
    public const TYPE_MARKSHEET = 'marksheet';
    public const TYPE_CERTIFICATE = 'certificate';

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
        return $this->belongsTo(OldDuplicateApplication::class, 'application_id');
    }
}
