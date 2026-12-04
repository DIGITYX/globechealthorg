<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** "New sign-in to your account" email, sent when a panel is opened from a device not seen before. */
class LoginAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $panel,
        public string $device,
        public string $ip,
        public string $when,
        public string $securityUrl,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "New sign-in to the {$this->panel}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.login-alert');
    }
}
