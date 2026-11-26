<?php

namespace App\Http\Controllers;

use App\Mail\LoginOtpMail;
use App\Models\AuditLog;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Second login step for the admin and institute (center) panels.
 *
 * After a correct password the user is NOT logged in yet: a 6-digit code is
 * emailed and only its hash is kept in the session. The login completes when
 * the code is entered. Turned on with TWO_FACTOR_ENABLED=true in .env;
 * TWO_FACTOR_GUARDS lists the panels that use it (admin, center).
 */
class TwoFactorController extends Controller
{
    private const SESSION_KEY = 'two_factor';
    private const MAX_ATTEMPTS = 5;
    private const RESEND_SECONDS = 60;

    private const DASHBOARD = ['admin' => 'admindashboard', 'center' => 'center-dashboard', 'staff' => 'staff-dashboard'];
    private const LOGIN = ['admin' => 'Adminlogin', 'center' => 'Centerlogin', 'staff' => 'Employeelogin'];

    /** Is the emailed code required for this panel ('admin' or 'center')? */
    public static function enabled(string $guard): bool
    {
        if (!config('security.two_factor.enabled')) {
            return false;
        }
        $guards = array_map('trim', explode(',', (string) config('security.two_factor.guards', 'admin')));
        // Exam staff always use the emailed code (they can reach exam papers and marks).
        return $guard === 'staff' || in_array($guard, $guards, true);
    }

    /** Called after the password was checked. Sends the code and opens the code page. */
    public static function start(string $guard, Authenticatable $user, string $email): RedirectResponse
    {
        $code = self::newCode();
        session()->regenerate();
        session([self::SESSION_KEY => [
            'guard'      => $guard,
            'user_id'    => $user->getAuthIdentifier(),
            'email'      => $email,
            'hash'       => Hash::make($code),
            'expires_at' => now()->addMinutes(self::ttl())->timestamp,
            'attempts'   => 0,
            'sent_at'    => now()->timestamp,
        ]]);

        if (!self::send($email, $code, $guard)) {
            session()->forget(self::SESSION_KEY);
            return redirect()->route(self::LOGIN[$guard])
                ->with('failed', 'We could not send the verification code. Please try again in a few minutes.');
        }

        self::audit("$guard.login.otp_sent", $email, $user->getAuthIdentifier(), $guard);

        return redirect()->route('two-factor');
    }

    public function show()
    {
        $pending = session(self::SESSION_KEY);
        if (!$pending) {
            return redirect()->route('Adminlogin');
        }

        return view('login.two-factor', [
            'maskedEmail' => self::mask($pending['email']),
            'loginRoute'  => self::LOGIN[$pending['guard']],
            'minutes'     => self::ttl(),
        ]);
    }

    public function verify(Request $request)
    {
        $pending = session(self::SESSION_KEY);
        if (!$pending) {
            return redirect()->route('Adminlogin')->with('failed', 'Your session has ended. Please log in again.');
        }

        $request->validate(
            ['otp' => 'required|digits:6'],
            ['otp.required' => 'Please enter the 6-digit code.', 'otp.digits' => 'The code must be 6 digits.']
        );

        $guard = $pending['guard'];

        if (now()->timestamp > $pending['expires_at']) {
            session()->forget(self::SESSION_KEY);
            self::audit("$guard.login.failed", $pending['email'], null, $guard, ['reason' => 'otp_expired']);
            return redirect()->route(self::LOGIN[$guard])->with('failed', 'The code has expired. Please log in again.');
        }

        if (!Hash::check($request->input('otp'), $pending['hash'])) {
            $pending['attempts']++;
            self::audit("$guard.login.failed", $pending['email'], null, $guard, ['reason' => 'otp_invalid', 'attempt' => $pending['attempts']]);

            if ($pending['attempts'] >= self::MAX_ATTEMPTS) {
                session()->forget(self::SESSION_KEY);
                return redirect()->route(self::LOGIN[$guard])->with('failed', 'Too many wrong codes. Please log in again.');
            }

            session([self::SESSION_KEY => $pending]);
            $left = self::MAX_ATTEMPTS - $pending['attempts'];
            return back()->with('failed', "Incorrect code. $left attempt(s) left.");
        }

        session()->forget(self::SESSION_KEY);
        $user = Auth::guard($guard)->loginUsingId($pending['user_id']);
        if (!$user) {
            return redirect()->route(self::LOGIN[$guard])->with('failed', 'Login failed. Please try again.');
        }

        session(['login_time' => now()]);
        self::audit("$guard.login.success", $pending['email'], $user->getAuthIdentifier(), $guard, [
            'guard'      => $guard,
            'two_factor' => true,
            'session_id' => session()->getId(),
        ]);

        if ($guard === 'staff') {
            $user->forceFill(['last_login_at' => now()])->save();
            return redirect()->route(self::DASHBOARD['staff'])->with('success', 'Signed in.');
        }

        return $guard === 'admin'
            ? redirect()->route(self::DASHBOARD['admin'])->with('adminLoginSuccess', 'Admin login successfully!')
            : redirect()->route(self::DASHBOARD['center'])->with('success', 'Institute login successfully!');
    }

    public function resend()
    {
        $pending = session(self::SESSION_KEY);
        if (!$pending) {
            return redirect()->route('Adminlogin')->with('failed', 'Your session has ended. Please log in again.');
        }

        $wait = self::RESEND_SECONDS - (now()->timestamp - $pending['sent_at']);
        if ($wait > 0) {
            return back()->with('failed', "Please wait $wait seconds before asking for a new code.");
        }

        $code = self::newCode();
        $pending = array_merge($pending, [
            'hash'       => Hash::make($code),
            'expires_at' => now()->addMinutes(self::ttl())->timestamp,
            'attempts'   => 0,
            'sent_at'    => now()->timestamp,
        ]);
        session([self::SESSION_KEY => $pending]);

        if (!self::send($pending['email'], $code, $pending['guard'])) {
            return back()->with('failed', 'We could not send the code. Please try again in a few minutes.');
        }

        self::audit($pending['guard'] . '.login.otp_sent', $pending['email'], $pending['user_id'], $pending['guard'], ['resend' => true]);

        return back()->with('success', 'A new code has been sent to your email.');
    }

    private static function newCode(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    private static function ttl(): int
    {
        return max(1, (int) config('security.two_factor.ttl_minutes', 10));
    }

    private static function send(string $email, string $code, string $guard): bool
    {
        try {
            Mail::to($email)->send(new LoginOtpMail($code, self::ttl(), ['admin' => 'Admin Panel', 'center' => 'Institute Panel', 'staff' => 'Staff Portal'][$guard] ?? 'Panel'));
            return true;
        } catch (Throwable $e) {
            report($e);
            return false;
        }
    }

    private static function mask(string $email): string
    {
        [$name, $domain] = array_pad(explode('@', $email, 2), 2, '');
        $visible = mb_substr($name, 0, min(2, mb_strlen($name)));
        return $visible . str_repeat('*', max(3, mb_strlen($name) - 2)) . '@' . $domain;
    }

    private static function audit(string $action, ?string $email, $userId, string $userType, array $meta = []): void
    {
        if (!config('security.audit_log.enabled')) {
            return;
        }

        AuditLog::create([
            'user_type'  => $userType,
            'user_id'    => $userId,
            'email'      => $email,
            'action'     => $action,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'meta'       => $meta,
            'created_at' => now(),
        ]);
    }
}
