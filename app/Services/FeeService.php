<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * ERP student fees: plans from the course master, account balances (receipts
 * settle the oldest dues first), receipt numbers and amounts in words.
 */
class FeeService
{
    public const MODES = ['cash' => 'Cash', 'upi' => 'UPI', 'bank' => 'Bank transfer', 'cheque' => 'Cheque / DD', 'online' => 'Online (gateway)'];

    public function __construct(private ExamModeService $students)
    {
    }

    /** Instalments suggested by the course master (admission, registration, then each semester/year). */
    public function itemsFromCourse(string $course): array
    {
        $c = DB::table('create_courses')->where('academic_course_name', $course)->first();
        if (!$c) {
            return [];
        }
        $num = fn ($v) => (float) preg_replace('/[^0-9.]/', '', (string) $v);
        $items = [];
        if ($num($c->academic_admission_fees) > 0) {
            $items[] = ['label' => 'Admission fee', 'amount' => $num($c->academic_admission_fees), 'due_after_months' => 0];
        }
        if ($num($c->academic_registration_fees) > 0) {
            $items[] = ['label' => 'Registration fee', 'amount' => $num($c->academic_registration_fees), 'due_after_months' => 0];
        }
        $per = $num($c->academic_semoryearly_fees);
        $count = max(0, (int) $num($c->choose_sem_or_year_count));
        $isSem = stripos((string) $c->choose_sem_or_year, 'sem') !== false;
        if ($per > 0 && $count > 0) {
            for ($i = 0; $i < $count; $i++) {
                $label = !$isSem && $count === 1 && stripos((string) $c->choose_duration, 'month') !== false
                    ? 'Course fee'   // 3- and 6-month courses are stored as "1 Year" in the course master
                    : ($isSem ? 'Semester ' : 'Year ') . ($i + 1) . ' fee';
                $items[] = ['label' => $label, 'amount' => $per, 'due_after_months' => $i * ($isSem ? 6 : 12)];
            }
        }
        if (!$items && $num($c->academic_total_fees) > 0) {
            $items[] = ['label' => 'Course fee', 'amount' => $num($c->academic_total_fees), 'due_after_months' => 0];
        }

        return $items;
    }

    /** Charges, payments, balance, overdue; each due with what is settled (oldest first). */
    public function summary(object $account): array
    {
        $dues = DB::table('erp_fee_dues')->where('erp_fee_account_id', $account->id)->orderBy('due_date')->orderBy('position')->get();
        $receipts = DB::table('erp_receipts')->where('erp_fee_account_id', $account->id)->orderBy('paid_on')->orderBy('id')->get();
        $charges = round((float) $dues->sum('amount'), 2);
        $paid = round((float) $receipts->whereNull('cancelled_at')->sum('amount'), 2);
        $pool = $paid + (float) $account->discount;   // discount settles dues like money received
        $today = Carbon::today('Asia/Kolkata');
        $overdue = 0.0;
        $rows = $dues->map(function ($d) use (&$pool, &$overdue, $today) {
            $settled = min((float) $d->amount, max(0, $pool));
            $pool -= $settled;
            $left = round((float) $d->amount - $settled, 2);
            $late = $left > 0 && Carbon::parse($d->due_date)->lt($today);
            if ($late) {
                $overdue += $left;
            }

            return (object) ((array) $d + ['settled' => round($settled, 2), 'left' => $left, 'state' => $left <= 0 ? 'paid' : ($settled > 0 ? 'part' : ($late ? 'overdue' : 'due'))]);
        });

        return [
            'dues' => $rows, 'receipts' => $receipts, 'charges' => $charges, 'discount' => (float) $account->discount, 'paid' => $paid,
            'balance' => round($charges - (float) $account->discount - $paid, 2), 'overdue' => round($overdue, 2),
        ];
    }

