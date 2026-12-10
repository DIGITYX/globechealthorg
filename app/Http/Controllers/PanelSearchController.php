<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Services\FeeService;
use App\Support\PortalAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Global search (Ctrl+K) for the admin and study-centre panels, and the
 * "Student 360" page it opens: one student's record, fees, learning,
 * classes, exams and app sign-in on one screen.
 * A study centre only ever sees its own students.
 */
class PanelSearchController extends Controller
{
    /** Admin pages offered by the search: [label, route name, extra words]. */
    private const ADMIN_PAGES = [
        ['Admin dashboard (with analytics)', 'admindashboard', 'home analytics charts reports kpi statistics'],
        ['Fellowship — fellows, certificate & ID card', 'fellowship-index', 'fellowship fellow fgahsc certificate id card honorary'],
        ['Fellowship — admin entry (add fellow)', 'fellowship-create', 'fellowship new fellow add admin entry'],
        ['Fellowship — certificate & card settings', 'fellowship-settings', 'fellowship signature signatory tagline settings'],
        ['Online exams', 'exam-exams', 'exam schedule'],
        ['Question bank', 'exam-questions', 'questions mcq'],
        ['Evaluate written answers', 'exam-eval', 'marking evaluation'],
        ['Re-evaluation requests', 'exam-reeval', 'recheck re-evaluation revaluation moderation second examiner'],
        ['Live invigilation', 'invigilate', 'proctor camera'],
        ['Exam mode (online / offline)', 'admin-exam-mode', 'centre exam mode'],
        ['Staff & roles', 'admin-staff', 'teacher employee users'],
        ['Learning courses (LMS)', 'lms-manage', 'lms lessons modules'],
        ['Study material (read all courses)', 'study-material', 'study material syllabus notes lms course lessons read'],
        ['Online classes', 'class-manage', 'meet class schedule'],
        ['ERP fees', 'erp-fees', 'fee accounts dues receipts'],
        ['Fee plans', 'erp-plans', 'fee structure'],
        ['Mobile app sign-ins', 'admin-app-signins', 'app devices tokens'],
        ['Online payments (Razorpay)', 'admin-online-payments', 'razorpay payments upi online wallet topup'],
        ['Integrations (Google reviews, payment keys)', 'admin-integrations', 'api key google reviews razorpay settings'],
        ['Signed-in devices & login help code', 'admin-audit-log', 'sessions devices security otp email help code locked out'],
        ['My 2-step login (authenticator app, devices)', 'panel-security', '2fa two factor totp password devices sign out'],
        ['Attendance register', 'attendance', 'attendance'],
        ['Help desk (student & centre requests)', 'support-desk', 'support ticket complaint grievance help request'],
        ['AI helper (MCQ, notice, reply drafts)', 'ai-helper', 'ai artificial intelligence draft mcq questions notice reply translate bengali'],
        ['WhatsApp to a class (ready messages)', 'wa-bulk', 'whatsapp message send students class reminder'],
        ['WhatsApp messages (edit)', 'wa-templates', 'whatsapp template message text'],
        ['Telecalling — call queue', 'erp-calls', 'call telecalling phone enquiry follow-up dial counsellor'],
        ['Telecalling — call report', 'erp-call-report', 'call report counsellor performance calls'],
        ['Visitor register (gate pass)', 'erp-visitors', 'visitor gate pass guest entry reception'],
        ['Asset register (equipment, furniture)', 'erp-assets', 'asset equipment furniture computer inventory stock repair warranty'],
    ];

    private const CENTRE_PAGES = [
        ['Centre dashboard (with analytics)', 'center-dashboard', 'home analytics charts reports'],
        ['Fellowship admission (apply, status, certificate & ID card)', 'centre-fellowship-index', 'fellowship fellow fgahsc admission certificate id card'],
        ['Study material (courses of your students)', 'study-material', 'study material syllabus notes lms course lessons read'],
        ['Security (authenticator app, devices)', 'panel-security', '2fa two factor totp password devices sign out'],
        ['Help & support (ask the office)', 'center-support', 'support ticket complaint grievance help request'],
        ['WhatsApp students (ready messages)', 'wa-bulk', 'whatsapp message send students class reminder'],
    ];

