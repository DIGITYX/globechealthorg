<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Run daily at 2 AM to free up pending seats without payment
Schedule::call(function () {
    app(\App\Http\Controllers\AdminController::class)->FreePendingSeatsAfterExpiry();
})->dailyAt('02:00')->name('free-pending-seats');

// Online Exam emails: queue 24-hour reminders and send waiting emails.
// Also runs from exam pages, so it works even without a cron job.
Artisan::command('exam:mail {--limit=60}', function () {
    \Illuminate\Support\Facades\Cache::put('mail-cron-last-run', now('UTC')->toIso8601String(), 7 * 86400);
    $r = \App\Support\ExamMailer::queueDueReminders() + \App\Support\ClassMailer::queueDueReminders();
    [$sent, $failed] = \App\Support\ExamMailer::drain((int) $this->option('limit'), 50);
    $this->info("reminders queued: $r, sent: $sent, failed: $failed");
})->purpose('Send Online Exam email notifications');
Schedule::command('exam:mail')->everyFiveMinutes()->withoutOverlapping()->name('exam-mail');
