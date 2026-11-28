<?php

namespace App\Http\Controllers;

use App\Services\FeeService;
use App\Support\PortalAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Office: student portal activation requests (approve / reject) and office payments (admin or Accounts). */
class ErpActivationController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['pending', 'approved', 'rejected'], true) ? $request->query('tab') : 'pending';
        $rows = DB::table('portal_activations')->where('status', $tab)->orderByDesc($tab === 'pending' ? 'id' : 'actioned_at')->paginate(30)->withQueryString();
        $rows->getCollection()->transform(function ($r) {
            $r->state = PortalAccess::status($r->student_source, $r->enrollment_no);
            return $r;
        });
        $counts = DB::table('portal_activations')->select('status', DB::raw('COUNT(*) n'))->groupBy('status')->pluck('n', 'status');
        $found = null;
        if ($q = trim((string) $request->query('q', ''))) {
            $found = app(FeeService::class)->searchStudents($q, 10)->map(fn ($s) => $s + ['state' => PortalAccess::status($s['source'], $s['enrollment_no'])]);
        }

        return view('erp.activations', ['actor' => ErpFeeController::actor(), 'rows' => $rows, 'tab' => $tab, 'counts' => $counts, 'q' => $q ?? '', 'found' => $found,
            'fee' => (float) config('portal.activation_fee'), 'today' => Carbon::today('Asia/Kolkata')->toDateString()]);
    }

    public function approve(int $id)
    {
        $r = DB::table('portal_activations')->where('id', $id)->where('status', 'pending')->first();
        abort_unless($r, 404);
        [$from, $until] = PortalAccess::nextPeriod($r->student_source, $r->enrollment_no);
        $this->close($id, 'approved', null, $from, $until);

        return back()->with('success', 'Approved. The portal is open until ' . $until->format('d M Y') . '.');
    }

    public function reject(Request $request, int $id)
    {
        $data = $request->validate(['note' => 'required|string|min:5|max:250']);
        $r = DB::table('portal_activations')->where('id', $id)->where('status', 'pending')->first();
        abort_unless($r, 404);
        $this->close($id, 'rejected', $data['note'], null, null);

        return back()->with('success', 'Rejected. The student sees the reason and can send a new request.');
    }

    /** Payment taken at the office: activate straight away. */
    public function manual(Request $request)
    {
        $data = $request->validate(['student' => 'required|string|max:140', 'payment_mode' => 'required|in:cash,upi,bank', 'payment_reference' => 'nullable|string|max:120', 'payment_date' => 'required|date|before_or_equal:today']);
        [$src, $enr] = array_pad(explode('|', $data['student'], 2), 2, '');
        abort_unless(app(\App\Services\ExamModeService::class)->exists($src, $enr), 422, 'Student not found.');
        $name = app(\App\Services\ExamModeService::class)->contact($src, $enr)['name'] ?? null;
        [$from, $until] = PortalAccess::nextPeriod($src, $enr);
        $id = DB::table('portal_activations')->insertGetId([
            'student_source' => $src, 'enrollment_no' => $enr, 'student_name' => $name ? trim($name) : null, 'amount' => (float) config('portal.activation_fee'),
            'payment_mode' => $data['payment_mode'], 'payment_reference' => $data['payment_reference'] ?? null, 'payment_date' => $data['payment_date'],
            'status' => 'pending', 'requested_at' => now('UTC'), 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->close($id, 'approved', 'Paid at the office', $from, $until);

        return redirect()->route('erp-activations', ['tab' => 'approved'])->with('success', 'Portal activated until ' . $until->format('d M Y') . '.');
    }

    public function screenshot(int $id)
    {
        $r = DB::table('portal_activations')->where('id', $id)->first();
        abort_unless($r && $r->screenshot && Storage::disk('local')->exists($r->screenshot), 404);

        return response()->file(Storage::disk('local')->path($r->screenshot), ['X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, max-age=300']);
    }

    private function close(int $id, string $status, ?string $note, ?Carbon $from, ?Carbon $until): void
    {
        $actor = ErpFeeController::actor();
        $r = DB::table('portal_activations')->where('id', $id)->first();
        DB::table('portal_activations')->where('id', $id)->update(['status' => $status, 'admin_note' => $note, 'valid_from' => $from?->toDateString(), 'valid_until' => $until?->toDateString(),
            'actioned_at' => now('UTC'), 'actioned_by_type' => $actor['type'], 'actioned_by' => $actor['id'], 'updated_at' => now()]);
        PortalAccess::forget($r->student_source, $r->enrollment_no);
        DB::table('exam_audit_logs')->insert(['actor_type' => $actor['type'], 'actor_id' => $actor['id'], 'action' => 'portal.activation_' . $status, 'subject' => 'activation:' . $id,
            'meta' => json_encode(['enrollment' => $r->enrollment_no, 'until' => $until?->toDateString()]), 'ip' => request()->ip(), 'created_at' => now('UTC')]);
        \App\Support\PortalNotifier::decided($id);
    }
}
