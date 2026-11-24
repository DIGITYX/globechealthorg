<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds standard browser security headers to every response and hides the PHP version.
 * A header that is already set (by a controller or the web server) is left unchanged.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (function_exists('header_remove')) {
            header_remove('X-Powered-By');
        }
        $response->headers->remove('X-Powered-By');

        $headers = [
            // Other sites may not show our pages inside a frame (clickjacking).
            'X-Frame-Options' => 'SAMEORIGIN',
            // Browsers must trust the declared file type (no MIME sniffing).
            'X-Content-Type-Options' => 'nosniff',
            // Send only the site name, not full URLs, to other websites.
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            // Turn off device features the site never uses.
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
        ];

        // Always use HTTPS for one year (only when the site itself runs on HTTPS).
        if (str_starts_with((string) config('app.url'), 'https://')) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000';
        }

        foreach ($headers as $name => $value) {
            if (!$response->headers->has($name)) {
                $response->headers->set($name, $value);
            }
        }

        return $response;
    }
}
