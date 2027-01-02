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

        // Point reading agents at /llms.txt (RFC 8288). Only on a public page:
        // an asset, a JSON endpoint or a panel page has no use for it, and a
        // header on every response is noise on the wire.
        //
        // Markdown counts as a public page too. This middleware is global, so on
        // the way out it runs AFTER the web group - by then MarkdownRepresentation
        // may already have swapped the body, and a text/html-only test would drop
        // the header from exactly the answer an agent is reading.
        $type = (string) $response->headers->get('Content-Type');
        $isHtml = str_contains($type, 'text/html');
        $isMarkdown = str_contains($type, 'text/markdown');
        if (!$response->headers->has('Link')
            && ($isHtml || $isMarkdown)
            && !$request->is('admin', 'admin/*', 'institute', 'institute/*', 'panel/*', 'platform', 'platform/*', 'api/*')) {
            $response->headers->set('Link', implode(', ', [
                '<' . url('llms.txt') . '>; rel="alternate"; type="text/plain"; title="llms.txt"',
                // The other representation of this very URL, so an agent (or a
                // browser coming the other way) does not have to guess it exists.
                $isMarkdown
                    ? '<' . $request->url() . '>; rel="alternate"; type="text/html"; title="HTML"'
                    : '<' . $request->url() . '>; rel="alternate"; type="text/markdown"; title="Markdown"',
            ]));
        }

        return $response;
    }
}
