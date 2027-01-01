<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A report of a fake centre, a fake certificate or a fee the Council never asked
 * for.
 *
 * Nothing here is ever deleted. A report that turns out to be unfounded is
 * closed with a status and a note, because the allegation and the finding both
 * matter if the same centre is reported again.
 */
class FraudReport extends Model
{
    protected $table = 'fraud_reports';

    /** What is being reported. The public form offers only these. */
    public const KINDS = [
        'fake-centre' => 'A centre claiming to be affiliated to the Council',
        'fake-document' => 'A fake certificate, mark sheet or ID card',
        'fake-staff' => 'Someone claiming to work for the Council',
        'extra-fee' => 'A fee the Council does not charge, or money demanded in cash',
        'fake-website' => 'A website, page or social media account using the Council\'s name',
        'other' => 'Something else',
    ];

    /** Where the office has got to. Nothing is removed, only moved along. */
    public const STATUSES = [
        'new' => 'New',
        'checking' => 'Being checked',
        'action-taken' => 'Action taken',
        'unfounded' => 'Checked, nothing found',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'kind', 'subject', 'details', 'about_centre', 'about_person', 'about_document',
        'is_anonymous', 'reporter_name', 'reporter_phone', 'reporter_email',
        'evidence_path', 'evidence_name', 'status', 'office_note', 'handled_by', 'handled_at', 'ip',
    ];

    protected $casts = ['is_anonymous' => 'boolean', 'handled_at' => 'datetime'];

    public function kindLabel(): string
    {
        return self::KINDS[$this->kind] ?? $this->kind;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** Reports the office has not looked at yet. */
    public function scopeOpen($query)
    {
        return $query->whereIn('status', ['new', 'checking']);
    }
}
