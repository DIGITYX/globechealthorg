<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** The one-time login code for the admin / institute panels. */
class LoginOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $code,
        public int $minutes,
        public string $panel,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Your login code: {$this->code}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.login-otp');
    }
}
