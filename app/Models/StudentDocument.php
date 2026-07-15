<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentDocument extends Model
{
    protected $fillable = [
        'enrollment_no', 'student_type', 'document_type', 'document_scope',
        'document_version', 'serial_no', 'barcode_value', 'qr_token',
        'metadata', 'issued_at', 'revoked_at', 'revoked_reason',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'issued_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }
}
