<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Office alert ('admin') or applicant confirmation ('applicant') for a public form. */
class FormSubmissionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $audience,
        public string $form,
        public array $fields,
        public ?string $name,
        public ?string $reference,
    ) {
    }

    public function envelope(): Envelope
    {
        $ref = $this->reference ? " ({$this->reference})" : '';

        return new Envelope(subject: $this->audience === 'admin'
            ? "New {$this->form}{$ref}" . ($this->name ? " - {$this->name}" : '')
            : "We received your {$this->form}{$ref}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.form-submission');
    }
}
