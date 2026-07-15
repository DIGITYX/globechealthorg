<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
    }
}
