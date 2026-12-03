<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LmsLearnController;
use App\Http\Controllers\LmsManageController;
use App\Http\Controllers\OnlineClassController;
use App\Http\Controllers\StudentClassController;
use App\Services\ExamModeService;
use App\Services\FeeService;
use App\Support\ApiToken;
use App\Support\Notify;
use App\Support\PortalAccess;
use App\Support\StudentLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Student API v1 for the mobile app. Sign-in is the same as the website
 * (enrollment no. + email + date of birth + mobile). Times are ISO-8601 UTC.
 */
class StudentApiController extends Controller
{
    public function __construct(private ExamModeService $students)
    {
    }

    // ---- Sign in / out -------------------------------------------------

    public function login(Request $request)
    {
        $v = $request->validate([
            'enrollment_no' => 'required|string|max:100',
            'email' => 'required|email|max:200',
            'dob' => 'required|date_format:Y-m-d',
            'mobile' => 'required|digits:10',
            'device_name' => 'nullable|string|max:80',
        ]);
        // No captcha in the app: at most 5 wrong tries per enrollment no. in 15 minutes (plus the per-IP route limit).
        $key = 'api-login:' . strtolower(trim($v['enrollment_no']));
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json(['message' => 'Too many sign-in attempts. Please try again in ' . ceil(RateLimiter::availableIn($key) / 60) . ' minutes.', 'code' => 'throttled'], 429);
        }
        $found = StudentLogin::find(trim($v['enrollment_no']), $v['email'], $v['dob'], $v['mobile']);
        if (!$found) {
            RateLimiter::hit($key, 900);
            return response()->json(['message' => 'No student found with these details. Please check your enrollment number, email, date of birth and mobile number.', 'code' => 'not_found'], 422);
        }
        RateLimiter::clear($key);
        [$token, $expires] = ApiToken::issue($found['source'], $found['enrollment_no'], $found['name'], (string) $request->userAgent(), $request->ip(), $v['device_name'] ?? null);

