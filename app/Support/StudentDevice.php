<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

/**
 * Single device sign-in for students (config portal.single_device).
 * signIn() is called after a successful student login; it makes this browser
 * the only one allowed. Any other browser still signed in to the same student
 * is signed out on its next request (see EnforceStudentSingleDevice).
 */
class StudentDevice
{
    public static function enabled(): bool
    {
        return (bool) config('portal.single_device', true);
    }

    public static function key(string $source, string $enrollment): string
    {
        return Str::limit($source . '|' . $enrollment, 140, '');
    }

    public static function signIn(string $source, string $enrollment): void
    {
        $token = self::claim($source, $enrollment, (string) request()->userAgent(), request()->ip());
        if ($token !== null) {
            session(['student_device_token' => $token]);
        }
    }

    /**
     * Make a new device (a browser or the mobile app) the student's only signed-in
     * device. Returns its device token, or null when the feature is off or failed.
     */
    public static function claim(string $source, string $enrollment, string $userAgent, ?string $ip, ?string $label = null): ?string
    {
        if (!self::enabled()) {
            return null;
        }
        try {
            $token = Str::random(48);
            $key = self::key($source, $enrollment);
            $row = ['token' => $token, 'device' => Str::limit($label ?? self::label($userAgent), 120, ''), 'ip' => $ip, 'signed_in_at' => now('UTC'), 'updated_at' => now()];
            $updated = DB::table('student_devices')->where('student_key', $key)->update($row + ['sign_ins' => DB::raw('sign_ins + 1')]);
            if (!$updated) {
                DB::table('student_devices')->insert($row + ['student_key' => $key, 'created_at' => now()]);
            }

            return $token;
        } catch (Throwable $e) {
            report($e);   // never block a sign-in because of this
            return null;
        }
    }

    /** true = this browser may stay signed in. */
    public static function allowed(string $source, string $enrollment, ?string $sessionToken): bool
    {
        if (!self::enabled()) {
            return true;
        }
        try {
            $current = DB::table('student_devices')->where('student_key', self::key($source, $enrollment))->value('token');
        } catch (Throwable $e) {
            return true;
        }

        // No record yet (signed in before this feature): allowed until a new sign-in happens.
        return $current === null || ($sessionToken !== null && hash_equals($current, $sessionToken));
    }

    public static function signOut(string $source, string $enrollment, ?string $sessionToken): void
    {
        if ($sessionToken) {
            DB::table('student_devices')->where('student_key', self::key($source, $enrollment))->where('token', $sessionToken)->delete();
        }
    }

    /** "Chrome on Android" style label from the user agent. */
    public static function label(string $ua): string
    {
        $browser = match (true) {
            str_contains($ua, 'Edg/') => 'Edge', str_contains($ua, 'OPR/') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'SamsungBrowser') => 'Samsung Internet', str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Chrome/') => 'Chrome', str_contains($ua, 'Safari/') => 'Safari', default => 'a browser',
        };
        $os = match (true) {
            str_contains($ua, 'Android') => 'Android', str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') => 'iPhone / iPad',
            str_contains($ua, 'Windows') => 'Windows', str_contains($ua, 'Mac OS') => 'Mac', str_contains($ua, 'Linux') => 'Linux', default => 'a device',
        };

        return $browser . ' on ' . $os;
    }
}
