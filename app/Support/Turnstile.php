<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Cloudflare Turnstile (the "I am human" check on the admin, centre and staff login pages).
 *
 * Keys come from the owner's own Cloudflare account, saved on Admin → Integrations
 * (encrypted, AppSecrets); the .env keys are only a fallback. If Cloudflare says the
 * secret key is wrong or deleted, or cannot be reached, the check is switched off for
 * 15 minutes and the admin is told, so nobody is ever locked out of the panels by it.
 * (Password, rate limit and the 2-step code still protect the login.)
 */
class Turnstile
{
    private const URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
    private const BROKEN = 'turnstile-broken';

    public static function siteKey(): string
    {
        return (string) (AppSecrets::get('turnstile_site_key') ?: config('security.turnstile.site_key'));
    }

    public static function secret(): string
    {
        return (string) (AppSecrets::get('turnstile_secret_key') ?: config('security.turnstile.secret_key'));
    }

    /** From the owner's account (Integrations page) rather than the old .env keys? */
    public static function ownKeys(): bool
    {
        return AppSecrets::has('turnstile_site_key') && AppSecrets::has('turnstile_secret_key');
    }

    /** Show the widget and require it? */
    public static function active(): bool
    {
        return (bool) config('security.turnstile.enabled') && self::siteKey() !== '' && self::secret() !== '' && !Cache::has(self::BROKEN);
    }

    public static function brokenReason(): ?string
    {
        return Cache::get(self::BROKEN);
    }

    /** Checks the token from the login form. */
    public static function verify(?string $token): bool
    {
        if (!self::active()) {
            return true;
        }
        if (!is_string($token) || $token === '' || strlen($token) > 2048) {
            return false;
        }
        try {
            $r = Http::asForm()->timeout(8)->post(self::URL, ['secret' => self::secret(), 'response' => $token, 'remoteip' => request()->ip()]);
        } catch (Throwable $e) {
            self::markBroken('Cloudflare could not be reached: ' . mb_substr($e->getMessage(), 0, 120));
            return true;
        }
        $data = (array) $r->json();
        if ($data['success'] ?? false) {
            return true;
        }
        $codes = (array) ($data['error-codes'] ?? []);
        if ($r->serverError() || array_intersect($codes, ['invalid-input-secret', 'missing-input-secret', 'internal-error'])) {
            self::markBroken('Cloudflare did not accept the secret key (' . implode(', ', $codes ?: ['HTTP ' . $r->status()]) . ').');
            return true;
        }

        return false;
    }

    /** Integrations page "test": is the secret key accepted by Cloudflare? */
    public static function testSecret(string $secret): array
    {
        try {
            $data = (array) Http::asForm()->timeout(8)->post(self::URL, ['secret' => $secret, 'response' => 'integration-test'])->json();
        } catch (Throwable $e) {
            return ['ok' => false, 'text' => 'Could not reach Cloudflare: ' . mb_substr($e->getMessage(), 0, 150)];
        }
        $codes = (array) ($data['error-codes'] ?? []);
        if (in_array('invalid-input-secret', $codes, true)) {
            return ['ok' => false, 'text' => 'Cloudflare says this Secret Key is wrong. Copy it again from Cloudflare → Turnstile → your widget.'];
        }

        return ['ok' => true, 'text' => 'Cloudflare accepted the Secret Key. Open the admin login page in a private window and check that the box shows "Success!".'];
    }

    public static function clearBroken(): void
    {
        Cache::forget(self::BROKEN);
    }

    private static function markBroken(string $why): void
    {
        if (Cache::has(self::BROKEN)) {
            return;
        }
        Cache::put(self::BROKEN, $why, now()->addMinutes(15));
        report(new \RuntimeException('Turnstile switched off for 15 minutes: ' . $why));
        try {
            \App\Support\Notify::admin('Login security check (Cloudflare) not working', $why . ' The check is off for 15 minutes so nobody is locked out. Save your own Turnstile keys on Admin → Integrations.');
        } catch (Throwable $e) {
            report($e);
        }
    }
}
