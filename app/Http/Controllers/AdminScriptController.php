<?php

namespace App\Http\Controllers;

use App\Support\AdminScript;
use Illuminate\Http\Request;

class AdminScriptController extends Controller
{
    /** /admin/app-script?v=hash (no .js ending: nginx would add public static-file cache headers) — cached for a year when the hash matches; else not cached. */
    public function show(Request $request)
    {
        [$js, $hash] = AdminScript::compiled();
        $current = hash_equals($hash, (string) $request->query('v'));

        return response($js, 200, [
            'Content-Type' => 'application/javascript; charset=UTF-8',
            'Cache-Control' => $current ? 'private, max-age=31536000, immutable' : 'private, no-cache',
            'ETag' => '"' . $hash . '"',
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}
