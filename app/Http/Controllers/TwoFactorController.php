<?php

namespace App\Http\Controllers;

use App\Mail\LoginOtpMail;
use App\Models\AuditLog;
use App\Support\PanelSecurity;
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

    /** Called after the password was checked. Asks for the authenticator-app code, or emails a code. */
    public static function start(string $guard, Authenticatable $user, string $email): RedirectResponse
    {
        // A browser the user chose to trust (code entered there in the last 30 days): no second step.
        if (PanelSecurity::ready() && PanelSecurity::isTrusted($guard, $user)) {
            session()->regenerate();
            Auth::guard($guard)->login($user);

            return self::finish($guard, $user, $email, 'trusted_device', null);
        }

        if (PanelSecurity::totp($guard, $user->getAuthIdentifier())) {
            session()->regenerate();
            session([self::SESSION_KEY => [
                'guard' => $guard, 'user_id' => $user->getAuthIdentifier(), 'email' => $email, 'method' => 'app',
                'hash' => null, 'expires_at' => now()->addMinutes(self::ttl())->timestamp, 'attempts' => 0, 'sent_at' => 0,
            ]]);

            return redirect()->route('two-factor');
        }

        // Email codes switched off (TWO_FACTOR_EMAIL=false): this account has
        // no authenticator app, so there is no second step left to ask for.
        // Sign in on the password alone rather than emailing a code that the
        // mail server may not be able to deliver — a mailbox problem must
        // never take the panel down.
        if (!self::emailCodes()) {
            session()->regenerate();
            Auth::guard($guard)->login($user);

            return self::finish($guard, $user, $email, 'password_only', null);
        }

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
            'method'     => 'email',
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
            'method'      => $pending['method'] ?? 'email',
        ]);
    }

    public function verify(Request $request)
    {
        $pending = session(self::SESSION_KEY);
        if (!$pending) {
            return redirect()->route('Adminlogin')->with('failed', 'Your session has ended. Please log in again.');
        }

        $byApp = ($pending['method'] ?? 'email') === 'app';
        // Besides the normal code, a one-time help code from the administrator (ABCD-2345) is accepted.
        $request->validate(
            ['otp' => ['required', 'string', $byApp ? 'regex:/^(\d{6}|[A-Za-z0-9]{5}-?[A-Za-z0-9]{5}|[A-Za-z0-9]{4}-?[A-Za-z0-9]{4})$/' : 'regex:/^(\d{6}|[A-Za-z0-9]{4}-?[A-Za-z0-9]{4})$/']],
            ['otp.required' => 'Please enter the 6-digit code.', 'otp.regex' => $byApp ? 'Enter the 6-digit code from the app, a recovery code like abcde-12345, or a help code like ABCD-2345.' : 'Enter the 6-digit code from the email, or a help code like ABCD-2345 from the administrator.']
        );
        $otp = trim((string) $request->input('otp'));

        $guard = $pending['guard'];

        if (now()->timestamp > $pending['expires_at']) {
            session()->forget(self::SESSION_KEY);
            self::audit("$guard.login.failed", $pending['email'], null, $guard, ['reason' => 'otp_expired']);
            return redirect()->route(self::LOGIN[$guard])->with('failed', 'The code has expired. Please log in again.');
        }

        $isHelp = (bool) preg_match('/^[A-Za-z0-9]{4}-?[A-Za-z0-9]{4}$/', $otp) && !preg_match('/^\d{6}$/', $otp);
        if ($isHelp) {
            $used = PanelSecurity::ready() && PanelSecurity::useHelpCode($guard, $pending['user_id'], $otp) ? 'help' : null;
        } else {
            $used = $byApp ? PanelSecurity::checkCode($guard, $pending['user_id'], $otp) : (Hash::check($otp, (string) $pending['hash']) ? 'email' : null);
        }
        if ($used === null) {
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
        if ($request->boolean('remember_device') && PanelSecurity::ready()) {
            PanelSecurity::trustDevice($guard, $user);
        }
        $how = ['app' => 'authenticator_app', 'recovery' => 'recovery_code', 'help' => 'admin_help_code', 'email' => 'email'][$used] ?? $used;
        if ($used === 'recovery') {
            session()->flash('failed', 'You signed in with a recovery code. Each code works once; make new ones on the Security page if you are running low.');
        }

        return self::finish($guard, $user, $pending['email'], $how, $pending);
    }

    /** The user is signed in: note it and open their dashboard. */
    private static function finish(string $guard, Authenticatable $user, ?string $email, string $how, ?array $pending): RedirectResponse
    {
        session(['login_time' => now()]);
        self::audit("$guard.login.success", $email, $user->getAuthIdentifier(), $guard, [
            'guard'      => $guard,
            'two_factor' => $how,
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

        // With the authenticator app turned on there is no emailed code (a stolen mailbox must not be enough).
        if (($pending['method'] ?? 'email') === 'app') {
            return back()->with('failed', 'This account uses an authenticator app. Use a recovery code, or ask the administrator to turn the app off for you.');
        }
        // Email codes were switched off while this page was open.
        if (!self::emailCodes()) {
            return back()->with('failed', 'Emailed codes are switched off. Please sign in again.');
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
            'method'     => 'email',
        ]);
        session([self::SESSION_KEY => $pending]);

        if (!self::send($pending['email'], $code, $pending['guard'])) {
            return back()->with('failed', 'We could not send the code. Please try again in a few minutes.');
        }

        self::audit($pending['guard'] . '.login.otp_sent', $pending['email'], $pending['user_id'], $pending['guard'], ['resend' => true]);

        return back()->with('success', 'A new code has been sent to your email.');
    }

    /** May a login code be emailed at all? See config/security.php. */
    public static function emailCodes(): bool
    {
        return (bool) config('security.two_factor.email', true);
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
