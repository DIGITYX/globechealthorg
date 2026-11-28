<?php

namespace App\Http\Controllers;

use App\Services\FeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * ERP — expenses, other income and the income-expense report / day book
 * (admin or Accounts staff). Cash basis: money actually received or paid.
 *   income  = fee receipts + centre wallet payments + other income entries
 *   expense = expense entries
 * Admin wallet top-ups and wallet usage are shown for information only.
 */
class ErpFinanceController extends Controller
{
    private const TZ = 'Asia/Kolkata';
    public const MODES = ['cash' => 'Cash', 'upi' => 'UPI', 'bank' => 'Bank transfer', 'cheque' => 'Cheque', 'card' => 'Card'];

    public function entries(Request $request)
    {
        [$from, $to, $label] = $this->period($request);
        $dir = $request->query('dir') === 'in' ? 'in' : 'out';
        $entries = DB::table('erp_finance_entries as e')->join('erp_finance_categories as c', 'c.id', '=', 'e.erp_finance_category_id')
            ->whereNull('e.institute_id')->where('e.direction', $dir)->whereBetween('e.entry_date', [$from, $to])
            ->orderByDesc('e.entry_date')->orderByDesc('e.id')->get(['e.*', 'c.name as category']);
        $cats = DB::table('erp_finance_categories')->whereNull('institute_id')->where('direction', $dir)->where('is_active', true)->orderBy('position')->get();

        return view('erp.finance.entries', ['actor' => ErpFeeController::actor(), 'entries' => $entries, 'cats' => $cats, 'dir' => $dir, 'from' => $from, 'to' => $to, 'label' => $label,
            'modes' => self::MODES, 'today' => Carbon::today(self::TZ)->toDateString(), 'periods' => $this->periodOptions()]);
    }

