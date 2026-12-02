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
