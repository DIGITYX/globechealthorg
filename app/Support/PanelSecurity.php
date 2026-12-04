<?php

namespace App\Support;

use App\Mail\LoginAlertMail;
use App\Models\AuditLog;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

/**
 * Authenticator-app codes, signed-in sessions and new-device alerts for the
 * admin, study-centre and staff panels.
 */
class PanelSecurity
{
    public const GUARDS = ['admin', 'center', 'staff'];
    public const PANEL = ['admin' => 'Admin Panel', 'center' => 'Institute Panel', 'staff' => 'Staff Portal'];
    public const LOGIN = ['admin' => 'Adminlogin', 'center' => 'Centerlogin', 'staff' => 'Employeelogin'];
    private const TOUCH_SECONDS = 300;

    private static ?bool $ready = null;

    public static function ready(): bool
    {
        return self::$ready ??= (Schema::hasTable('panel_sessions') && Schema::hasTable('panel_two_factor'));
    }

    public static function sessionKey(string $guard): string
    {
        return 'panel_sid_' . $guard;
    }

    public static function emailOf(string $guard, $user): ?string
    {
        return match ($guard) {
            'admin' => $user->adminemail ?? null,
            'center' => $user->institute_email ?? null,
            default => $user->email ?? null,
        };
    }

    public static function nameOf(string $guard, $user): string
    {
        return (string) match ($guard) {
            'center' => $user->institute_name ?? self::emailOf($guard, $user),
            default => $user->name ?? self::emailOf($guard, $user),
        };
    }

    // ---------------------------------------------------------------- authenticator app

    public static function totp(string $guard, $userId): ?object
    {
        if (!self::ready()) {
            return null;
        }

        return DB::table('panel_two_factor')->where('guard', $guard)->where('user_id', (string) $userId)->whereNotNull('confirmed_at')->first();
    }

    /** Check a 6-digit app code or a recovery code; on success it is used up. Returns 'app', 'recovery' or null. */
    public static function checkCode(string $guard, $userId, string $input): ?string
    {
        $row = self::totp($guard, $userId);
        if (!$row) {
            return null;
        }
        $input = trim($input);
        if (preg_match('/^\d{6}$/', preg_replace('/\s+/', '', $input))) {
            $step = Totp::verify(Crypt::decryptString($row->secret), $input, $row->last_step !== null ? (int) $row->last_step : null);
            if ($step === null) {
                return null;
            }
            DB::table('panel_two_factor')->where('id', $row->id)->update(['last_step' => $step, 'last_used_at' => now(), 'updated_at' => now()]);

            return 'app';
        }

        $hash = hash('sha256', self::normalRecovery($input));
        $codes = json_decode((string) $row->recovery_codes, true) ?: [];
        $i = array_search($hash, $codes, true);
        if ($i === false) {
            return null;
        }
        unset($codes[$i]);
        DB::table('panel_two_factor')->where('id', $row->id)->update(['recovery_codes' => json_encode(array_values($codes)), 'last_used_at' => now(), 'updated_at' => now()]);

        return 'recovery';
    }

    /** Save a confirmed secret and return 10 new recovery codes (shown once). */
    public static function enableTotp(string $guard, $userId, string $secret): array
    {
        $codes = self::newRecoveryCodes();
        DB::table('panel_two_factor')->updateOrInsert(
            ['guard' => $guard, 'user_id' => (string) $userId],
            ['secret' => Crypt::encryptString($secret), 'recovery_codes' => json_encode(array_map(fn ($c) => hash('sha256', self::normalRecovery($c)), $codes)),
                'last_step' => null, 'confirmed_at' => now(), 'last_used_at' => null, 'created_at' => now(), 'updated_at' => now()]
        );

        return $codes;
    }

    public static function regenerateRecovery(string $guard, $userId): array
    {
        $codes = self::newRecoveryCodes();
        DB::table('panel_two_factor')->where('guard', $guard)->where('user_id', (string) $userId)
            ->update(['recovery_codes' => json_encode(array_map(fn ($c) => hash('sha256', self::normalRecovery($c)), $codes)), 'updated_at' => now()]);

        return $codes;
    }

    public static function disableTotp(string $guard, $userId): void
    {
        DB::table('panel_two_factor')->where('guard', $guard)->where('user_id', (string) $userId)->delete();
    }

    public static function recoveryLeft(object $row): int
    {
        return count(json_decode((string) $row->recovery_codes, true) ?: []);
    }

