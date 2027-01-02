<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Renewal routes removed from CSRF exception because they are normal
        // browser AJAX calls from the admin dashboard (not external webhooks).
        // The admin/center is authenticated and should send CSRF tokens.
        $middleware->validateCsrfTokens(except: [
            // Razorpay's server-to-server events: checked with the webhook signature instead.
            'razorpay/webhook',
        ]);

        // Browser security headers on every response (see App\Http\Middleware\SecurityHeaders).
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        // A reading agent that sends "Accept: text/markdown" gets the public page
        // as Markdown instead of 278 KB of markup. Web group only, and the
        // middleware itself leaves every panel and API path alone.
        $middleware->web(append: [\App\Http\Middleware\MarkdownRepresentation::class]);

        // Students: one signed-in device at a time (needs the session, so it runs in the web group).
        $middleware->web(append: [\App\Http\Middleware\EnforceStudentSingleDevice::class]);

        // SaaS: pick the institute from the web address before the session starts
        // (each institute has its own database, cookies and session folder).
        $middleware->web(prepend: [\App\Http\Middleware\IdentifyTenant::class]);
        $middleware->api(prepend: [\App\Http\Middleware\IdentifyTenant::class]);
        $middleware->web(append: [\App\Http\Middleware\EnforcePlanFeatures::class]);
        // Admin / centre / staff: sessions signed out from the Security page end here.
        $middleware->web(append: [\App\Http\Middleware\TrackPanelSessions::class]);

        $middleware->alias([
            'check.institute.expiry' => \App\Http\Middleware\CheckInstituteExpiry::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Mobile app API: errors are always JSON.
        $exceptions->shouldRenderJsonWhen(fn (Request $request) => $request->is('api/*') || $request->expectsJson());
        // SaaS: another institute's information page that its admin has not written yet
        // (thrown inside a view, so it can arrive wrapped): "being prepared", never logged.
        $notReady = function (\Throwable $e): ?\App\Exceptions\ContentNotReady {
            for ($x = $e; $x; $x = $x->getPrevious()) {
                if ($x instanceof \App\Exceptions\ContentNotReady) {
                    return $x;
                }
            }
            return null;
        };
        $exceptions->report(function (\Throwable $e) use ($notReady) {
            if ($notReady($e)) {
                return false;
            }
        });
        $exceptions->render(function (\Throwable $e, Request $request) use ($notReady) {
            $x = $notReady($e);
            return $x ? response()->view('platform.content-not-ready', ['label' => $x->label], 404) : null;
        });

        // SaaS plan limit (students / centres / staff): a clear message, not an error page.
        $exceptions->dontReport(\App\Exceptions\PlanLimitReached::class);
        $exceptions->render(function (\App\Exceptions\PlanLimitReached $e, Request $request) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['status' => 422, 'message' => $e->getMessage(), 'errors' => ['plan' => [$e->getMessage()]]], 422);
            }

            return back()->withInput($request->except(['password', 'password_confirmation']))->with('failed', $e->getMessage());
        });
        // A page left open past the session lifetime posted an old CSRF token and
        // the person got Laravel's bare "Page Expired" screen with nowhere to go.
        // Send them back to the form they were on, with a fresh token and a
        // message that says what happened.
        // Type-hinting TokenMismatchException here would never match: the
        // framework runs prepareException() before the render callbacks, which
        // has already wrapped it in an HttpException(419).
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, Request $request) {
            if ($e->getStatusCode() !== 419 && !($e->getPrevious() instanceof \Illuminate\Session\TokenMismatchException)) {
                return null;
            }

            $message = 'The page was open too long, so it was signed out for safety. Please try again.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 419,
                    'message' => $message,
                    'csrf' => csrf_token(),
                ], 419);
            }

            // The forms here name their fields admin-password, center-password
            // and so on, so an exact list would miss them and flash a password
            // into the session. Drop anything whose name looks like a secret.
            $secret = array_values(array_filter(
                array_keys($request->all()),
                fn ($key) => (bool) preg_match('/password|secret|token|otp|cvv|captcha/i', (string) $key)
            ));

            return redirect()
                ->back()
                ->withInput($request->except($secret))
                ->with('failed', $message)
                ->with('error', $message);
        });

        $exceptions->render(function (TooManyRequestsHttpException $e, Request $request) {
            if ($request->is('admin-verify')) {
                if (config('security.audit_log.enabled')) {
                    \App\Models\AuditLog::create([
                        'user_type'  => 'admin',
                        'user_id'    => null,
                        'email'      => $request->input('admin-email'),
                        'action'     => 'admin.login.failed',
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'meta'       => [
                            'attempted_email' => $request->input('admin-email'),
                            'reason'          => 'throttled',
                        ],
                        'created_at' => now(),
                    ]);
                }
                return redirect()->route('Adminlogin')->with('failed', 'Too many login attempts. Please wait a moment and try again.');
            }
            if ($request->is('center-verify')) {
                if (config('security.audit_log.enabled')) {
                    \App\Models\AuditLog::create([
                        'user_type'  => 'center',
                        'user_id'    => null,
                        'email'      => $request->input('center-email'),
                        'action'     => 'center.login.failed',
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'meta'       => [
                            'attempted_email' => $request->input('center-email'),
                            'reason'          => 'throttled',
                        ],
                        'created_at' => now(),
                    ]);
                }
                return redirect()->route('Centerlogin')->with('failed', 'Too many login attempts. Please wait a moment and try again.');
            }
        });
    })->create();
