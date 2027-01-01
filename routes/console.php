<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Run daily at 2 AM to free up pending seats without payment
// Jobs below run once for every institute on the platform (only GAHSC while tenancy is off).
// $open = skip institutes whose site is closed.
$forEach = fn (callable $job, bool $open = true) => fn () => \App\Support\Tenancy\TenantManager::eachTenant(fn () => $job(), $open);

Schedule::call($forEach(function () {
    app(\App\Http\Controllers\AdminController::class)->FreePendingSeatsAfterExpiry();
}))->dailyAt('02:00')->name('free-pending-seats');

// Online Exam emails: queue 24-hour reminders and send waiting emails.
// Also runs from exam pages, so it works even without a cron job.
Artisan::command('exam:mail {--limit=60}', function () {
    \Illuminate\Support\Facades\Cache::put('mail-cron-last-run', now('UTC')->toIso8601String(), 7 * 86400);
    $r = \App\Support\ExamMailer::queueDueReminders() + \App\Support\ClassMailer::queueDueReminders();
    [$sent, $failed] = \App\Support\ExamMailer::drain((int) $this->option('limit'), 50);
    $this->info("reminders queued: $r, sent: $sent, failed: $failed");
})->purpose('Send Online Exam email notifications');
// Schedule::call (in-process): Hostinger's PHP has proc_open disabled, so Schedule::command
// (which starts a child process) fails there.
Schedule::call($forEach(fn () => Artisan::call('exam:mail')))->everyFiveMinutes()->name('exam-mail')->withoutOverlapping();

// Live invigilation photos: delete them 30 days after results are released.
Schedule::call($forEach(fn () => \App\Http\Controllers\InvigilationController::purgeOldPhotos(), false))->dailyAt('03:00')->name('proctor-photo-purge')->withoutOverlapping();
// Visitor phone numbers are cleared after 180 days (privacy); names and visit times stay.
Schedule::call($forEach(fn () => \App\Http\Controllers\ErpOfficeController::prunePhones(), false))->dailyAt('03:30')->name('visitor-phone-prune')->withoutOverlapping();
// Morning list of enquiry calls due today, to each counsellor and the admin.
Schedule::call($forEach(fn () => \App\Support\Telecalling::morningReminder()))->dailyAt('09:15')->timezone('Asia/Kolkata')->name('crm-call-reminder')->withoutOverlapping();

// Student fees: fee accounts for new admissions (Fees dashboard switch).
Schedule::call($forEach(fn () => \App\Support\FeeAutoOpen::run()))->everyTenMinutes()->name('fee-auto-open')->withoutOverlapping();
// Student fees: email reminders 3 days before an instalment and 1, 8 and 15 days after it is overdue.
Schedule::call($forEach(fn () => \App\Support\FeeReminders::run()))->dailyAt('09:30')->timezone('Asia/Kolkata')->name('fee-reminders')->withoutOverlapping();

// Popular Stories: pick up new uploads from the YouTube channel's RSS feed.
// Student portal: renewal reminders 30 and 7 days before the portal closes.
Schedule::call($forEach(fn () => \App\Support\PortalNotifier::reminders()))->dailyAt('09:00')->name('portal-reminders')->withoutOverlapping();

// LMS self-study material: import resources/lms-materials/*.txt (or one file) into every course that has the subject.
Artisan::command('lms:materials {file?}', function () {
    $dir = resource_path('lms-materials');
    $files = $this->argument('file') ? [$this->argument('file')] : glob($dir . '/*.txt');
    foreach ($files as $f) {
        $path = is_file($f) ? $f : $dir . '/' . $f;
        try {
            $p = \App\Support\LmsMaterials::parse((string) file_get_contents($path));
            $r = \App\Support\LmsMaterials::import($p);
            $this->info(basename($path) . ": {$p['subject']} — {$r['units']} units, {$r['words']} words, {$r['modules']} course modules, lessons added {$r['lessons_added']}, updated {$r['lessons_updated']}");
        } catch (\Throwable $e) {
            $this->error(basename($path) . ': ' . $e->getMessage());
        }
    }
})->purpose('Import LMS self-study material into the courses');

// Automatic: re-import the study material when a file in resources/lms-materials changes (after a deploy).
Schedule::call(function () {
    $files = glob(resource_path('lms-materials') . '/*.txt') ?: [];
    $sig = sha1(implode('|', array_map(fn ($f) => basename($f) . ':' . sha1_file($f), $files)));
    if ($files && \Illuminate\Support\Facades\Cache::get('lms-materials-sig') !== $sig) {
        Artisan::call('lms:materials');
        \Illuminate\Support\Facades\Cache::forever('lms-materials-sig', $sig);
    }
})->everyTenMinutes()->name('lms-materials-auto')->withoutOverlapping();