    private static function newRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 10; $i++) {
            $raw = strtolower(Str::random(10));
            $codes[] = substr($raw, 0, 5) . '-' . substr($raw, 5);
        }

        return $codes;
    }

    private static function normalRecovery(string $code): string
    {
        return strtolower(preg_replace('/[^A-Za-z0-9]/', '', $code));
    }

    // ---------------------------------------------------------------- sessions

    /** A user signed in (Login event): record this browser and alert on a new device. */
    public static function loggedIn(string $guard, Authenticatable $user): void
    {
        if (!in_array($guard, self::GUARDS, true) || !self::ready()) {
            return;
        }
        try {
            $userId = (string) $user->getAuthIdentifier();
            $ua = (string) request()->userAgent();
            $deviceHash = hash('sha256', $ua);
            $known = DB::table('panel_sessions')->where('guard', $guard)->where('user_id', $userId)->exists();
            $seen = $known && DB::table('panel_sessions')->where('guard', $guard)->where('user_id', $userId)->where('device_hash', $deviceHash)->exists();
            self::register($guard, $userId);

            if ($known && !$seen) {
                self::alertNewDevice($guard, $user);
            }
        } catch (Throwable $e) {
            report($e);
        }
    }

    /** A user signed out (Logout event): close this browser's row. */
    public static function loggedOut(string $guard): void
    {
        if (!in_array($guard, self::GUARDS, true) || !self::ready()) {
            return;
        }
        $token = session(self::sessionKey($guard));
        if ($token) {
            DB::table('panel_sessions')->where('token_hash', hash('sha256', $token))->whereNull('revoked_at')
                ->update(['revoked_at' => now(), 'revoked_reason' => 'signed_out']);
        }
        session()->forget(self::sessionKey($guard));
    }

    public static function register(string $guard, string $userId): void
    {
        $token = Str::random(48);
        $ua = (string) request()->userAgent();
        DB::table('panel_sessions')->insert([
            'guard' => $guard, 'user_id' => $userId, 'token_hash' => hash('sha256', $token), 'device_hash' => hash('sha256', $ua),
            'device' => StudentDevice::label($ua), 'ip_address' => request()->ip(), 'user_agent' => Str::limit($ua, 490, ''),
            'created_at' => now(), 'last_seen_at' => now(),
        ]);
        session([self::sessionKey($guard) => $token, self::sessionKey($guard) . '_seen' => time()]);
    }

    /** Is this browser's session for $guard still allowed? Records it if it was signed in before tracking began. */
    public static function stillValid(string $guard, string $userId): bool
    {
        $token = session(self::sessionKey($guard));
        if (!$token) {
            self::register($guard, $userId);

            return true;
        }
        $row = DB::table('panel_sessions')->where('token_hash', hash('sha256', $token))->first(['id', 'guard', 'user_id', 'revoked_at']);
        if (!$row || $row->revoked_at !== null || $row->guard !== $guard || $row->user_id !== $userId) {
            return false;
        }
        $seenKey = self::sessionKey($guard) . '_seen';
        if (time() - (int) session($seenKey, 0) > self::TOUCH_SECONDS) {
            DB::table('panel_sessions')->where('id', $row->id)->update(['last_seen_at' => now(), 'ip_address' => request()->ip()]);
            session([$seenKey => time()]);
        }

        return true;
    }

    public static function currentId(string $guard): ?int
    {
        $token = session(self::sessionKey($guard));

        return $token ? DB::table('panel_sessions')->where('token_hash', hash('sha256', $token))->value('id') : null;
    }

    public static function active(string $guard, string $userId)
    {
        return DB::table('panel_sessions')->where('guard', $guard)->where('user_id', $userId)->whereNull('revoked_at')
            ->where('last_seen_at', '>', now()->subDays(30))->orderByDesc('last_seen_at')->get();
    }

    /** Sign out sessions of a user: all of them, or all except $keepId. Returns how many. */
    public static function revoke(string $guard, string $userId, ?int $onlyId = null, ?int $keepId = null, string $reason = 'signed_out_by_user'): int
    {
        $q = DB::table('panel_sessions')->where('guard', $guard)->where('user_id', $userId)->whereNull('revoked_at');
        if ($onlyId !== null) {
            $q->where('id', $onlyId);
        }
        if ($keepId !== null) {
            $q->where('id', '!=', $keepId);
        }

        if ($onlyId === null) {
            // "Sign out everywhere" also forgets every trusted device of this account.
            \Illuminate\Support\Facades\Cache::forever("panel-trust-reset:$guard:$userId", now()->timestamp);
        }

        return $q->update(['revoked_at' => now(), 'revoked_reason' => $reason]);
    }

    // ── Login help when the emailed code does not arrive ─────────────────

    public const TRUST_DAYS = 30;
    private const HELP_MINUTES = 30;

    /** A one-time sign-in code an administrator gives to a user (by phone) when the email code does not arrive. */
    public static function makeHelpCode(string $guard, $userId): string
    {
        $abc = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 8; $i++) {
            $code .= $abc[random_int(0, strlen($abc) - 1)];
        }
        \Illuminate\Support\Facades\Cache::put("panel-help:$guard:$userId", hash('sha256', $code), now()->addMinutes(self::HELP_MINUTES));

        return substr($code, 0, 4) . '-' . substr($code, 4);
    }

    public static function helpMinutes(): int
    {
        return self::HELP_MINUTES;
    }

    /** Checks a help code and uses it up. */
    public static function useHelpCode(string $guard, $userId, string $code): bool
    {
        $key = "panel-help:$guard:$userId";
        $want = \Illuminate\Support\Facades\Cache::get($key);
        $code = strtoupper(str_replace(['-', ' '], '', $code));
        if (!$want || strlen($code) !== 8 || !hash_equals($want, hash('sha256', $code))) {
            return false;
        }
        \Illuminate\Support\Facades\Cache::forget($key);

        return true;
    }

    private static function trustCookie(string $guard): string
    {
        return 'panel_trust_' . $guard;
    }

    private static function trustSig(string $guard, Authenticatable $user, int $issued): string
    {
        // Tied to the password: changing the password ends every trusted device.
        return hash_hmac('sha256', $guard . '|' . $user->getAuthIdentifier() . '|' . $issued . '|' . $user->getAuthPassword(), (string) config('app.key'));
    }

    /** Remember this browser: no second-step code here for TRUST_DAYS days. */
    public static function trustDevice(string $guard, Authenticatable $user): void
    {
        $issued = now()->timestamp;
        \Illuminate\Support\Facades\Cookie::queue(\Illuminate\Support\Facades\Cookie::make(
            self::trustCookie($guard), $user->getAuthIdentifier() . '.' . $issued . '.' . self::trustSig($guard, $user, $issued),
            self::TRUST_DAYS * 1440, '/', null, request()->isSecure(), true, false, 'lax'
        ));
    }

    public static function isTrusted(string $guard, Authenticatable $user): bool
    {
        $parts = explode('.', (string) request()->cookie(self::trustCookie($guard)), 3);
        if (count($parts) !== 3 || $parts[0] !== (string) $user->getAuthIdentifier()) {
            return false;
        }
        $issued = (int) $parts[1];
        $reset = (int) \Illuminate\Support\Facades\Cache::get("panel-trust-reset:$guard:" . $user->getAuthIdentifier(), 0);

        return $issued > $reset && $issued > now()->subDays(self::TRUST_DAYS)->timestamp
            && hash_equals(self::trustSig($guard, $user, $issued), $parts[2]);
    }

    private static function alertNewDevice(string $guard, Authenticatable $user): void
    {
        $email = self::emailOf($guard, $user);
        $ua = (string) request()->userAgent();
        $device = StudentDevice::label($ua);
        $ip = request()->ip();
        self::audit($guard, $user->getAuthIdentifier(), $email, "$guard.login.new_device", ['device' => $device]);
        if (!$email) {
            return;
        }
        $panel = self::PANEL[$guard];
        $when = now()->tz('Asia/Kolkata')->format('d M Y, h:i A') . ' IST';
        $url = route('panel-security');
        // Sent after the page has been returned, so signing in is not slowed down.
        app()->terminating(function () use ($email, $panel, $device, $ip, $when, $url) {
            try {
                Mail::to($email)->send(new LoginAlertMail($panel, $device, (string) $ip, $when, $url));
            } catch (Throwable $e) {
                report($e);
            }
        });
    }

    public static function audit(string $guard, $userId, ?string $email, string $action, array $meta = []): void
    {
        if (!config('security.audit_log.enabled')) {
            return;
        }
        try {
            AuditLog::create([
                'user_type' => $guard, 'user_id' => is_numeric($userId) ? (int) $userId : null, 'email' => $email, 'action' => $action,
                'ip_address' => (string) request()->ip(), 'user_agent' => Str::limit((string) request()->userAgent(), 250, ''), 'meta' => $meta, 'created_at' => now(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }

    /** The signed-in panel user: ['guard', 'user', 'id'] (admin first, then centre, then staff). */
    public static function actor(): ?array
    {
        foreach (self::GUARDS as $g) {
            if ($u = Auth::guard($g)->user()) {
                return ['guard' => $g, 'user' => $u, 'id' => (string) $u->getAuthIdentifier()];
            }
        }

        return null;
    }
}
