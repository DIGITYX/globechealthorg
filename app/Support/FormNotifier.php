<?php

namespace App\Support;

use App\Mail\FormSubmissionMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

/**
 * Emails after a public form is saved:
 *  - an alert to the office (ADMIN_NOTIFY_EMAIL in .env), and
 *  - a short "we received it" note to the person who filled in the form.
 *
 * Mail problems are logged and never stop the form from being saved.
 * Confirmations are rate-limited so the form cannot be used to spam an address.
 */
class FormNotifier
{
    public static function submitted(string $form, array $fields, ?string $email = null, ?string $name = null, ?string $reference = null): void
    {
        $fields = array_filter($fields, fn ($v) => $v !== null && $v !== '');

        $messages = [];
        $office = config('mail.notify_address');
        if ($office) {
            $messages[] = [$office, new FormSubmissionMail('admin', $form, $fields, $name, $reference)];
        }

        if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $byEmail = 'form-confirm:' . strtolower($email);
            $byIp = 'form-confirm-ip:' . request()->ip();
            if (!RateLimiter::tooManyAttempts($byEmail, 3) && !RateLimiter::tooManyAttempts($byIp, 20)) {
                RateLimiter::hit($byEmail, 3600);
                RateLimiter::hit($byIp, 3600);
                $messages[] = [$email, new FormSubmissionMail('applicant', $form, [], $name, $reference)];
            }
        }

        if (!$messages) {
            return;
        }

        // SMTP can take several seconds: send after the visitor already has the response.
        $job = function () use ($messages) {
            foreach ($messages as [$to, $mail]) {
                self::send($to, $mail);
            }
        };
        app()->runningInConsole() ? $job() : \Illuminate\Support\defer($job);
    }

    /**
     * Tell an applicant that the office approved or rejected their application.
     * Sent after the admin's response; nothing happens when there is no valid email.
     */
    public static function statusChanged(string $what, bool $approved, ?string $email, ?string $name, ?string $reference, array $details = [], ?string $reason = null, ?string $nextStep = null): void
    {
        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $details = array_filter($details, fn ($v) => $v !== null && $v !== '');
        $mail = new \App\Mail\StatusUpdateMail($what, $approved, $name, $reference, $details, $reason, $nextStep);
        $job = fn () => self::send($email, $mail);
        app()->runningInConsole() ? $job() : \Illuminate\Support\defer($job);
    }

    private static function send(string $to, \Illuminate\Mail\Mailable $mail): void
    {
        foreach ([1, 2] as $try) {
            try {
                Mail::to($to)->send($mail);
                return;
            } catch (Throwable $e) {
                // The mail server sometimes drops the connection: retry once on a fresh one.
                app('mail.manager')->purge();
                if ($try === 2) {
                    report($e);
                }
            }
        }
    }
}
