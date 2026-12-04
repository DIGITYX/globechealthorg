<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Support\ExamActor;
use App\Support\ExamMailer;
use App\Support\Helpdesk;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Help & support tickets.
 *   Students (/support) and study centres (/institute/support, inside the centre
 *   dashboard) write to the office, follow the answers, reply, mark resolved and rate.
 *   The admin and the staff of that area (/support-desk, inside the admin dashboard
 *   and the staff portal) answer, add private notes, assign and resolve.
 * Academic questions are not tickets: they go to Doubts.
 */
class SupportController extends Controller
{
    public function __construct(private ExamModeService $students)
    {
    }

    // ================================================================ students and centres

    public function index(Request $request)
    {
        $me = $this->requester($request);
        if (!$me) {
            return $this->signIn($request);
        }
        $tickets = DB::table('support_tickets')->where('requester_type', $me['type'])->where('requester_key', $me['key'])
            ->orderByRaw("FIELD(status, 'replied', 'open', 'resolved')")->orderByDesc('last_activity_at')->limit(100)->get();

        return view('support.' . $me['type'] . '.index', ['me' => $me, 'tickets' => $tickets, 'categories' => Helpdesk::choices($me['type']),
            'picked' => array_key_exists((string) $request->query('category'), Helpdesk::CATEGORIES) ? $request->query('category') : null] + $this->shared());
    }

