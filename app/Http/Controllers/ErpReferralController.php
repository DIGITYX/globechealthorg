<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Support\ExamActor;
use App\Support\ReferralService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Office side of referrals: reward per course, the referral list, record a
 * referral for an office / centre admission, approve, reject and pay
 * (payment is booked as a "Referral rewards" expense in Finance).
 */
class ErpReferralController extends Controller
{
    public function __construct(private ExamModeService $students)
    {
    }

    public function index(Request $request)
    {
        $actor = ErpFeeController::actor();
        $tab = array_key_exists($request->query('tab'), ReferralService::STATUSES) || in_array($request->query('tab'), ['all', 'rates'], true) ? $request->query('tab') : 'pending';
        $q = trim((string) $request->query('q', ''));
        $base = DB::table('referrals')->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('referrer_enrollment', 'like', "%$q%")->orWhere('referrer_name', 'like', "%$q%")
            ->orWhere('referred_enrollment', 'like', "%$q%")->orWhere('referred_name', 'like', "%$q%")->orWhere('referred_application_no', 'like', "%$q%")));
        $counts = (clone $base)->select('status', DB::raw('COUNT(*) n'))->groupBy('status')->pluck('n', 'status');
        $rows = ReferralService::refresh((clone $base)->when($tab !== 'all', fn ($x) => $x->where('status', $tab === 'rates' ? '-' : $tab))->orderByDesc('id')->limit(300)->get());
        $courses = DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name');
        $rates = DB::table('referral_rates')->pluck('amount', 'course_name');
        $owed = (float) DB::table('referrals')->where('status', 'approved')->sum('amount');
        $paid = (float) DB::table('referrals')->where('status', 'paid')->sum('amount');

        return view('erp.referrals', compact('actor', 'tab', 'q', 'counts', 'rows', 'courses', 'rates', 'owed', 'paid') + [
            'statuses' => ReferralService::STATUSES, 'modes' => ErpFinanceController::MODES,
        ]);
    }

    public function rates(Request $request)
    {
        $data = $request->validate(['rate' => 'array', 'rate.*' => 'nullable|numeric|min:0|max:100000']);
        $courses = DB::table('create_courses')->pluck('academic_course_name')->flip();
        $n = 0;
        foreach ($data['rate'] ?? [] as $course => $amount) {
            if (!isset($courses[$course])) {
                continue;
            }
            $amount = $amount === null || $amount === '' ? 0 : round((float) $amount, 2);
            DB::table('referral_rates')->updateOrInsert(['course_name' => $course], ['amount' => $amount, 'is_active' => $amount > 0, 'updated_at' => now(), 'created_at' => now()]);
            $n++;
        }
        ExamActor::audit('referral.rates_saved', null, ['courses' => $n]);

        return redirect()->route('erp-referrals', ['tab' => 'rates'])->with('success', 'Referral amounts saved.');
    }

    /** Office or centre admission: record who referred an enrolled student. */
    public function store(Request $request)
    {
        $actor = ErpFeeController::actor();
        $data = $request->validate(['referrer' => 'required|string|max:100', 'referred' => 'required|string|max:100', 'note' => 'nullable|string|max:250']);
        $ref = ReferralService::referrer($data['referrer']);
        if (!$ref) {
            return back()->withInput()->with('failed', 'No student found with the referral code (enrollment no.) ' . $data['referrer'] . '.');
        }
        $new = ReferralService::referrer($data['referred']);
        if (!$new) {
            return back()->withInput()->with('failed', 'No enrolled student found with enrollment no. ' . $data['referred'] . '.');
        }
        if ($new[1] === $ref[1]) {
            return back()->withInput()->with('failed', 'A student cannot refer themselves.');
        }
        if (DB::table('referrals')->where('referred_enrollment', $new[1])->exists()) {
            return back()->withInput()->with('failed', $new[1] . ' already has a referral recorded.');
        }
        $profile = $this->students->profile($new[0], $new[1]) ?? [];
        DB::table('referrals')->insert([
            'referrer_source' => $ref[0], 'referrer_enrollment' => $ref[1], 'referrer_name' => $ref[2],
            'referred_source' => $new[0], 'referred_enrollment' => $new[1], 'referred_name' => $new[2], 'course_name' => $profile['course'] ?? null,
            'channel' => 'office', 'status' => 'pending', 'note' => $data['note'] ?? null,
            'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now(),
        ]);

        return redirect()->route('erp-referrals')->with('success', 'Referral recorded: ' . ($ref[2] ?: $ref[1]) . ' referred ' . ($new[2] ?: $new[1]) . '.');
    }

    public function approve(Request $request, int $id)
    {
        $actor = ErpFeeController::actor();
        $r = ReferralService::refresh(collect([$this->find($id)]))->first();
        abort_unless($r->status === 'pending', 409, 'Already decided.');
        if (!$r->enrolled) {
            return back()->with('failed', 'The new student is not enrolled yet. Approve after the admission is approved.');
        }
        $data = $request->validate(['amount' => 'required|numeric|min:0|max:100000']);
        DB::table('referrals')->where('id', $id)->update(['status' => 'approved', 'amount' => round((float) $data['amount'], 2), 'approved_at' => now('UTC'),
            'approved_by_type' => $actor['type'], 'approved_by' => $actor['id'], 'updated_at' => now()]);
        ExamActor::audit('referral.approved', 'referral:' . $id, ['amount' => $data['amount']]);
        \App\Support\Notify::student($r->referrer_source, $r->referrer_enrollment, 'Referral reward approved: ' . \App\Services\FeeService::inr($data['amount']), 'For referring ' . ($r->referred_name ?: 'your friend') . '. The office will pay you soon.', route('refer'), 'gift');

        return back()->with('success', 'Approved. ' . \App\Services\FeeService::inr($data['amount']) . ' to be paid to ' . ($r->referrer_name ?: $r->referrer_enrollment) . '.');
    }

    public function reject(Request $request, int $id)
    {
        $r = $this->find($id);
        abort_unless(in_array($r->status, ['pending', 'approved'], true), 409, 'Already paid.');
        $data = $request->validate(['note' => 'required|string|max:250']);
        DB::table('referrals')->where('id', $id)->update(['status' => 'rejected', 'note' => $data['note'], 'updated_at' => now()]);
        ExamActor::audit('referral.rejected', 'referral:' . $id);

        return back()->with('success', 'Marked as not eligible.');
    }

    public function pay(Request $request, int $id)
    {
        $actor = ErpFeeController::actor();
        $r = $this->find($id);
        abort_unless($r->status === 'approved', 409, 'Approve the referral first.');
        $data = $request->validate(['paid_on' => 'required|date|before_or_equal:today', 'pay_mode' => ['required', Rule::in(array_keys(ErpFinanceController::MODES))], 'pay_reference' => 'nullable|string|max:120']);
        $cat = DB::table('erp_finance_categories')->whereNull('institute_id')->where('direction', 'out')->where('name', 'Referral rewards')->value('id')
            ?? DB::table('erp_finance_categories')->insertGetId(['direction' => 'out', 'name' => 'Referral rewards', 'position' => 20, 'created_at' => now(), 'updated_at' => now()]);
        DB::transaction(function () use ($r, $data, $cat, $actor) {
            $entry = (float) $r->amount > 0 ? DB::table('erp_finance_entries')->insertGetId([
                'direction' => 'out', 'erp_finance_category_id' => $cat, 'entry_date' => $data['paid_on'], 'amount' => $r->amount,
                'party' => trim(($r->referrer_name ?: '') . ' (' . $r->referrer_enrollment . ')'), 'mode' => $data['pay_mode'], 'reference' => $data['pay_reference'] ?? null,
                'note' => 'Referral reward for ' . ($r->referred_name ?: $r->referred_enrollment), 'created_by_type' => $actor['type'], 'created_by' => $actor['id'],
                'created_at' => now(), 'updated_at' => now(),
            ]) : null;
            DB::table('referrals')->where('id', $r->id)->update($data + ['status' => 'paid', 'erp_finance_entry_id' => $entry, 'updated_at' => now()]);
        });
        ExamActor::audit('referral.paid', 'referral:' . $id, ['amount' => $r->amount]);
        \App\Support\Notify::student($r->referrer_source, $r->referrer_enrollment, 'Referral reward paid: ' . \App\Services\FeeService::inr($r->amount), 'For referring ' . ($r->referred_name ?: 'your friend') . '.', route('refer'), 'gift');

        return back()->with('success', 'Paid ' . \App\Services\FeeService::inr($r->amount) . ' on ' . Carbon::parse($data['paid_on'])->format('d M Y') . '. Booked under Finance → Referral rewards.');
    }

    private function find(int $id): object
    {
        $r = DB::table('referrals')->where('id', $id)->first();
        abort_unless($r, 404);

        return $r;
    }
}