        return response()->json([
            'token' => $token, 'token_type' => 'Bearer', 'expires_at' => $expires->toIso8601ZuluString(),
            'student' => $this->profile(['source' => $found['source'], 'enrollment_no' => $found['enrollment_no'], 'name' => $found['name']]),
        ]);
    }

    public function logout(Request $request)
    {
        $s = $request->attributes->get('student');
        ApiToken::revoke($s['token_id'], 'logout');
        DB::table('student_devices')->where('student_key', \App\Support\StudentDevice::key($s['source'], $s['enrollment_no']))
            ->where('token', DB::table('api_tokens')->where('id', $s['token_id'])->value('device_token'))->delete();

        return response()->json(['message' => 'Signed out.']);
    }

    public function me(Request $request)
    {
        return response()->json(['student' => $this->profile($request->attributes->get('student'))]);
    }

    // ---- My Learning (LMS) ----------------------------------------------

    public function learn(Request $request)
    {
        $s = $this->student($request);
        $courses = LmsLearnController::courses($s)->map(fn ($c) => [
            'id' => $c['id'], 'title' => $c['title'], 'summary' => $c['summary'], 'course_name' => $c['course_name'],
            'progress' => LmsLearnController::stats($c['id'], $s),
        ])->values();

        return response()->json(['courses' => $courses]);
    }

    public function learnCourse(Request $request, int $id)
    {
        $s = $this->student($request);
        $course = LmsLearnController::courses($s)->firstWhere('id', $id);
        abort_unless($course, 404);
        $modules = DB::table('lms_modules')->where('lms_course_id', $id)->orderBy('position')->orderBy('id')->get();
        $lessons = LmsLearnController::visibleLessons($modules->pluck('id'))->groupBy('lms_module_id');
        $done = LmsLearnController::doneIds($lessons->flatten()->pluck('id'), $s);

        return response()->json([
            'course' => ['id' => $course['id'], 'title' => $course['title'], 'summary' => $course['summary'], 'course_name' => $course['course_name'],
                'progress' => LmsLearnController::stats($id, $s)],
            'modules' => $modules->map(fn ($m) => [
                'id' => $m->id, 'title' => $m->title, 'term' => $m->term, 'subject_code' => $m->subject_code,
                'lessons' => ($lessons[$m->id] ?? collect())->map(fn ($l) => [
                    'id' => $l->id, 'title' => $l->title, 'type' => $l->type, 'duration_min' => $l->duration_min, 'completed' => isset($done[$l->id]),
                ])->values(),
            ])->filter(fn ($m) => $m['lessons']->isNotEmpty())->values(),
        ]);
    }

    public function lesson(Request $request, int $id, int $lessonId)
    {
        $s = $this->student($request);
        abort_unless(LmsLearnController::courses($s)->firstWhere('id', $id), 404);
        $l = LmsLearnController::lessonOf($id, $lessonId);
        LmsLearnController::touch($l->id, $s, false);
        $done = LmsLearnController::doneIds([$l->id], $s);

        $out = ['id' => $l->id, 'title' => $l->title, 'type' => $l->type, 'duration_min' => $l->duration_min, 'completed' => isset($done[$l->id])];
        $out += match ($l->type) {
            'text' => ['body_html' => $l->body],
            'video' => ['youtube_id' => $l->youtube_id, 'body_html' => $l->body],
            'link' => ['url' => $l->url, 'body_html' => $l->body],
            'pdf' => ['pdf_url' => url('api/v1/learn/' . $id . '/lessons/' . $l->id . '/pdf'), 'body_html' => $l->body],
            // Quizzes and assignments are done on the website for now.
            default => ['body_html' => $l->body, 'web_url' => route('learn-lesson', [$id, $l->id])],
        };

        return response()->json(['lesson' => $out]);
    }

    public function lessonPdf(Request $request, int $id, int $lessonId)
    {
        $s = $this->student($request);
        abort_unless(LmsLearnController::courses($s)->firstWhere('id', $id), 404);
        $l = LmsLearnController::lessonOf($id, $lessonId);
        abort_unless($l->type === 'pdf', 404);

        return LmsManageController::streamPdf($l);
    }

    public function complete(Request $request, int $id, int $lessonId)
    {
        $s = $this->student($request);
        abort_unless(LmsLearnController::courses($s)->firstWhere('id', $id), 404);
        $l = LmsLearnController::lessonOf($id, $lessonId);
        if (in_array($l->type, ['quiz', 'assignment'], true)) {
            return response()->json(['message' => 'This lesson is completed by passing the quiz or submitting the assignment.', 'code' => 'not_manual'], 409);
        }
        if ($request->boolean('undo')) {
            LmsLearnController::touch($l->id, $s, false);
            DB::table('lms_progress')->where('lms_lesson_id', $l->id)->where('student_source', $s['source'])->where('enrollment_no', $s['enrollment_no'])->update(['completed_at' => null]);
        } else {
            LmsLearnController::touch($l->id, $s, true);
        }

        return response()->json(['completed' => !$request->boolean('undo'), 'progress' => LmsLearnController::stats($id, $s)]);
    }

    // ---- Online classes -------------------------------------------------

    public function classes(Request $request)
    {
        $s = $this->student($request);
        $now = now('UTC');
        $rows = StudentClassController::mine($s)->get();
        $attended = DB::table('online_class_attendance')->where('student_source', $s['source'])->where('enrollment_no', $s['enrollment_no'])
            ->whereIn('class_id', $rows->pluck('id'))->pluck('class_id')->flip();
        $materials = DB::table('online_class_materials')->whereIn('class_id', $rows->pluck('id'))->orderBy('id')->get()->groupBy('class_id');

        $classes = $rows->map(function ($c) use ($now, $attended, $materials) {
            $start = Carbon::parse($c->starts_at, 'UTC');
            $end = $start->copy()->addMinutes($c->duration_min);
            $state = $c->status === 'cancelled' ? 'cancelled' : ($now->gt($end) ? 'ended' : ($now->gte($start->copy()->subMinutes(StudentClassController::JOIN_EARLY_MIN)) ? 'open' : 'later'));

            return [
                'id' => $c->id, 'title' => $c->title, 'subject' => $c->subject, 'teacher' => $c->teacher_name,
                'starts_at' => $start->toIso8601ZuluString(), 'ends_at' => $end->toIso8601ZuluString(), 'duration_min' => (int) $c->duration_min,
                'state' => $state, 'attended' => isset($attended[$c->id]),
                'can_join' => $state === 'open',
                'materials' => ($materials[$c->id] ?? collect())->map(fn ($m) => ['id' => $m->id, 'title' => $m->title, 'kind' => $m->file_path ? 'file' : 'link'])->values(),
            ];
        });

        return response()->json(['timezone' => OnlineClassController::TZ, 'classes' => $classes->sortBy('starts_at')->values()]);
    }

    /** Join: checks the time window, records attendance and only then gives the class link. */
    public function joinClass(Request $request, int $id)
    {
        $s = $this->student($request);
        $class = StudentClassController::mine($s)->where('c.id', $id)->first();
        abort_unless($class, 404);
        $start = Carbon::parse($class->starts_at, 'UTC');
        $now = now('UTC');
        if ($class->status === 'cancelled') {
            return response()->json(['message' => 'This class was cancelled.', 'code' => 'cancelled'], 409);
        }
        if ($now->lt($start->copy()->subMinutes(StudentClassController::JOIN_EARLY_MIN)) || $now->gt($start->copy()->addMinutes($class->duration_min))) {
            return response()->json(['message' => 'You can join from ' . StudentClassController::JOIN_EARLY_MIN . ' minutes before the class starts until it ends.', 'code' => 'not_open'], 409);
        }
        if (!$class->meet_url) {
            return response()->json(['message' => 'The teacher has not added the class link yet. Please try again in a minute.', 'code' => 'no_link'], 409);
        }
        $row = DB::table('online_class_attendance')->where('class_id', $id)->where('student_source', $s['source'])->where('enrollment_no', $s['enrollment_no'])->first();
        if ($row) {
            DB::table('online_class_attendance')->where('id', $row->id)->update(['join_count' => $row->join_count + 1, 'first_joined_at' => $row->first_joined_at ?? $now, 'updated_at' => now()]);
        } else {
            DB::table('online_class_attendance')->insert(['class_id' => $id, 'student_source' => $s['source'], 'enrollment_no' => $s['enrollment_no'],
                'student_name' => $s['name'], 'first_joined_at' => $now, 'join_count' => 1, 'created_at' => now(), 'updated_at' => now()]);
        }
        $url = $class->meet_url;
        if (str_contains($url, 'meet.jit.si')) {
            $url .= '#userInfo.displayName=' . rawurlencode('"' . trim($s['name'] . ' (' . $s['enrollment_no'] . ')') . '"');
        }

        return response()->json(['url' => $url]);
    }

    // ---- Fees -------------------------------------------------------------

    public function fees(Request $request, FeeService $fees)
    {
        $s = $request->attributes->get('student');
        $a = DB::table('erp_fee_accounts')->where('student_source', $s['source'])->where('enrollment_no', $s['enrollment_no'])->first();
        if (!$a) {
            return response()->json(['account' => null, 'message' => 'No fee account has been opened for you yet.']);
        }
        $sum = $fees->summary($a);

        return response()->json([
            'account' => ['course' => $a->course_name, 'session' => $a->session, 'start_date' => $a->start_date],
            'totals' => ['charges' => $sum['charges'], 'discount' => $sum['discount'], 'paid' => $sum['paid'], 'balance' => $sum['balance'], 'overdue' => $sum['overdue']],
            'dues' => $sum['dues']->map(fn ($d) => ['label' => $d->label, 'due_date' => $d->due_date, 'amount' => (float) $d->amount, 'paid' => $d->settled, 'left' => $d->left, 'state' => $d->state])->values(),
            'receipts' => $sum['receipts']->map(fn ($r) => ['receipt_no' => $r->receipt_no, 'paid_on' => $r->paid_on, 'amount' => (float) $r->amount, 'mode' => FeeService::MODES[$r->mode] ?? $r->mode, 'cancelled' => (bool) $r->cancelled_at])->values(),
        ]);
    }

    // ---- Notifications ------------------------------------------------------

    public function notifications(Request $request)
    {
        $s = $request->attributes->get('student');
        $key = 'student:' . $s['source'] . '|' . $s['enrollment_no'];
        $viewer = ['viewer' => $key, 'recipients' => [$key], 'student' => [$s['source'], $s['enrollment_no']]];
        $items = Notify::feed($viewer, 30)->map(fn ($i) => ['title' => $i['title'], 'body' => $i['body'], 'url' => $i['url'], 'icon' => $i['icon'], 'at' => $i['at']->toIso8601ZuluString(), 'unread' => $i['unread']]);
        if ($request->boolean('mark_seen')) {
            Notify::markSeen($viewer);
        }

        return response()->json(['unread' => $items->where('unread', true)->count(), 'notifications' => $items]);
    }

    // ---------------------------------------------------------------------

    /** Signed-in student + course / session / batch / centre (404 if the record is gone). */
    private function student(Request $request): array
    {
        $s = $request->attributes->get('student');
        $profile = $this->students->profile($s['source'], $s['enrollment_no']);
        abort_unless($profile, 404, 'Student record not found.');

        return $s + $profile;
    }

    private function profile(array $s): array
    {
        $p = $this->students->profile($s['source'], $s['enrollment_no']) ?? [];
        $portal = PortalAccess::status($s['source'], $s['enrollment_no']);
        $d = fn ($x) => $x ? Carbon::parse($x)->toDateString() : null;

        return [
            'enrollment_no' => $s['enrollment_no'], 'name' => $s['name'], 'source' => $s['source'],
            'course' => $p['course'] ?? null, 'session' => $p['session'] ?? null, 'batch_month' => $p['batch_month'] ?? null, 'institute' => $p['institute'] ?? null,
            'portal' => ['active' => (bool) $portal['active'], 'until' => $d($portal['until'] ?? null), 'free_until' => $d($portal['free_until'] ?? null),
                'activation_pending' => !empty($portal['pending'])],
        ];
    }
}
