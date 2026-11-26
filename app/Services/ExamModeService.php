<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Which kind of exam a student takes, decided by how they were admitted
 * (owner's rule, 26 Nov 2026):
 *
 *   - admitted by a study centre       → OFFLINE exam
 *   - admitted online on the website   → ONLINE exam (also when a study
 *                                        centre was chosen on the form)
 *   - added by the head office (admin) → REVIEW REQUIRED until an admin
 *                                        records a decision with a reason
 *
 * The admission channel is read from the table the student's record lives
 * in, the same seven sources the student login checks. Nobody can pick a
 * mode themselves, and student records are never changed by this service.
 */
class ExamModeService
{
    public const ONLINE = 'online';
    public const OFFLINE = 'offline';
    public const REVIEW = 'review';

    /** login type => [table, enrollment column, name expression, institute column, channel] */
    public const SOURCES = [
        'institute' => ['institutestudentpersonaldetails', 'applicant_enrollment_no', "CONCAT_WS(' ', applicant_first_name, applicant_last_name)", 'institute_name', 'centre'],
        'old_institute' => ['oldstudents_fromnew_institute', 'enrollment_no', 'old_name', 'old_centre', 'centre'],
        '226_institute' => ['oldstudents_fromnew_institute_22_26', 'enrollment_no', 'old_name', 'old_centre', 'centre'],
        'online' => ['online_applications', 'online_applicant_enrollment_no', 'online_applicant_name', 'applicant_institute', 'online'],
        'admin' => ['studentpersonaldetails', 'applicant_enrollment_no', "CONCAT_WS(' ', applicant_first_name, applicant_last_name)", 'institute_name', 'head_office'],
        'old_admin' => ['oldstudents_fromnew', 'enrollment_no', 'old_name', 'old_centre', 'head_office'],
        '226_admin' => ['oldstudents_fromnew_22_26', 'enrollment_no', 'old_name', 'old_centre', 'head_office'],
    ];

    public const SOURCE_LABELS = [
        'institute' => 'New student — entered by study centre',
        'old_institute' => 'Old student — entered by study centre',
        '226_institute' => 'Student 22-26 — entered by study centre',
        'online' => 'Online admission (website)',
        'admin' => 'New student — added by head office',
        'old_admin' => 'Old student — added by head office',
        '226_admin' => 'Student 22-26 — added by head office',
    ];

    /** Mode for one student (source = the login type stored at student login). */
    public function modeFor(string $source, string $enrollmentNo): string
    {
        $channel = self::SOURCES[$source][4] ?? null;
        if ($channel === 'centre') {
            return self::OFFLINE;
        }
        if ($channel === 'online') {
            return self::ONLINE;
        }
        if ($channel === 'head_office') {
            $override = DB::table('exam_mode_overrides')
                ->where('student_source', $source)
                ->where('enrollment_no', $enrollmentNo)
                ->value('mode');

            return in_array($override, [self::ONLINE, self::OFFLINE], true) ? $override : self::REVIEW;
        }

        return self::REVIEW;
    }

    /** Count of students per source and mode (enrolled students only). */
    public function summary(): array
    {
        $overrides = DB::table('exam_mode_overrides')->select('student_source', 'mode', DB::raw('COUNT(*) AS n'))
            ->groupBy('student_source', 'mode')->get()->groupBy('student_source');

        $rows = [];
        foreach (self::SOURCES as $source => [$table, $enrollCol, , , $channel]) {
            $enrolled = Schema::hasTable($table)
                ? DB::table($table)->whereNotNull($enrollCol)->where($enrollCol, '!=', '')->count()
                : 0;
            $online = $offline = $review = 0;
            if ($channel === 'centre') {
                $offline = $enrolled;
            } elseif ($channel === 'online') {
                $online = $enrolled;
            } else {
                $decided = $overrides->get($source, collect());
                $online = (int) optional($decided->firstWhere('mode', self::ONLINE))->n;
                $offline = (int) optional($decided->firstWhere('mode', self::OFFLINE))->n;
                $review = max(0, $enrolled - $online - $offline);
            }
            $rows[] = compact('source', 'enrolled', 'online', 'offline', 'review') + ['label' => self::SOURCE_LABELS[$source]];
        }

        return $rows;
    }

    /** Head-office students, with their current decision (for the review page). */
    public function headOfficeStudents(?string $search = null, int $limit = 200): array
    {
        $out = [];
        foreach (self::SOURCES as $source => [$table, $enrollCol, $nameExpr, $instCol, $channel]) {
            if ($channel !== 'head_office' || !Schema::hasTable($table)) {
                continue;
            }
            $q = DB::table($table . ' as s')
                ->leftJoin('exam_mode_overrides as o', function ($j) use ($source, $enrollCol) {
                    $j->on('o.enrollment_no', '=', 's.' . $enrollCol)->where('o.student_source', '=', $source);
                })
                ->whereNotNull('s.' . $enrollCol)->where('s.' . $enrollCol, '!=', '')
                ->selectRaw("s.$enrollCol AS enrollment_no, $nameExpr AS name, s.$instCol AS institute, o.mode, o.reason, o.updated_at AS decided_at");
            if ($search) {
                $q->where(function ($w) use ($enrollCol, $nameExpr, $search) {
                    $w->where('s.' . $enrollCol, 'like', '%' . $search . '%')->orWhereRaw("$nameExpr LIKE ?", ['%' . $search . '%']);
                });
            }
            foreach ($q->limit($limit)->get() as $row) {
                $out[] = ['source' => $source, 'source_label' => self::SOURCE_LABELS[$source]] + (array) $row;
            }
        }

        return $out;
    }

    /** True when the student exists in that source table (guards the admin form). */
    public function exists(string $source, string $enrollmentNo): bool
    {
        if (!isset(self::SOURCES[$source])) {
            return false;
        }
        [$table, $enrollCol] = self::SOURCES[$source];

        return Schema::hasTable($table) && DB::table($table)->where($enrollCol, $enrollmentNo)->exists();
    }
}