    /** Panel pages open inside the dashboard (dashboard#open=/path), never as a separate page. */
    private static function inside(string $type, string $url): string
    {
        $home = $type === 'admin' ? route('admindashboard') : route('center-dashboard');
        if (rtrim($url, '/') === rtrim($home, '/')) {
            return $home;
        }
        $path = parse_url($url, PHP_URL_PATH) . (($q = parse_url($url, PHP_URL_QUERY)) ? '?' . $q : '');

        return $home . '#open=' . rawurlencode($path);
    }

    public function search(Request $request, FeeService $fees)
    {
        $actor = self::actor();
        abort_unless($actor, 403);
        $q = trim((string) $request->query('q', ''));
        $out = ['students' => [], 'centres' => [], 'certificates' => [], 'pages' => []];

        // Pages (also with an empty query: the quick-action list).
        $words = mb_strtolower($q);
        foreach ($actor['type'] === 'admin' ? self::ADMIN_PAGES : self::CENTRE_PAGES as [$label, $name, $extra]) {
            if (!Route::has($name)) {
                continue;
            }
            if ($words === '' || str_contains(mb_strtolower($label . ' ' . $extra), $words)) {
                $out['pages'][] = ['label' => $label, 'url' => self::inside($actor['type'], route($name))];
            }
        }
        if (mb_strlen($q) < 2) {
            $out['pages'] = array_slice($out['pages'], 0, 8);
            return response()->json($out);
        }

        // Students: enrollment no. (exact), name (part) or mobile (exact digits).
        $students = $fees->searchStudents($q, 12);
        $digits = preg_replace('/\D/', '', $q);
        if (strlen($digits) === 10) {
            $students = $students->concat($this->byMobile($digits));
        }
        foreach ($students->unique(fn ($s) => $s['source'] . '|' . $s['enrollment_no'])->take(12) as $s) {
            if ($actor['centre'] !== null && trim((string) ($s['institute'] ?? '')) !== $actor['centre']) {
                continue;
            }
            $out['students'][] = [
                'name' => $s['name'] ?: '(no name)', 'enrollment_no' => $s['enrollment_no'],
                'detail' => trim(implode(' · ', array_filter([$s['course'] ?? null, $s['session'] ?? null, $actor['centre'] === null ? ($s['institute'] ?? null) : null]))),
                'source' => ExamModeService::SOURCE_LABELS[$s['source']] ?? $s['source'],
                'url' => self::inside($actor['type'], route('student-360', [$s['source'], $s['enrollment_no']])),
            ];
        }

        if ($actor['type'] === 'admin') {
            if (Schema::hasTable('add_institute')) {
                foreach (DB::table('add_institute')->where(fn ($w) => $w->where('institute_name', 'like', "%$q%")->orWhere('institute_code', $q)->orWhere('institute_email', $q))
                    ->limit(6)->get(['id', 'institute_name', 'institute_code', 'institute_status']) as $c) {
                    $out['centres'][] = ['label' => $c->institute_name, 'detail' => trim(($c->institute_code ?? '') . ' · ' . ($c->institute_status ?? '')), 'url' => route('admindashboard') . '#centre-' . $c->id];
                }
            }
            if (Schema::hasTable('clg_certificate')) {
                foreach (DB::table('clg_certificate')->where(fn ($w) => $w->where('serial_no', $q)->orWhere('enrollment_no', $q))->where('deleted', 0)
                    ->limit(5)->get(['serial_no', 'student_name', 'course', 'enrollment_no']) as $c) {
                    $out['certificates'][] = ['label' => $c->serial_no . ' — ' . $c->student_name, 'detail' => $c->course, 'url' => route('certification-verification') . '?serial=' . urlencode((string) $c->serial_no)];
                }
            }
        }

        return response()->json($out);
    }

