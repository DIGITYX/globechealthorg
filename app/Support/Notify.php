<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

/**
 * In-app notifications (the bell) for students, staff and the admin.
 * Free: no outside service; pages ask for new items every minute.
 * Student emails queued in exam_mail_outbox (exams, classes, portal,
 * doubts) also appear here, so a student without email still sees them.
 */
class Notify
{
    private const OUTBOX_LINKS = ['class_' => 'online-class', 'portal_' => 'portal-activation', 'doubt_' => 'doubts', 'support_' => 'support', 'reeval_' => 'online-exam-results'];

    public static function student(string $source, string $enrollment, string $title, ?string $body = null, ?string $url = null, string $icon = 'bell'): void
    {
        self::add('student:' . $source . '|' . $enrollment, $title, $body, $url, $icon);
    }

    public static function staff(int $id, string $title, ?string $body = null, ?string $url = null, string $icon = 'bell'): void
    {
        self::add('staff:' . $id, $title, $body, $url, $icon);
    }

    /** Everyone with these staff roles (one row per role, shared). */
    public static function roles(array $roles, string $title, ?string $body = null, ?string $url = null, string $icon = 'bell'): void
    {
        foreach ($roles as $r) {
            self::add('role:' . $r, $title, $body, $url, $icon);
        }
    }

    public static function admin(string $title, ?string $body = null, ?string $url = null, string $icon = 'bell'): void
    {
        self::add('admin', $title, $body, $url, $icon);
    }

    private static function add(string $recipient, string $title, ?string $body, ?string $url, string $icon): void
    {
        try {
            DB::table('app_notifications')->insert([
                'recipient' => Str::limit($recipient, 140, ''), 'title' => Str::limit($title, 200, ''), 'body' => $body ? Str::limit($body, 500, '') : null,
                'url' => $url ? Str::limit($url, 500, '') : null, 'icon' => $icon, 'created_at' => now('UTC'),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }

    // ------------------------------------------------------------ reading

    /** Who is looking: ['viewer' => key, 'recipients' => [...], 'student' => [source, enr]|null] or null. */
    public static function viewer(): ?array
    {
        if (session('student_login') && session('student_type') && session('student_enrollment')) {
            $key = 'student:' . session('student_type') . '|' . session('student_enrollment');

            return ['viewer' => $key, 'recipients' => [$key], 'student' => [(string) session('student_type'), (string) session('student_enrollment')]];
        }
        $staff = Auth::guard('staff')->user();
        if ($staff && $staff->is_active) {
            return ['viewer' => 'staff:' . $staff->id, 'recipients' => ['staff:' . $staff->id, 'role:' . $staff->role], 'student' => null];
        }
        if (Auth::guard('admin')->check()) {
            return ['viewer' => 'admin', 'recipients' => ['admin'], 'student' => null];
        }

        return null;
    }

    /** Latest items, newest first: [title, body, url, icon, at (Carbon UTC), unread]. */
    public static function feed(array $v, int $limit = 15): Collection
    {
        $seen = self::seenAt($v['viewer']);
        $items = DB::table('app_notifications')->whereIn('recipient', $v['recipients'])->orderByDesc('id')->limit($limit)->get()
            ->map(fn ($n) => ['title' => $n->title, 'body' => $n->body, 'url' => $n->url, 'icon' => $n->icon ?: 'bell', 'at' => Carbon::parse($n->created_at, 'UTC')]);
        if ($v['student']) {
            $mails = DB::table('exam_mail_outbox')->where('student_source', $v['student'][0])->where('enrollment_no', $v['student'][1])
                ->where('recipient_type', 'student')->whereNotIn('status', ['skipped'])->orderByDesc('id')->limit($limit)->get(['kind', 'subject', 'payload', 'created_at']);
            $items = $items->concat($mails->map(fn ($m) => [
                'title' => $m->subject, 'body' => null, 'url' => self::outboxUrl($m), 'icon' => self::outboxIcon($m->kind),
                'at' => Carbon::parse($m->created_at, config('app.timezone'))->utc(),
            ]));
        }

        return $items->sortByDesc(fn ($i) => $i['at']->getTimestamp())->take($limit)->values()
            ->map(fn ($i) => $i + ['unread' => $seen === null || $i['at']->gt($seen)]);
    }

    public static function unread(array $v): int
    {
        $seen = self::seenAt($v['viewer']) ?? Carbon::create(2000, 1, 1, 0, 0, 0, 'UTC');
        $n = DB::table('app_notifications')->whereIn('recipient', $v['recipients'])->where('created_at', '>', $seen)->count();
        if ($v['student']) {
            $n += DB::table('exam_mail_outbox')->where('student_source', $v['student'][0])->where('enrollment_no', $v['student'][1])
                ->where('recipient_type', 'student')->whereNotIn('status', ['skipped'])->where('created_at', '>', $seen->copy()->tz(config('app.timezone')))->count();
        }

        return $n;
    }

    public static function markSeen(array $v): void
    {
        DB::table('notification_marks')->updateOrInsert(['viewer' => $v['viewer']], ['seen_at' => now('UTC')]);
    }

    private static function seenAt(string $viewer): ?Carbon
    {
        $s = DB::table('notification_marks')->where('viewer', $viewer)->value('seen_at');

        return $s ? Carbon::parse($s, 'UTC') : null;
    }

    private static function outboxUrl(object $m): string
    {
        $p = json_decode((string) $m->payload, true) ?: [];
        if (!empty($p['link']) && str_starts_with((string) $p['link'], rtrim((string) config('app.url'), '/'))) {
            return $p['link'];
        }
        foreach (self::OUTBOX_LINKS as $prefix => $route) {
            if (str_starts_with($m->kind, $prefix)) {
                return route($route);
            }
        }

        return route('online-exam');
    }

    private static function outboxIcon(string $kind): string
    {
        return match (true) {
            str_starts_with($kind, 'class_') => 'camera-video',
            str_starts_with($kind, 'portal_') => 'unlock',
            str_starts_with($kind, 'doubt_') => 'chat-left-text',
            str_starts_with($kind, 'support_') => 'life-preserver',
            str_starts_with($kind, 'reeval_') => 'arrow-repeat',
            $kind === 'result' => 'award',
            default => 'laptop',
        };
    }
}