// AI lectures (video + audio) for the study material: made on this server with free tools; remade when a unit's text changes.
Artisan::command('lms:media {--limit=2} {--id=*} {--force}', function () {
    if ($ids = $this->option('id')) {
        foreach (\Illuminate\Support\Facades\DB::table('lms_materials')->whereIn('id', $ids)->get() as $m) {
            $r = \App\Support\LmsMedia::make($m);
            $this->line("#{$m->id} {$m->title}: " . ($r['ok'] ? "ready — {$r['slides']} slides, " . gmdate('H:i:s', $r['audio_sec']) : 'FAILED — ' . $r['error']));
        }

        return;
    }
    $r = \App\Support\LmsMedia::run((int) $this->option('limit'), (bool) $this->option('force'), function ($m, $r) {
        $this->line("#{$m->id} {$m->title}: " . ($r['ok'] ? "ready — {$r['slides']} slides, " . gmdate('H:i:s', $r['audio_sec']) : 'FAILED — ' . mb_substr($r['error'], -300)));
    });
    $this->info(isset($r['skipped']) ? 'Skipped: ' . $r['skipped'] : "made {$r['made']}, failed {$r['failed']}, still to make {$r['left']}");
})->purpose('Make AI video and audio lectures for the study material');
Schedule::command('lms:media --limit=2')->everyFiveMinutes()->name('lms-media')->withoutOverlapping(120)->runInBackground();

// Regional-language copies of the study material, made offline on our own server.
// Nothing is published by this: each unit waits for a person who reads the language.
Artisan::command('lms:translate {--limit=0} {--lang=*} {--id=*} {--force} {--status}', function () {
    $T = \App\Support\LmsTranslate::class;
    if ($this->option('status')) {
        $this->table(['Language', 'Engine', 'Units', 'Translated', 'Published', 'Failed', 'Terms lost'],
            collect($T::progress())->map(fn ($r) => [$r['label'], $r['engine'], $r['units'], $r['ready'], $r['published'], $r['failed'], $r['terms_lost']]));
        foreach ($T::ENGINES as $name => $version) {
            $this->line("Engine $name ($version): " . ($T::enabled($name) ? 'installed' : 'NOT installed on this server'));
        }

        return;
    }
    $langs = $this->option('lang') ?: array_keys($T::LANGS);
    foreach ($langs as $l) {
        $engine = $T::engineFor($l);
        if (!($T::KEEPS_TOKENS[$engine][$l] ?? false)) {
            $this->warn("Note: the $engine model cannot hold the healthcare terms in '$l'. Those units need a person to read them before anything is published.");
        }
    }
    $report = function ($job, $res) {
        $m = $job['material'];
        $this->line("#{$m->id} [{$job['lang']}] {$m->title}: " . ($res['ok']
            ? "{$res['chars']} chars, {$res['segments']} segments, terms kept {$res['terms_kept']}/lost {$res['terms_lost']}, {$res['seconds']}s"
            : 'FAILED — ' . mb_substr($res['error'], -300)));
    };
    $r = $T::run((int) $this->option('limit'), $langs, (bool) $this->option('force'), $report, $this->option('id'));
    $this->info(isset($r['skipped']) ? 'Skipped: ' . $r['skipped'] : "translated {$r['done']}, failed {$r['failed']}, still to do {$r['left']}");
})->purpose('Translate the LMS study material into the regional languages (offline)');

// GAHSC's own YouTube channel: primary site only.
Schedule::call(fn () => \App\Support\YoutubeChannel::sync())->dailyAt('04:30')->name('youtube-sync')->withoutOverlapping();

// Speed: WebP copies of the public images (nginx serves them to browsers that accept WebP).
Artisan::command('images:webp {--limit=400}', function () {
    $r = \App\Support\WebpImages::run((int) $this->option('limit'));
    $this->info("converted: {$r['converted']}, kept original: {$r['skipped']}, failed: {$r['failed']}, saved: " . round($r['saved_bytes'] / 1048576, 1) . ' MB');
})->purpose('Make WebP copies of public images');
Schedule::call(fn () => \App\Support\WebpImages::run(100))->everyTenMinutes()->name('images-webp')->withoutOverlapping();
