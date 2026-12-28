<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Uploads that hold personal documents (Aadhaar, PAN, marksheets, payment
 * screenshots...) live in public/storage folders. nginx sends requests for
 * those folders here (deploy/nginx/gahsc-perf.conf) instead of serving them.
 *
 * - Profile photos (any *profile* / *photo* column points at them) stay public:
 *   certificate verification and ID cards show them.
 * - Every other file there opens only for a signed-in admin, study centre or staff member.
 * The URL stays the same, so links in the panels keep working. The file itself is
 * sent by nginx (X-Accel-Redirect to the internal /protected-storage/ location).
 */
class ProtectedStorageController extends Controller
{
    /**
     * Upload folders that nginx hands to this controller instead of serving itself.
     * Keep this list and the regex in deploy/nginx/gahsc-perf.conf identical: this
     * one builds the route constraint (routes/web.php), that one does the routing,
     * and a folder missing from either is served straight off the disk to anyone
     * with the URL. membership and career-resumes were missing from both.
     */
    public const FOLDERS = ['studentdetails', 'old_student', 'old_student_new', 'institute_head_docs', 'wallet_screenshots', 'pledges', 'fellowship_docs', 'membership', 'career-resumes'];

    public function show(Request $request, string $path)
    {
        $path = str_replace('\\', '/', $path);
        abort_if($path === '' || str_contains($path, '..') || str_contains($path, "\0"), 404);
        $full = public_path('storage/' . $path);
        abort_unless(is_file($full), 404);

        $public = self::isProfilePhoto(basename($path));
        if (!$public && !self::signedInStaff()) {
            abort(403, 'This document is private. Please sign in to the admin, study centre or staff panel to open it.');
        }

        $headers = [
            'Content-Type' => self::mime($full),
            'Cache-Control' => $public ? 'public, max-age=2592000' : 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'X-Robots-Tag' => 'noindex',
        ];
        if (str_contains((string) $request->server('SERVER_SOFTWARE'), 'nginx')) {
            return response('', 200, $headers + ['X-Accel-Redirect' => '/protected-storage/' . implode('/', array_map('rawurlencode', explode('/', $path)))]);
        }

        return response()->file($full, $headers);
    }

    public static function signedInStaff(): bool
    {
        foreach (['admin', 'center', 'staff'] as $guard) {
            try {
                if (Auth::guard($guard)->check()) {
                    return true;
                }
            } catch (Throwable $e) {
                // guard not configured
            }
        }

        return false;
    }

    /** File names of every profile photo (cached 10 minutes; a new photo is private until then). */
    public static function isProfilePhoto(string $name): bool
    {
        if (!preg_match('/\.(jpe?g|png|webp|gif)$/i', $name)) {
            return false;
        }
        $key = 'protected-storage:photos:' . DB::connection()->getDatabaseName();
        $set = Cache::remember($key, 600, function () {
            $cols = DB::table('information_schema.columns')->where('table_schema', DB::connection()->getDatabaseName())
                ->whereIn('data_type', ['varchar', 'text', 'mediumtext', 'longtext'])
                ->where(fn ($w) => $w->where('column_name', 'like', '%profile%')->orWhere('column_name', 'like', '%photo%'))
                ->where('column_name', 'not like', '%document%')
                ->get(['table_name as t', 'column_name as c']);
            $names = [];
            foreach ($cols as $col) {
                try {
                    foreach (DB::table($col->t)->whereNotNull($col->c)->where($col->c, '!=', '')->distinct()->pluck($col->c) as $v) {
                        $b = basename(str_replace('\\', '/', (string) $v));
                        if ($b !== '' && preg_match('/\.(jpe?g|png|webp|gif)$/i', $b)) {
                            $names[$b] = 1;
                        }
                    }
                } catch (Throwable $e) {
                    // skip unreadable table / column
                }
            }

            return $names;
        });

        return isset($set[$name]);
    }

    private static function mime(string $full): string
    {
        return match (strtolower(pathinfo($full, PATHINFO_EXTENSION))) {
            'pdf' => 'application/pdf', 'jpg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif',
            default => 'application/octet-stream',
        };
    }
}
