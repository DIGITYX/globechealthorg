<?php

namespace App\Support;

use App\Services\ExamModeService;
use App\Services\FeeService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Fee accounts for new admissions: every student added on or after the
 * start time, approved and with an enrollment no., gets a fee account from
 * the head-office fee plan of their course. Students added before the start
 * time are never touched. Runs every 10 minutes and when a student opens
 * My Fees. Settings (Fees dashboard): fee_auto_from (UTC "Y-m-d H:i:s";
 * empty = off) and fee_auto_centre ('1' = include students entered by
 * study centres).
 */
class FeeAutoOpen
{
    public const CENTRE_SOURCES = ['institute', 'old_institute', '226_institute'];

    /** ['on' => bool, 'from' => ?Carbon (UTC), 'centre' => bool] */
    public static function settings(): array
    {
        $from = (string) AppSecrets::get('fee_auto_from', '');
        $at = null;
        if ($from !== '') {
            try {
                $at = Carbon::parse($from, 'UTC');
            } catch (Throwable) {
                $at = null;
            }
        }

        return ['on' => (bool) $at, 'from' => $at, 'centre' => AppSecrets::get('fee_auto_centre') === '1'];
    }

    public static function save(bool $on, ?Carbon $fromUtc, bool $centre, $by = null): void
    {
        AppSecrets::put('fee_auto_from', $on && $fromUtc ? $fromUtc->copy()->utc()->format('Y-m-d H:i:s') : null, $by);
        AppSecrets::put('fee_auto_centre', $centre ? '1' : null, $by);
    }

    /** Sources this run covers. */
    private static function sources(array $s): array
    {
        return array_filter(array_keys(ExamModeService::SOURCES), fn ($src) => $s['centre'] || !in_array($src, self::CENTRE_SOURCES, true));
    }

    /**
     * Opens accounts for new admissions that have none yet.
     * Returns ['opened' => n, 'no_plan' => [course => n]].
     */
    public static function run(int $limit = 300): array
    {
        $s = self::settings();
        $done = ['opened' => 0, 'no_plan' => []];
        if (!$s['on'] || !Schema::hasTable('erp_fee_accounts')) {
            return $done;
        }
        foreach (self::sources($s) as $src) {
            foreach (self::candidates($src, $s['from'], null, $limit - $done['opened']) as $row) {
                self::openOne($src, $row, $done);
            }
            if ($done['opened'] >= $limit) {
                break;
            }
        }

        return $done;
    }

    /** One student (from My Fees): open their account now if they qualify. */
    public static function forStudent(string $src, string $enrollment): void
    {
        $s = self::settings();
        if (!$s['on'] || !in_array($src, self::sources($s), true)) {
            return;
        }
        $done = ['opened' => 0, 'no_plan' => []];
        foreach (self::candidates($src, $s['from'], $enrollment, 1) as $row) {
            self::openOne($src, $row, $done);
        }
    }

    private static function candidates(string $src, Carbon $from, ?string $enrollment, int $limit)
    {
        [$table, $enrollCol, , , $channel] = ExamModeService::SOURCES[$src];
        $courseCol = ExamModeService::COURSE_COLS[$src][0];
        if ($limit < 1 || !Schema::hasTable($table) || !Schema::hasColumn($table, 'created_at')) {
            return collect();
        }

        return DB::table($table . ' as t')
            ->leftJoin('erp_fee_accounts as a', function ($j) use ($src, $enrollCol) {
                $j->on('a.enrollment_no', '=', 't.' . $enrollCol)->where('a.student_source', '=', $src);
            })
            ->whereNull('a.id')
            ->whereNotNull('t.' . $enrollCol)->where('t.' . $enrollCol, '!=', '')
            ->where('t.status', 'approved')
            ->where('t.created_at', '>=', $from->format('Y-m-d H:i:s'))
            ->when($enrollment !== null, fn ($q) => $q->where('t.' . $enrollCol, $enrollment))
            ->orderBy('t.id')->limit($limit)
            ->get(['t.' . $enrollCol . ' as enrollment_no', 't.' . $courseCol . ' as course', 't.created_at']);
    }

    /** Course name key that ignores case, spacing, "&" vs "and" and "Advance" vs "Advanced". */
    public static function courseKey(?string $name): string
    {
        $n = mb_strtolower(trim((string) $name));
        $n = str_replace('&', ' and ', $n);
        $n = preg_replace('/\badvance\b/u', 'advanced', $n);

        return preg_replace('/[^a-z0-9]+/u', '', $n);
    }

    /** Active head-office plan for a course (exact name first, then the loose match). */
    public static function planFor(?string $course): ?int
    {
        static $cache = [];   // per database: the scheduler runs this for every institute in one process
        $q = DB::table('erp_fee_plans')->whereNull('institute_id')->where('is_active', true);
        $id = (clone $q)->where('course_name', (string) $course)->orderByDesc('id')->value('id');
        if ($id) {
            return (int) $id;
        }
        $db = DB::connection()->getDatabaseName();
        if (!isset($cache[$db])) {
            $cache[$db] = [];
            foreach ($q->orderBy('id')->get(['id', 'course_name']) as $p) {
                $cache[$db][self::courseKey($p->course_name)] = (int) $p->id;   // newest plan wins
            }
        }

        return $cache[$db][self::courseKey($course)] ?? null;
    }

    private static function openOne(string $src, object $row, array &$done): void
    {
        $plan = self::planFor($row->course);
        if (!$plan) {
            $k = (string) $row->course ?: '(no course)';
            $done['no_plan'][$k] = ($done['no_plan'][$k] ?? 0) + 1;

            return;
        }
        try {
            $start = Carbon::parse($row->created_at, 'UTC')->setTimezone('Asia/Kolkata')->startOfDay();
            $id = app(FeeService::class)->openAccount($src, (string) $row->enrollment_no, (int) $plan, $start, 0, null, 'system', 0);
            DB::table('exam_audit_logs')->insert(['actor_type' => 'system', 'actor_id' => null, 'action' => 'erp.account_auto_opened',
                'subject' => 'account:' . $id, 'meta' => json_encode(['plan' => (int) $plan, 'source' => $src]), 'ip' => null, 'created_at' => now('UTC')]);
            $done['opened']++;
        } catch (\Illuminate\Database\UniqueConstraintViolationException) {
            // opened at the same moment by another run: nothing to do
        }
    }
}
