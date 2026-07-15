<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PassoutDocumentAccessLog extends Model
{
    public $timestamps = false;
    protected $table = 'passout_document_access_logs';
    protected $fillable = [
        'enrollment_no', 'document_type', 'accessed_by_type',
        'accessed_by_id', 'ip_address', 'accessed_at',
    ];

    protected function casts(): array
    {
        return [
            'accessed_at' => 'datetime',
        ];
    }
}
