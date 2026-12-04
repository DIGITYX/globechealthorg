<?php

namespace App\Providers;

use App\Models\AdminInfo;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request) {
            $key = Str::lower($request->input('email', $request->input('admin-email', $request->input('center-email', '')))).'|'.$request->ip();
            return Limit::perMinutes(
                config('security.login_rate_limit.decay_minutes', 1),
                config('security.login_rate_limit.max_attempts', 5)
            )->by($key);
        });

        // Panel security: record each admin / centre / staff sign-in (Security page, new-device alert).
        \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Login::class, fn ($e) => \App\Support\PanelSecurity::loggedIn($e->guard, $e->user));
        \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Logout::class, fn ($e) => \App\Support\PanelSecurity::loggedOut($e->guard));

        // SaaS plan limits: one place for every way a student, centre or staff login is created.
        $limited = [
            \App\Models\InstituteStudentPersonalDetails::class => 'students', \App\Models\OldStudentfromInstituteNew::class => 'students',
            \App\Models\OldStudentfromInstituteNew226::class => 'students', \App\Models\OnlineApplication::class => 'students',
            \App\Models\StudentPersonalDetails::class => 'students', \App\Models\OldStudentfromNew::class => 'students',
            \App\Models\OldStudentfromNew226::class => 'students', \App\Models\AddInstitute::class => 'centres',
            \App\Models\StaffMember::class => 'staff',
        ];
        foreach ($limited as $model => $key) {
            $model::creating(function ($row) use ($key) {
                // An approved online application is copied into the centre table: same student, no new seat.
                if ($row instanceof \App\Models\InstituteStudentPersonalDetails && $row->application_no
                    && \Illuminate\Support\Facades\DB::table('online_applications')->where('online_applicant_applicstion_no', $row->application_no)->exists()) {
                    return;
                }
                \App\Support\Tenancy\PlanLimits::assertCanAdd($key);
            });
        }

        // Admin info (address, phone, email, social links) for every view. Loaded when a
        // view renders, i.e. after the institute is chosen (SaaS), once per request; a
        // controller that passes its own 'adminInfo' keeps it.
        View::composer('*', function ($view) {
            if (array_key_exists('adminInfo', $view->getData())) {
                return;
            }
            static $loaded = false, $info = null;
            if (!$loaded) {
                try {
                    $info = AdminInfo::first();
                } catch (\Exception $e) {
                    $info = null;
                }
                $loaded = true;
            }
            $view->with('adminInfo', $info);
        });
    }
}