    /** Next receipt number for the Indian financial year, e.g. GAHSC/2026-27/000042. Call inside a transaction. */
    public function nextReceiptNo(Carbon $paidOn): string
    {
        $y = $paidOn->month >= 4 ? $paidOn->year : $paidOn->year - 1;
        $prefix = ('' . org_short('GAHSC') . '/') . $y . '-' . substr((string) ($y + 1), 2) . '/';
        $last = DB::table('erp_receipts')->where('receipt_no', 'like', $prefix . '%')->lockForUpdate()->orderByDesc('receipt_no')->value('receipt_no');
        $n = $last ? (int) substr($last, strlen($prefix)) + 1 : 1;

        return $prefix . str_pad((string) $n, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Opens a fee account: copies the plan's instalments as dues from $start.
     * The (source, enrollment) pair is unique, so a second call for the same
     * student fails at the database instead of charging twice.
     */
    public function openAccount(string $src, string $enr, ?int $planId, Carbon $start, float $discount, ?string $note, string $byType, int $byId): int
    {
        $p = $this->students->profile($src, $enr) ?? [];
        $c = $this->students->contact($src, $enr) ?? [];

        return DB::transaction(function () use ($src, $enr, $planId, $start, $discount, $note, $byType, $byId, $p, $c) {
            $id = DB::table('erp_fee_accounts')->insertGetId([
                'student_source' => $src, 'enrollment_no' => $enr, 'student_name' => trim((string) ($c['name'] ?? '')) ?: null,
                'course_name' => $p['course'] ?? null, 'session' => $p['session'] ?? null, 'centre_name' => $p['institute'] ?? null,
                'erp_fee_plan_id' => $planId, 'discount' => $discount, 'discount_note' => $note, 'start_date' => $start->toDateString(),
                'created_by_type' => $byType, 'created_by' => $byId, 'created_at' => now(), 'updated_at' => now(),
            ]);
            if ($planId) {
                foreach (DB::table('erp_fee_plan_items')->where('erp_fee_plan_id', $planId)->orderBy('due_after_months')->orderBy('position')->get() as $i => $it) {
                    DB::table('erp_fee_dues')->insert(['erp_fee_account_id' => $id, 'label' => $it->label, 'amount' => $it->amount,
                        'due_date' => $start->copy()->addMonths($it->due_after_months)->toDateString(), 'position' => $i + 1, 'created_at' => now(), 'updated_at' => now()]);
                }
            }

            return $id;
        });
    }

    /** Students matching an enrollment no. (exact) or a name (part), across every student table. */
    public function searchStudents(string $q, int $limit = 25): Collection
    {
        $q = trim($q);
        $out = collect();
        if (mb_strlen($q) < 2) {
            return $out;
        }
        foreach (ExamModeService::SOURCES as $source => [$table, $enrollCol, $nameExpr]) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            $rows = DB::table($table)->whereNotNull($enrollCol)->where($enrollCol, '!=', '')
                ->where(fn ($w) => $w->where($enrollCol, $q)->orWhereRaw("$nameExpr LIKE ?", ['%' . $q . '%']))
                ->limit($limit)->get([DB::raw("$enrollCol AS enrollment_no"), DB::raw("$nameExpr AS name")]);
            foreach ($rows as $r) {
                $p = $this->students->profile($source, $r->enrollment_no) ?? [];
                $out->push(['source' => $source, 'enrollment_no' => $r->enrollment_no, 'name' => trim((string) $r->name)] + $p);
            }
        }

        return $out->take($limit)->values();
    }

    /** ₹ with Indian digit grouping: 117000 → ₹1,17,000.00 */
    public static function inr($v): string
    {
        $n = round((float) $v, 2);
        [$int, $dec] = explode('.', number_format(abs($n), 2, '.', ''));
        if (strlen($int) > 3) {
            $last = substr($int, -3);
            $rest = substr($int, 0, -3);
            $groups = [];
            while (strlen($rest) > 2) {
                array_unshift($groups, substr($rest, -2));
                $rest = substr($rest, 0, -2);
            }
            if ($rest !== '') {
                array_unshift($groups, $rest);
            }
            $int = implode(',', $groups) . ',' . $last;
        }

        return ($n < 0 ? '-' : '') . '₹' . $int . '.' . $dec;
    }

    /** Rupees in words, Indian system: 125050.5 → "One Lakh Twenty Five Thousand Fifty Rupees and Fifty Paise Only". */
    public static function words(float $amount): string
    {
        $rupees = (int) floor($amount + 0.0000001);
        $paise = (int) round(($amount - $rupees) * 100);

        return (self::count($rupees) ?: 'Zero') . ' Rupees' . ($paise ? ' and ' . self::count($paise) . ' Paise' : '') . ' Only';
    }

    private static function count(int $n): string
    {
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        $two = fn ($x) => $x < 20 ? $ones[$x] : trim($tens[intdiv($x, 10)] . ' ' . $ones[$x % 10]);
        $parts = [];
        if ($n >= 10000000) { $parts[] = self::count(intdiv($n, 10000000)) . ' Crore'; $n %= 10000000; }
        if ($n >= 100000) { $parts[] = $two(intdiv($n, 100000)) . ' Lakh'; $n %= 100000; }
        if ($n >= 1000) { $parts[] = $two(intdiv($n, 1000)) . ' Thousand'; $n %= 1000; }
        if ($n >= 100) { $parts[] = $ones[intdiv($n, 100)] . ' Hundred'; $n %= 100; }
        if ($n > 0) { $parts[] = $two($n); }

        return trim(implode(' ', $parts));
    }
}
