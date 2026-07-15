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
