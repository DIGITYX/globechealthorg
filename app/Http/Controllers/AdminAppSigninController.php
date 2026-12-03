<?php

namespace App\Http\Controllers;

use App\Support\ApiToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Admin: students signed in on the mobile app; sign one out (revoke the app token). */
class AdminAppSigninController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $tokens = DB::table('api_tokens')->whereNull('revoked_at')->where('expires_at', '>', now('UTC'))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('enrollment_no', $q)->orWhere('name', 'like', '%' . addcslashes($q, '%_\\') . '%')))
            ->orderByDesc('last_used_at')->orderByDesc('id')->paginate(50)->withQueryString();

        return view('admindashboard.app-signins.index', ['tokens' => $tokens, 'q' => $q,
            'total' => DB::table('api_tokens')->whereNull('revoked_at')->where('expires_at', '>', now('UTC'))->count()]);
    }

    public function revoke(int $id)
    {
        $row = DB::table('api_tokens')->where('id', $id)->first();
        abort_unless($row, 404);
        ApiToken::revoke($row->id, 'admin');

        return back()->with('success', 'Signed ' . ($row->name ?: $row->enrollment_no) . ' out of the mobile app.');
    }
}
