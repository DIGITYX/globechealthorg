<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** One Online Exam notification (see App\Support\ExamMailer for the kinds). */
class ExamNoticeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $kind,
        public string $subjectLine,
        public ?string $name,
        public array $d,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->subjectLine);
    }

    public function content(): Content
    {
        return new Content(view: match (true) {
            str_starts_with($this->kind, 'class_') => 'emails.class-notice',
            str_starts_with($this->kind, 'portal_') => 'emails.portal-notice',
            str_starts_with($this->kind, 'doubt_') => 'emails.doubt-notice',
            str_starts_with($this->kind, 'support_') => 'emails.support-notice',
            str_starts_with($this->kind, 'reeval_') => 'emails.reeval-notice',
            str_starts_with($this->kind, 'fee_') => 'emails.fee-notice',
            default => 'emails.exam-notice',
        });
    }
}