    public function store(Request $request)
    {
        $actor = ErpFeeController::actor();
        $data = $request->validate([
            'direction' => 'required|in:in,out',
            'erp_finance_category_id' => ['required', 'integer', Rule::exists('erp_finance_categories', 'id')],
            'entry_date' => 'required|date|before_or_equal:today',
            'amount' => 'required|numeric|min:1|max:99999999',
            'party' => 'nullable|string|max:250',
            'mode' => ['required', Rule::in(array_keys(self::MODES))],
            'reference' => 'nullable|string|max:120',
            'note' => 'nullable|string|max:500',
            'bill' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);
        abort_unless(DB::table('erp_finance_categories')->where('id', $data['erp_finance_category_id'])->value('direction') === $data['direction'], 422);
        $bill = $request->hasFile('bill') ? $request->file('bill')->store('erp-bills', 'local') : null;
        unset($data['bill']);
        $id = DB::table('erp_finance_entries')->insertGetId($data + ['bill_path' => $bill, 'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now()]);
        $this->audit('erp.' . ($data['direction'] === 'out' ? 'expense' : 'income'), 'entry:' . $id, ['amount' => $data['amount']]);

        return back()->with('success', ($data['direction'] === 'out' ? 'Expense' : 'Income') . ' saved.');
    }

    public function void(Request $request, int $id)
    {
        $actor = ErpFeeController::actor();
        $data = $request->validate(['reason' => 'required|string|min:5|max:250']);
        $n = DB::table('erp_finance_entries')->where('id', $id)->whereNull('institute_id')->whereNull('voided_at')->update(['voided_at' => now('UTC'), 'void_reason' => $data['reason'] . ' — ' . $actor['name'], 'updated_at' => now()]);
        abort_unless($n, 404);
        $this->audit('erp.entry_voided', 'entry:' . $id, $data);

        return back()->with('success', 'Entry voided. It stays in the records, marked void.');
    }

    public function bill(int $id)
    {
        $e = DB::table('erp_finance_entries')->where('id', $id)->whereNull('institute_id')->first();
        abort_unless($e && $e->bill_path && Storage::disk('local')->exists($e->bill_path), 404);

        return response()->file(Storage::disk('local')->path($e->bill_path), ['X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, max-age=300']);
    }

    public function addCategory(Request $request)
    {
        $data = $request->validate(['direction' => 'required|in:in,out', 'name' => 'required|string|min:2|max:80']);
        $exists = DB::table('erp_finance_categories')->whereNull('institute_id')->where('direction', $data['direction'])->where('name', $data['name'])->exists();
        if (!$exists) {
            DB::table('erp_finance_categories')->insert($data + ['position' => 99, 'created_at' => now(), 'updated_at' => now()]);
        }

        return back()->with('success', 'Category added.');
    }

    /** Income-expense statement for a period plus the day book (every money movement). */
    public function report(Request $request)
    {
        [$from, $to, $label] = $this->period($request);
        $receipts = DB::table('erp_receipts as r')->join('erp_fee_accounts as a', 'a.id', '=', 'r.erp_fee_account_id')
            ->whereNull('a.institute_id')->whereNull('r.cancelled_at')->whereBetween('r.paid_on', [$from, $to])
            ->get(['r.paid_on as d', 'r.amount', 'r.mode', 'r.receipt_no as ref', 'a.student_name as party']);
        $fromUtc = Carbon::parse($from, self::TZ)->startOfDay()->utc();
        $toUtc = Carbon::parse($to, self::TZ)->endOfDay()->utc();
        $wallet = DB::table('wallet_transactions as w')->leftJoin('add_institute as i', 'i.id', '=', 'w.institute_id')->whereBetween('w.created_at', [$fromUtc, $toUtc])
            ->get(['w.created_at', 'w.type', 'w.purpose', 'w.amount', 'w.reference_id', 'i.institute_name']);
        $entries = DB::table('erp_finance_entries as e')->join('erp_finance_categories as c', 'c.id', '=', 'e.erp_finance_category_id')
            ->whereNull('e.institute_id')->whereNull('e.voided_at')->whereBetween('e.entry_date', [$from, $to])
            ->get(['e.entry_date as d', 'e.direction', 'e.amount', 'e.mode', 'e.party', 'e.reference as ref', 'c.name as category']);

        $centrePaid = $wallet->where('type', 'credit')->where('purpose', 'credit_request_approved');
        $activations = DB::table('portal_activations')->where('status', 'approved')->whereBetween('actioned_at', [$fromUtc, $toUtc])
            ->get(['actioned_at', 'amount', 'payment_mode', 'payment_reference', 'student_name', 'enrollment_no']);
        $income = [
            'Student fees (receipts)' => (float) $receipts->sum('amount'),
            'Centre wallet payments' => (float) $centrePaid->sum('amount'),
            'Student portal activation' => (float) $activations->sum('amount'),
        ];
        foreach ($entries->where('direction', 'in')->groupBy('category') as $cat => $rows) {
            $income[$cat] = (float) $rows->sum('amount');
        }
        $expense = $entries->where('direction', 'out')->groupBy('category')->map(fn ($r) => (float) $r->sum('amount'))->sortDesc()->all();
        $feeByMode = $receipts->groupBy('mode')->map(fn ($r) => (float) $r->sum('amount'))->all();
        $info = [
            'Admin wallet top-ups (adjustments, not counted)' => (float) $wallet->where('type', 'credit')->where('purpose', 'admin_topup')->sum('amount'),
            'Centre services billed from wallets (not cash)' => (float) $wallet->where('type', 'debit')->sum('amount'),
        ];

        // Day book: every money movement in date order.
        $book = collect()
            ->concat($receipts->map(fn ($r) => ['d' => $r->d, 'in' => (float) $r->amount, 'out' => 0, 'what' => 'Fee receipt', 'party' => $r->party, 'mode' => $r->mode, 'ref' => $r->ref]))
            ->concat($centrePaid->map(fn ($w) => ['d' => Carbon::parse($w->created_at, 'UTC')->tz(self::TZ)->toDateString(), 'in' => (float) $w->amount, 'out' => 0, 'what' => 'Centre wallet payment', 'party' => $w->institute_name, 'mode' => 'bank', 'ref' => $w->reference_id]))
            ->concat($activations->map(fn ($a) => ['d' => Carbon::parse($a->actioned_at, 'UTC')->tz(self::TZ)->toDateString(), 'in' => (float) $a->amount, 'out' => 0, 'what' => 'Portal activation', 'party' => $a->student_name ?: $a->enrollment_no, 'mode' => $a->payment_mode, 'ref' => $a->payment_reference]))
            ->concat($entries->map(fn ($e) => ['d' => $e->d, 'in' => $e->direction === 'in' ? (float) $e->amount : 0, 'out' => $e->direction === 'out' ? (float) $e->amount : 0, 'what' => $e->category, 'party' => $e->party, 'mode' => $e->mode, 'ref' => $e->ref]))
            ->when($request->query('mode'), fn ($c, $m) => $c->where('mode', $m))
            ->sortBy('d')->values();

        if ($request->query('csv')) {
            $out = fopen('php://temp', 'w+');
            fputcsv($out, ['Date', 'Head', 'Party', 'Mode', 'Reference', 'In', 'Out']);
            foreach ($book as $b) {
                fputcsv($out, [$b['d'], $b['what'], $b['party'], $b['mode'], $b['ref'], $b['in'] ?: '', $b['out'] ?: '']);
            }
            rewind($out);

            return response(stream_get_contents($out), 200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="day-book-' . $from . '-to-' . $to . '.csv"']);
        }

        return view('erp.finance.report', ['actor' => ErpFeeController::actor(), 'from' => $from, 'to' => $to, 'label' => $label, 'income' => $income, 'expense' => $expense,
            'feeByMode' => $feeByMode, 'info' => $info, 'book' => $book, 'periods' => $this->periodOptions(), 'modes' => self::MODES + FeeService::MODES, 'mode' => $request->query('mode')]);
    }

    // ---------------------------------------------------------------------

    /** [from, to, label] from ?period=this_month|last_month|this_fy|last_fy|custom&from=&to= */
    private function period(Request $request): array
    {
        $t = Carbon::today(self::TZ);
        $fy = $t->month >= 4 ? $t->year : $t->year - 1;
        $p = $request->query('period', 'this_month');
        return match ($p) {
            'last_month' => [$t->copy()->subMonthNoOverflow()->startOfMonth()->toDateString(), $t->copy()->subMonthNoOverflow()->endOfMonth()->toDateString(), $t->copy()->subMonthNoOverflow()->format('F Y')],
            'this_fy' => [$fy . '-04-01', ($fy + 1) . '-03-31', 'FY ' . $fy . '-' . substr((string) ($fy + 1), 2)],
            'last_fy' => [($fy - 1) . '-04-01', $fy . '-03-31', 'FY ' . ($fy - 1) . '-' . substr((string) $fy, 2)],
            'custom' => $this->custom($request, $t),
            default => [$t->copy()->startOfMonth()->toDateString(), $t->copy()->endOfMonth()->toDateString(), $t->format('F Y')],
        };
    }

    private function custom(Request $request, Carbon $t): array
    {
        $from = rescue(fn () => Carbon::parse((string) $request->query('from'))->toDateString(), $t->copy()->startOfMonth()->toDateString(), false);
        $to = rescue(fn () => Carbon::parse((string) $request->query('to'))->toDateString(), $t->toDateString(), false);
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        return [$from, $to, Carbon::parse($from)->format('d M Y') . ' – ' . Carbon::parse($to)->format('d M Y')];
    }

    private function periodOptions(): array
    {
        return ['this_month' => 'This month', 'last_month' => 'Last month', 'this_fy' => 'This financial year', 'last_fy' => 'Last financial year', 'custom' => 'Custom dates'];
    }

    private function audit(string $action, string $subject, array $meta = []): void
    {
        $actor = ErpFeeController::actor();
        DB::table('exam_audit_logs')->insert(['actor_type' => $actor['type'] ?? 'system', 'actor_id' => $actor['id'] ?? null, 'action' => $action, 'subject' => $subject,
            'meta' => $meta ? json_encode($meta) : null, 'ip' => request()->ip(), 'created_at' => now('UTC')]);
    }
}
