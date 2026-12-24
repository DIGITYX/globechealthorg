<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

/**
 * AI lectures for the study material, made automatically on our own server (free tools only):
 * Piper (offline AI voice) reads the notes; Pillow draws the slides; ffmpeg makes audio.mp3 + video.mp4.
 * Files: storage/app/lms-media/<material id>/{audio.mp3, video.mp4, poster.jpg}. Never public: served only through
 * the student (My Learning) and admin/centre (Study material) routes after their own access checks.
 */
class LmsMedia
{
    /** Bump to remake every lecture after a change to the voice or the slide design. */
    public const VERSION = 'v1-lessac';

    public const FILES = ['audio' => ['audio.mp3', 'audio/mpeg'], 'video' => ['video.mp4', 'video/mp4'], 'poster' => ['poster.jpg', 'image/jpeg']];

    public static function dir(int $materialId): string
    {
        return storage_path('app/lms-media/' . $materialId);
    }

    public static function hash(object $m): string
    {
        return sha1(self::VERSION . "\n" . $m->subject_title . "\n" . $m->title . "\n" . $m->body);
    }

    /** Ready media of a material: ['audio' => path, 'video' => path, …] (only files that exist and match the current text). */
    public static function files(?object $m): array
    {
        if (!$m || ($m->media_status ?? null) !== 'ready' || ($m->media_hash ?? null) !== self::hash($m)) {
            return [];
        }
        $out = [];
        foreach (self::FILES as $kind => [$name]) {
            $p = self::dir($m->id) . '/' . $name;
            if (is_file($p)) {
                $out[$kind] = $p;
            }
        }

        return $out;
    }

    /** Plan for scripts/lms_media.py: sections of blocks (the answers section is left out of the lecture). */
    public static function plan(object $m, string $out): array
    {
        $sections = [];
        $cur = null;
        foreach (LmsMaterials::tokens($m->body) as $b) {
            if ($b[0] === 'h2') {
                if ($cur) {
                    $sections[] = $cur;
                }
                $cur = ['heading' => $b[1], 'blocks' => [], 'skip' => (bool) preg_match('/^answers\b/i', trim($b[1])),
                    'questions' => (bool) preg_match('/check your understanding/i', $b[1])];
                continue;
            }
            $cur ??= ['heading' => $m->title, 'blocks' => [], 'skip' => false, 'questions' => false];
            $cur['blocks'][] = match ($b[0]) {
                'ul' => ['t' => 'ul', 'items' => $b[1]],
                'ol' => ['t' => 'ol', 'items' => $b[1], 'start' => $b[2]],
                'table' => ['t' => 'table', 'rows' => $b[1]],
                default => ['t' => $b[0], 'text' => $b[1]],
            };
        }
        if ($cur) {
            $sections[] = $cur;
        }

        return [
            'subject' => $m->subject_title,
            'unit' => preg_replace('/:\s*Study Notes$/i', '', $m->title),
            'org' => 'Globe Allied Healthcare Skill Council',
            'logo' => public_path('assets/images/logo.png'),
            'colors' => ['primary' => '#7A0202', 'accent' => '#FBD13A'],
            'voice' => config('services.lms_media.voice'),
            'pace' => 1.08,
            'out' => $out,
            'sections' => array_values(array_map(fn ($s) => array_diff_key($s, ['skip' => 1]), array_filter($sections, fn ($s) => !$s['skip']))),
        ];
    }

    /** Units whose lecture is missing or out of date (a failed unit is retried only after its text changes, or with $force). */
    public static function pending(bool $force = false)
    {
        return DB::table('lms_materials')->where('is_published', true)->orderBy('id')->get()
            ->filter(fn ($m) => $m->media_hash !== self::hash($m) || ($force && $m->media_status !== 'ready'))->values();
    }

    /** Makes one unit's lecture. Returns ['ok' => bool, 'audio_sec' => …, 'slides' => …, 'error' => …]. */
    public static function make(object $m): array
    {
        $final = self::dir($m->id);
        $tmp = $final . '.tmp';
        self::rmdir($tmp);
        @mkdir($tmp, 0775, true);
        $hash = self::hash($m);
        file_put_contents($tmp . '/plan.json', json_encode(self::plan($m, $tmp), JSON_UNESCAPED_UNICODE));

        $p = new Process(['nice', '-n', '15', config('services.lms_media.python'), base_path('scripts/lms_media.py'), $tmp . '/plan.json'],
            null, ['OMP_NUM_THREADS' => '2'], null, 3600);
        $p->run();
        $result = json_decode((string) collect(explode("\n", trim($p->getOutput())))->last(), true);

        if (!$p->isSuccessful() || !is_array($result) || !is_file($tmp . '/video.mp4') || !is_file($tmp . '/audio.mp3')) {
            $err = mb_substr(trim($p->getErrorOutput() ?: $p->getOutput()) ?: 'unknown error', -2000);
            self::rmdir($tmp);
            DB::table('lms_materials')->where('id', $m->id)->update(['media_hash' => $hash, 'media_status' => 'failed', 'media_error' => $err]);

            return ['ok' => false, 'error' => $err];
        }
        @unlink($tmp . '/plan.json');
        self::rmdir($final);
        rename($tmp, $final);
        DB::table('lms_materials')->where('id', $m->id)->update(['media_hash' => $hash, 'media_status' => 'ready', 'media_error' => null,
            'audio_sec' => (int) $result['audio_sec'], 'slides' => (int) $result['slides'], 'media_at' => now()]);

        return ['ok' => true] + $result;
    }

    /** Makes up to $limit pending lectures (used by the scheduler). */
    public static function run(int $limit = 2, bool $force = false, ?callable $report = null): array
    {
        if (!is_file((string) config('services.lms_media.python')) || !is_file((string) config('services.lms_media.voice'))) {
            return ['made' => 0, 'failed' => 0, 'left' => 0, 'skipped' => 'media tools are not installed on this server'];
        }
        $pending = self::pending($force);
        $made = $failed = 0;
        foreach ($pending->take($limit) as $m) {
            $r = self::make($m);
            $r['ok'] ? $made++ : $failed++;
            if ($report) {
                $report($m, $r);
            }
        }

        return ['made' => $made, 'failed' => $failed, 'left' => max(0, $pending->count() - $made - $failed)];
    }

    private static function rmdir(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }
        foreach (glob($dir . '/*') ?: [] as $f) {
            is_dir($f) ? self::rmdir($f) : @unlink($f);
        }
        @rmdir($dir);
    }

    /** Streams a media file (supports seeking via HTTP Range); never cached by shared caches. */
    public static function stream(object $m, string $kind)
    {
        $files = self::files($m);
        abort_unless(isset($files[$kind]), 404);

        return response()->file($files[$kind], [
            'Content-Type' => self::FILES[$kind][1],
            'Cache-Control' => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline',
        ]);
    }

    /** Notes PDF of one unit, with the reader's name on every page. */
    public static function pdf(object $m, string $reader)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.lms-material', ['m' => $m, 'reader' => $reader])->setPaper('a4');
        $name = LmsMaterials::slug($m->subject_title) . '-unit-' . $m->position . '.pdf';

        return $pdf->stream($name)->header('Cache-Control', 'private, no-store');
    }
}
