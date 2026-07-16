<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstituteDocument extends Model
{
    protected $fillable = [
        'institute_code', 'document_type', 'document_scope',
        'document_version', 'serial_no', 'certificate_no',
        'barcode_value', 'qr_token', 'metadata',
        'issued_at', 'revoked_at', 'revoked_reason',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'issued_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_code', 'institute_code');
    }
}