    /** Student 360: one student on one page. */
    public function student(string $source, string $enrollment, ExamModeService $exam, FeeService $fees)
    {
        $actor = self::actor();
        abort_unless($actor, 403);
        abort_unless(isset(ExamModeService::SOURCES[$source]), 404);
        [$table, $enrollCol, $nameExpr, $instCol] = ExamModeService::SOURCES[$source];
        $row = DB::table($table)->where($enrollCol, $enrollment)->first();
        abort_unless($row, 404);
        if ($actor['centre'] !== null && trim((string) ($row->{$instCol} ?? '')) !== $actor['centre']) {
            abort(403);
        }
        $profile = $exam->profile($source, $enrollment) ?? [];
        $name = trim((string) DB::table($table)->where($enrollCol, $enrollment)->value(DB::raw($nameExpr)));
        $key = ['student_source' => $source, 'enrollment_no' => $enrollment];
        $safe = fn (callable $f, $default = null) => (function () use ($f, $default) {
            try {
                return $f();
            } catch (Throwable $e) {
                return $default;
            }
        })();

        $account = $safe(fn () => DB::table('erp_fee_accounts')->where($key)->first());
        $data = [
            'actor' => $actor, 'source' => $source, 'sourceLabel' => ExamModeService::SOURCE_LABELS[$source] ?? $source,
            'enrollment' => $enrollment, 'name' => $name, 'profile' => $profile, 'row' => $row,
            'portal' => $safe(fn () => PortalAccess::status($source, $enrollment), []),
            'fees' => $account ? $safe(fn () => $fees->summary($account)) : null, 'account' => $account,
            'learning' => $safe(fn () => DB::table('lms_progress as p')->join('lms_lessons as l', 'l.id', '=', 'p.lms_lesson_id')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')
                ->join('lms_courses as c', 'c.id', '=', 'm.lms_course_id')->where('p.student_source', $source)->where('p.enrollment_no', $enrollment)
                ->groupBy('c.id', 'c.title')->selectRaw('c.title, COUNT(*) as opened, SUM(p.completed_at IS NOT NULL) as done, MAX(p.last_opened_at) as last')->get(), collect()),
            'classes' => $safe(fn () => DB::table('online_class_attendance as a')->join('online_classes as c', 'c.id', '=', 'a.class_id')->where('a.student_source', $source)->where('a.enrollment_no', $enrollment)
                ->orderByDesc('c.starts_at')->limit(10)->get(['c.title', 'c.starts_at', 'a.join_count', 'a.status']), collect()),
            'exams' => $safe(fn () => DB::table('exam_attempts')->where($key)->orderByDesc('id')->limit(10)->get(), collect()),
            'documents' => $safe(fn () => DB::table('student_documents')->where('enrollment_no', $enrollment)->where('student_type', $source)->orderByDesc('id')->limit(20)->get(), collect()),
            'app' => $safe(fn () => DB::table('api_tokens')->where($key)->whereNull('revoked_at')->where('expires_at', '>', now('UTC'))->first()),
            'device' => $safe(fn () => DB::table('student_devices')->where('student_key', \App\Support\StudentDevice::key($source, $enrollment))->first()),
            'back' => $actor['type'] === 'admin' ? route('admindashboard') : route('center-dashboard'),
        ];

        return view('panel.student-360', $data);
    }

    /** ['type' => admin|center, 'centre' => null (all) or the centre's own name]. */
    public static function actor(): ?array
    {
        if (Auth::guard('admin')->check()) {
            return ['type' => 'admin', 'centre' => null];
        }
        $c = Auth::guard('center')->user();

        return $c ? ['type' => 'center', 'centre' => trim((string) $c->institute_name)] : null;
    }

    private function byMobile(string $digits)
    {
        $cols = [
            'admin' => 'applicant_mobile_no', 'institute' => 'applicant_mobile_no', 'online' => 'online_applicant_mobile_no',
            'old_institute' => 'old_mobile_number', 'old_admin' => 'old_mobile_number', '226_institute' => 'old_mobile_number', '226_admin' => 'old_mobile_number',
        ];
        $exam = app(ExamModeService::class);
        $out = collect();
        foreach (ExamModeService::SOURCES as $source => [$table, $enrollCol, $nameExpr]) {
            if (!Schema::hasTable($table) || !isset($cols[$source])) {
                continue;
            }
            foreach (DB::table($table)->where($cols[$source], 'like', '%' . $digits)->whereNotNull($enrollCol)->limit(5)->get([DB::raw("$enrollCol AS e"), DB::raw("$nameExpr AS n")]) as $r) {
                $out->push(['source' => $source, 'enrollment_no' => $r->e, 'name' => trim((string) $r->n)] + ($exam->profile($source, $r->e) ?? []));
            }
        }

        return $out;
    }
}
