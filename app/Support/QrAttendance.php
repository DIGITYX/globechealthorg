<?php

namespace App\Support;

use App\Services\ExamModeService;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Cache;

/**
 * Classroom QR attendance (free, no outside service).
 * The teacher shows a QR on the screen; it changes every 30 seconds and is signed
 * with the app key, so a photo sent to someone at home stops working within a minute.
 * Each student scans with their own phone while signed in to the student portal
 * (only one device can be signed in per student), once per class.
 */
class QrAttendance
{
    public const STEP = 30;          // seconds a QR is shown
    public const GRACE_STEPS = 1;    // the previous QR is still accepted (≤ 60 s in all)
    public const CLAIM_SECONDS = 180; // time to sign in after scanning

    public static function window(?int $at = null): int
    {
        return intdiv($at ?? time(), self::STEP);
    }

    public static function token(int $sessionId, ?int $window = null): string
    {
        $w = $window ?? self::window();

        return $sessionId . '-' . $w . '-' . self::sign($sessionId, $w);
    }

    /** The class id if the token was valid at time $at, otherwise null. */
    public static function check(string $token, int $at): ?int
    {
        if (!preg_match('/^(\d{1,10})-(\d{1,12})-([a-f0-9]{20})$/', $token, $m)) {
            return null;
        }
        [$sid, $w] = [(int) $m[1], (int) $m[2]];
        $now = self::window($at);
        if ($w > $now || $w < $now - self::GRACE_STEPS || !hash_equals(self::sign($sid, $w), $m[3])) {
            return null;
        }

        return $sid;
    }

    public static function url(int $sessionId): string
    {
        return route('attendance-scan', self::token($sessionId));
    }

    public static function png(string $text): string
    {
        return (new QRCode(new QROptions(['outputInterface' => QRGdImagePNG::class, 'outputBase64' => true, 'scale' => 8, 'quietzoneSize' => 2])))->render($text);
    }

    /** Is the student in this class's group? Roster keys cached for 5 minutes. */
    public static function inRoster(object $s, string $key): bool
    {
        $keys = Cache::remember('att-roster:' . $s->id . ':' . md5($s->course_name . '|' . $s->session . '|' . $s->batch_month . '|' . $s->institute_name), 300, function () use ($s) {
            return collect(app(ExamModeService::class)->studentsForCourse($s->course_name, $s->session ?: null, $s->batch_month ?: null, $s->institute_name ?: null))
                ->map(fn ($r) => $r['source'] . '|' . $r['enrollment_no'])->values()->all();
        });

        return in_array($key, $keys, true);
    }

    private static function sign(int $sid, int $w): string
    {
        return substr(hash_hmac('sha256', 'att-qr|' . $sid . '|' . $w, (string) config('app.key')), 0, 20);
    }
}
