<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * The admin dashboard's big script (resources/views/admindashboard/admin-js.blade.php, ~1.4 MB) is
 * served as its own file instead of inside every dashboard page. The browser keeps it (and its
 * compiled code) until the script changes: the URL carries a hash of the rendered script.
 *
 * The script holds nothing per user or session: the CSRF token is read from the page, and
 * database values come from window.gahscAdminData on the page.
 */
class AdminScript
{
    /** [js, hash] for this site (brand colours and URLs differ per tenant). */
    public static function compiled(): array
    {
        $view = resource_path('views/admindashboard/admin-js.blade.php');
        $key = 'admin-js:' . request()->getHost() . ':' . @filemtime($view) . ':' . @filemtime(base_path('routes/web.php')) . ':' . (brand_tenant()->id ?? 0);

        return Cache::remember($key, 600, function () {
            $html = view('admindashboard.admin-js')->render();
            $js = trim((string) preg_replace(['#^\s*<script>#', '#</script>\s*$#'], '', trim($html)));
            // Same squeeze the dashboard page gets (indentation and blank lines only), as when it was inline.
            $js = \App\Http\Middleware\CompactHtml::compact($js);

            return [$js, substr(sha1($js), 0, 16)];
        });
    }

    public static function url(): string
    {
        return route('admin-app-js', ['v' => self::compiled()[1]]);
    }
}
