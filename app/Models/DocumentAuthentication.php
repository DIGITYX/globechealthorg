<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One row per document identity — the Authentication-No registry
 * (docs/DOCUMENT_AUTHENTICATION_SYSTEM.md §5).
 */
class DocumentAuthentication extends Model
{
    public const STATUS_ACTIVE = 'Active';
    public const STATUS_CANCELLED = 'Cancelled';
    public const STATUS_REISSUED = 'Reissued';
    public const STATUS_DUPLICATE = 'Duplicate';

    protected $fillable = [
        'auth_no',
        'document_serial_no',
        'section_code',
        'document_code',
        'student_section',
        'enrollment_no',
        'source_table',
        'source_id',
        'student_name',
        'student_id',
        'course',
        'session',
        'issue_date',
        'organisation_name',
        'status',
        'original_auth_no',
        'qr_url',
        'qr_token',
        'barcode_value',
        'document_version',
        'created_by',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'document_version' => 'integer',
        ];
    }

    /** Human label for the document master code (e.g. TR → Transcript). */
    public function documentLabel(): string
    {
        return (string) (config('document_codes.documents.' . $this->document_code) ?: $this->document_code);
    }

    /** Organisation name captured at issue time. */
    public function organisationLabel(): string
    {
        if (!empty($this->organisation_name)) {
            return (string) $this->organisation_name;
        }

        return (string) (config('document_codes.sections.' . $this->section_code . '.organisation') ?: '');
    }
}
