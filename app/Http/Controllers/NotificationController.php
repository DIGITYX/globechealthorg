<?php

namespace App\Http\Controllers;

use App\Support\Notify;
use Illuminate\Http\Request;

/** The bell: unread count, latest items, mark as seen, and a full list page. */
class NotificationController extends Controller
{
    public function feed(Request $request)
    {
        $v = Notify::viewer();
        if (!$v) {
            return response()->json(['unread' => 0, 'items' => []], 401);
        }
        $out = ['unread' => Notify::unread($v)];
        if (!$request->boolean('count')) {
            $out['items'] = Notify::feed($v, 12)->map(fn ($i) => [
                'title' => $i['title'], 'body' => $i['body'], 'url' => $i['url'], 'icon' => preg_replace('/[^a-z0-9-]/', '', (string) $i['icon']),
                'ago' => $i['at']->tz('Asia/Kolkata')->diffForHumans(), 'unread' => $i['unread'],
            ])->all();
        }

        return response()->json($out)->header('Cache-Control', 'no-store');
    }

    public function seen()
    {
        $v = Notify::viewer();
        abort_unless($v, 401);
        Notify::markSeen($v);

        return response()->json(['ok' => true]);
    }

    public function index()
    {
        $v = Notify::viewer();
        if (!$v) {
            return redirect()->route('Studentlogin');
        }
        $items = Notify::feed($v, 60);
        Notify::markSeen($v);

        return view('notifications.index', ['items' => $items, 'isStudent' => (bool) $v['student']]);
    }
}
