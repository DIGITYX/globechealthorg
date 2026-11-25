<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Tells an applicant that the office approved or rejected their application. */
class StatusUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $what,
        public bool $approved,
        public ?string $name,
        public ?string $reference,
        public array $details = [],
        public ?string $reason = null,
        public ?string $nextStep = null,
    ) {
    }

    public function envelope(): Envelope
    {
        $ref = $this->reference ? " ({$this->reference})" : '';

        return new Envelope(subject: ucfirst($this->what) . $ref . ': ' . ($this->approved ? 'approved' : 'not approved'));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.status-update');
    }
}