    public function store(Request $request)
    {
        $me = $this->requester($request);
        abort_unless($me, 403);
        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys(Helpdesk::choices($me['type'])))],
            'subject' => 'required|string|min:5|max:200', 'body' => 'required|string|min:10|max:5000', 'file' => Helpdesk::FILE_RULE,
            'urgent' => 'nullable|boolean',
        ], ['subject.min' => 'Write a short title (at least 5 letters).', 'body.min' => 'Explain the problem a little more (at least 10 letters).']);
        $open = DB::table('support_tickets')->where('requester_type', $me['type'])->where('requester_key', $me['key'])->where('status', '!=', 'resolved')->count();
        if ($open >= 10) {
            return back()->withInput()->with('failed', 'You already have 10 open requests. Please wait for them to be answered first.');
        }
        $priority = $data['category'] === 'grievance' ? 'high' : ($request->boolean('urgent') ? 'high' : 'normal');
        $id = DB::transaction(function () use ($me, $data, $priority, $request) {
            $id = DB::table('support_tickets')->insertGetId([
                'requester_type' => $me['type'], 'requester_key' => $me['key'], 'requester_name' => $me['name'] ?: null, 'requester_email' => $me['email'],
                'institute_name' => $me['institute'] ?: null, 'category' => $data['category'], 'subject' => trim($data['subject']), 'status' => 'open',
                'priority' => $priority, 'due_at' => Helpdesk::dueAt($data['category'], $priority), 'last_activity_at' => now('UTC'),
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $this->addMessage($id, $me['type'], null, $me['name'], $data['body'], false, $request);

            return $id;
        });
        $this->tellOffice((object) ['id' => $id, 'category' => $data['category'], 'assigned_type' => null, 'assigned_id' => null],
            'New help request ' . Helpdesk::ref($id) . ': ' . $data['subject'], ($me['name'] ?: $me['key']) . ' · ' . Helpdesk::label($data['category']));

        return redirect()->route($this->route($me, 'show'), $id)->with('success', 'Your request ' . Helpdesk::ref($id) . ' was sent to the office. You will get an email when it is answered.');
    }

    public function show(Request $request, int $id)
    {
        $me = $this->requester($request);
        if (!$me) {
            return $this->signIn($request);
        }
        $t = $this->own($id, $me);
        $messages = DB::table('support_messages')->where('ticket_id', $id)->where('internal', false)->orderBy('id')->get();

        return view('support.' . $me['type'] . '.show', compact('me', 't', 'messages') + $this->shared());
    }

    public function reply(Request $request, int $id)
    {
        $me = $this->requester($request);
        abort_unless($me, 403);
        $t = $this->own($id, $me);
        $data = $request->validate(['body' => 'required|string|min:2|max:5000', 'file' => Helpdesk::FILE_RULE]);
        $this->addMessage($id, $me['type'], null, $me['name'], $data['body'], false, $request);
        DB::table('support_tickets')->where('id', $id)->update(['status' => 'open', 'resolved_at' => null, 'last_activity_at' => now('UTC'), 'updated_at' => now()]);
        $this->tellOffice($t, ($t->status === 'resolved' ? 'Opened again: ' : 'Reply on ') . Helpdesk::ref($id) . ': ' . $t->subject, $me['name'] ?: $me['key']);

        return back()->with('success', $t->status === 'resolved' ? 'Your request is open again. The office will answer.' : 'Reply sent.');
    }

    public function resolve(Request $request, int $id)
    {
        $me = $this->requester($request);
        abort_unless($me, 403);
        $this->own($id, $me);
        $data = $request->validate(['rating' => 'nullable|integer|min:1|max:5', 'rating_note' => 'nullable|string|max:300']);
        DB::table('support_tickets')->where('id', $id)->update(['status' => 'resolved', 'resolved_at' => now('UTC'), 'rating' => $data['rating'] ?? null,
            'rating_note' => ($data['rating_note'] ?? null) ?: null, 'updated_at' => now()]);

        return back()->with('success', 'Thank you! The request is marked resolved.');
    }

    // ================================================================ office (help desk)

    public function desk(Request $request)
    {
        $actor = $this->deskActor();
        $f = [
            'status' => in_array($request->query('status'), ['open', 'replied', 'resolved', 'all', 'overdue'], true) ? $request->query('status') : 'open',
            'category' => array_key_exists((string) $request->query('category'), Helpdesk::CATEGORIES) ? $request->query('category') : '',
            'q' => trim((string) $request->query('q', '')), 'mine' => $request->boolean('mine'),
        ];
        $base = $this->visible($actor)
            ->when($f['category'] !== '', fn ($x) => $x->where('category', $f['category']))
            ->when($f['mine'], fn ($x) => $x->where('assigned_type', $actor['type'])->where('assigned_id', $actor['id']))
            ->when($f['q'] !== '', function ($x) use ($f) {
                $q = $f['q'];
                $id = preg_match('/^(HD-?)?0*(\d+)$/i', $q, $m) ? (int) $m[2] : 0;
                $x->where(fn ($w) => $w->where('subject', 'like', "%$q%")->orWhere('requester_name', 'like', "%$q%")->orWhere('requester_key', 'like', "%$q%")
                    ->orWhere('institute_name', 'like', "%$q%")->when($id, fn ($ww) => $ww->orWhere('id', $id)));
            });
        $counts = (clone $base)->select('status', DB::raw('COUNT(*) n'))->groupBy('status')->pluck('n', 'status');
        $overdue = (clone $base)->where('status', 'open')->where('due_at', '<', now('UTC'))->count();
        $tickets = (clone $base)
            ->when($f['status'] === 'overdue', fn ($x) => $x->where('status', 'open')->where('due_at', '<', now('UTC')))
            ->when(!in_array($f['status'], ['all', 'overdue'], true), fn ($x) => $x->where('status', $f['status']))
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'normal')")
            ->orderBy($f['status'] === 'resolved' ? 'updated_at' : 'due_at', $f['status'] === 'resolved' ? 'desc' : 'asc')
            ->paginate(30)->withQueryString();
        $rated = (clone $base)->whereNotNull('rating');
        $stats = ['avg' => round((float) (clone $rated)->avg('rating'), 1), 'rated' => (clone $rated)->count()];

        return view('support.desk.index', compact('actor', 'tickets', 'counts', 'overdue', 'f', 'stats') + $this->shared()
            + ['categories' => collect(Helpdesk::CATEGORIES)->only(Helpdesk::categoriesFor($actor) ?? array_keys(Helpdesk::CATEGORIES))->map(fn ($c) => $c[0])->all()]);
    }

    public function deskShow(int $id)
    {
        $actor = $this->deskActor();
        $t = $this->deskTicket($id, $actor);
        $messages = DB::table('support_messages')->where('ticket_id', $id)->orderBy('id')->get();
        $others = DB::table('support_tickets')->where('requester_type', $t->requester_type)->where('requester_key', $t->requester_key)->where('id', '!=', $id)
            ->orderByDesc('id')->limit(5)->get(['id', 'subject', 'status', 'created_at']);
        $staff = $actor['type'] === 'admin'
            ? DB::table('staff_members')->where('is_active', 1)->whereIn('role', Helpdesk::staffRoles())->orderBy('name')->get(['id', 'name', 'role'])
            : collect();

        return view('support.desk.show', compact('actor', 't', 'messages', 'others', 'staff') + $this->shared());
    }

    public function deskReply(Request $request, int $id)
    {
        $actor = $this->deskActor();
        $t = $this->deskTicket($id, $actor);
        $data = $request->validate(['body' => 'required|string|min:2|max:8000', 'file' => Helpdesk::FILE_RULE, 'internal' => 'nullable|boolean', 'resolve' => 'nullable|boolean']);
        $internal = $request->boolean('internal');
        $this->addMessage($id, $actor['type'], $actor['id'], $actor['name'], $data['body'], $internal, $request);
        $upd = ['last_activity_at' => now('UTC'), 'updated_at' => now()];
        if (!$internal) {
            $resolve = $request->boolean('resolve');
            $upd += ['status' => $resolve ? 'resolved' : 'replied', 'resolved_at' => $resolve ? now('UTC') : null, 'first_reply_at' => $t->first_reply_at ?: now('UTC')];
            if (!$t->assigned_id) {
                $upd += ['assigned_type' => $actor['type'], 'assigned_id' => $actor['id'], 'assigned_name' => $actor['name']];
            }
        }
        DB::table('support_tickets')->where('id', $id)->update($upd);
        ExamActor::audit($internal ? 'support.note' : 'support.replied', 'ticket:' . $id, ['resolved' => !$internal && $request->boolean('resolve')]);
        if (!$internal) {
            $this->tellRequester($t, $actor['name'], $data['body'], $request->boolean('resolve'));
        }

        return redirect()->route('support-desk-show', $id)->with('success', $internal ? 'Private note saved (the requester does not see it).' : 'Answer sent to ' . ($t->requester_name ?: 'the requester') . '.');
    }

    /** Assign, change category / priority, resolve or open again. */
    public function deskUpdate(Request $request, int $id)
    {
        $actor = $this->deskActor();
        $t = $this->deskTicket($id, $actor);
        $data = $request->validate([
            'assign' => 'nullable|string|max:20', 'category' => ['nullable', Rule::in(array_keys(Helpdesk::CATEGORIES))],
            'priority' => ['nullable', Rule::in(array_keys(Helpdesk::PRIORITIES))], 'status' => ['nullable', Rule::in(array_keys(Helpdesk::STATUSES))],
        ]);
        $upd = [];
        if (($data['assign'] ?? '') !== '') {
            if ($data['assign'] === 'me') {
                $upd += ['assigned_type' => $actor['type'], 'assigned_id' => $actor['id'], 'assigned_name' => $actor['name']];
            } elseif ($data['assign'] === 'none') {
                abort_unless($actor['type'] === 'admin', 403);
                $upd += ['assigned_type' => null, 'assigned_id' => null, 'assigned_name' => null];
            } else {
                abort_unless($actor['type'] === 'admin' && ctype_digit($data['assign']), 403);
                $s = DB::table('staff_members')->where('id', (int) $data['assign'])->where('is_active', 1)->whereIn('role', Helpdesk::staffRoles())->first();
                abort_unless($s, 422, 'That staff member cannot take help requests.');
                $upd += ['assigned_type' => 'staff', 'assigned_id' => $s->id, 'assigned_name' => $s->name];
                Notify::staff((int) $s->id, 'Help request assigned to you: ' . Helpdesk::ref($id), $t->subject, route('support-desk-show', $id), 'life-preserver');
            }
        }
        if (!empty($data['category']) && $data['category'] !== $t->category) {
            abort_unless($actor['type'] === 'admin', 403, 'Only the admin can move a request to another area.');
            $upd['category'] = $data['category'];
        }
        if (!empty($data['priority']) && $data['priority'] !== $t->priority) {
            $upd += ['priority' => $data['priority'], 'due_at' => $t->first_reply_at ? $t->due_at : Helpdesk::dueAt($upd['category'] ?? $t->category, $data['priority'])];
        }
        if (!empty($data['status']) && $data['status'] !== $t->status) {
            $upd += ['status' => $data['status'], 'resolved_at' => $data['status'] === 'resolved' ? now('UTC') : null];
        }
        if ($upd) {
            DB::table('support_tickets')->where('id', $id)->update($upd + ['updated_at' => now()]);
            ExamActor::audit('support.updated', 'ticket:' . $id, array_intersect_key($upd, array_flip(['assigned_name', 'category', 'priority', 'status'])));
        }

        return redirect()->route('support-desk-show', $id)->with('success', $upd ? 'Saved.' : 'Nothing changed.');
    }

    public static function openCount(): int
    {
        $actor = Helpdesk::deskActor();

        return $actor ? (new self(app(ExamModeService::class)))->visible($actor)->where('status', 'open')->count() : 0;
    }

    // ================================================================ shared

    /** Attachment: the requester who owns the ticket, or an office user who may see it. Private notes' files: office only. */
    public function file(Request $request, int $messageId)
    {
        $m = DB::table('support_messages')->where('id', $messageId)->first();
        abort_unless($m && $m->file_path, 404);
        $t = DB::table('support_tickets')->where('id', $m->ticket_id)->first();
        abort_unless($t, 404);
        $actor = Helpdesk::deskActor();
        if (!($actor && Helpdesk::canSee($actor, $t))) {
            $me = $this->requesterOfType($t->requester_type);
            abort_unless($me && !$m->internal && $me['key'] === $t->requester_key, 403);
        }
        abort_unless(Storage::disk('local')->exists($m->file_path), 404);

        return response()->file(Storage::disk('local')->path($m->file_path), [
            'Content-Disposition' => 'inline; filename="' . (Str::slug(pathinfo((string) $m->file_name, PATHINFO_FILENAME)) ?: 'attachment') . '.' . pathinfo($m->file_path, PATHINFO_EXTENSION) . '"',
            'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, max-age=300',
        ]);
    }

    private function shared(): array
    {
        return ['statuses' => Helpdesk::STATUSES, 'priorities' => Helpdesk::PRIORITIES];
    }

    /** Student or centre, chosen by the route (defaults 'as'). */
    private function requester(Request $request): ?array
    {
        return $this->requesterOfType($request->route('as') === 'centre' ? 'centre' : 'student');
    }

    private function requesterOfType(string $type): ?array
    {
        if ($type === 'centre') {
            $c = Auth::guard('center')->user();

            return $c ? ['type' => 'centre', 'key' => (string) $c->getAuthIdentifier(), 'name' => (string) $c->institute_name, 'institute' => (string) $c->institute_name,
                'email' => filter_var(trim((string) $c->institute_email), FILTER_VALIDATE_EMAIL) ?: null] : null;
        }
        if (!session('student_login') || !session('student_enrollment') || !session('student_type')) {
            return null;
        }
        [$src, $enr] = [(string) session('student_type'), (string) session('student_enrollment')];
        $profile = $this->students->profile($src, $enr) ?? [];
        $contact = $this->students->contact($src, $enr) ?? [];

        return ['type' => 'student', 'key' => $src . '|' . $enr, 'source' => $src, 'enrollment_no' => $enr, 'name' => (string) session('student_name'),
            'institute' => (string) ($profile['institute'] ?? ''), 'email' => filter_var(trim((string) ($contact['email'] ?? '')), FILTER_VALIDATE_EMAIL) ?: null];
    }

    private function signIn(Request $request)
    {
        if ($request->route('as') === 'centre') {
            return redirect()->route('Centerlogin');
        }
        session(['student_return' => $request->fullUrl()]);

        return redirect()->route('Studentlogin')->with('failed', 'Please sign in to the student portal to ask the office for help.');
    }

    private function route(array $me, string $name): string
    {
        return ($me['type'] === 'centre' ? 'center-support' : 'support') . '-' . $name;
    }

    private function own(int $id, array $me): object
    {
        $t = DB::table('support_tickets')->where('id', $id)->where('requester_type', $me['type'])->where('requester_key', $me['key'])->first();
        abort_unless($t, 404);

        return $t;
    }

    private function deskActor(): array
    {
        $a = Helpdesk::deskActor();
        abort_unless($a, 403, 'Only the admin and office staff can open the help desk.');

        return $a;
    }

    private function visible(array $actor)
    {
        $q = DB::table('support_tickets');
        $cats = Helpdesk::categoriesFor($actor);
        if ($cats !== null) {
            $q->where(fn ($w) => $w->where(fn ($x) => $x->whereIn('category', $cats)->where('category', '!=', 'grievance'))
                ->orWhere(fn ($x) => $x->where('assigned_type', 'staff')->where('assigned_id', $actor['id'])));
        }

        return $q;
    }

    private function deskTicket(int $id, array $actor): object
    {
        $t = DB::table('support_tickets')->where('id', $id)->first();
        abort_unless($t, 404);
        abort_unless(Helpdesk::canSee($actor, $t), 403, 'This request belongs to another area.');

        return $t;
    }

    private function addMessage(int $ticketId, string $type, ?int $authorId, ?string $name, string $body, bool $internal, Request $request): void
    {
        $path = $fileName = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('support/' . $ticketId, 'local');
            $fileName = Str::limit($request->file('file')->getClientOriginalName(), 180, '');
        }
        DB::table('support_messages')->insert([
            'ticket_id' => $ticketId, 'author_type' => $type, 'author_id' => $authorId, 'author_name' => $name ? trim($name) : null,
            'body' => trim($body), 'internal' => $internal, 'file_path' => $path, 'file_name' => $fileName, 'created_at' => now('UTC'),
        ]);
    }

    /** Bell notification for whoever handles the ticket (grievances: the admin only). */
    private function tellOffice(object $t, string $title, string $body): void
    {
        $url = route('support-desk-show', $t->id);
        if ($t->assigned_type === 'staff' && $t->assigned_id) {
            Notify::staff((int) $t->assigned_id, $title, $body, $url, 'life-preserver');
        } elseif ($t->category !== 'grievance' && ($roles = Helpdesk::CATEGORIES[$t->category][2] ?? [])) {
            Notify::roles($roles, $title, $body, $url, 'life-preserver');
        }
        Notify::admin($title, $body, $url, 'life-preserver');
    }

    /** Email (queued, free mail of the site) to the student or centre; students also see it under the bell. */
    private function tellRequester(object $t, string $by, string $body, bool $resolved): void
    {
        try {
            $student = $t->requester_type === 'student' ? explode('|', $t->requester_key, 2) : [null, null];
            $email = $t->requester_email ?: ($student[0] ? (filter_var(trim((string) ($this->students->contact($student[0], $student[1])['email'] ?? '')), FILTER_VALIDATE_EMAIL) ?: null) : null);
            $link = $t->requester_type === 'centre' ? route('center-dashboard') . '#open=' . rawurlencode(parse_url(route('center-support-show', $t->id), PHP_URL_PATH)) : route('support-show', $t->id);
            DB::table('exam_mail_outbox')->insertOrIgnore([
                'kind' => 'support_reply', 'recipient_type' => $t->requester_type === 'centre' ? 'centre' : 'student',
                'student_source' => $student[0], 'enrollment_no' => $student[1], 'to_email' => $email, 'to_name' => $t->requester_name,
                'subject' => Str::limit(($resolved ? 'Resolved: ' : 'Answer to your request ') . Helpdesk::ref($t->id) . ' — ' . $t->subject, 250, ''),
                'payload' => json_encode(['ref' => Helpdesk::ref($t->id), 'title' => $t->subject, 'by' => $by, 'excerpt' => Str::limit($body, 600), 'link' => $link, 'resolved' => $resolved]),
                'status' => $email ? 'queued' : 'no_email', 'dedupe_key' => 'support|' . $t->id . '|' . Str::random(12), 'created_at' => now(), 'updated_at' => now(),
            ]);
            if ($email) {
                ExamMailer::kick();
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
