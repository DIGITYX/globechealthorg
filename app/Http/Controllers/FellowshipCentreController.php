<?php

namespace App\Http\Controllers;

use App\Support\Fellowship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Fellowship admission by a study centre (inside the centre dashboard), like New Student
 * centre admission: the centre applies, the admin approves, and the Fellowship course fee
 * is taken from the centre's wallet at approval. After approval the centre prints the
 * Fellowship Certificate and ID Card.
 */
class FellowshipCentreController extends Controller
{
    public function index(Request $request)
    {
        $inst = $this->institute();
        $status = array_key_exists((string) $request->query('status'), FellowshipController::STATUSES) ? $request->query('status') : null;
        $q = trim((string) $request->query('q', ''));
        $fellows = DB::table('fellows')->where('institute_id', $inst->id)->where('source', 'centre')
            ->when($status, fn ($w) => $w->where('status', $status))
            ->when($q !== '', function ($w) use ($q) {
                $like = '%' . addcslashes($q, '%_\\') . '%';
                $w->where(fn ($x) => $x->where('name', 'like', $like)->orWhere('application_no', 'like', $like)->orWhere('fellow_no', 'like', $like)->orWhere('mobile', 'like', $like));
            })
            ->orderByDesc('id')->paginate(25)->withQueryString();
        $counts = DB::table('fellows')->where('institute_id', $inst->id)->where('source', 'centre')
            ->selectRaw("COUNT(*) total, SUM(status = 'pending') pending, SUM(status = 'active') active, SUM(status = 'rejected') rejected, SUM(status = 'revoked') revoked")->first();

        return view('fellowship.centre.index', compact('fellows', 'counts', 'status', 'q'));
    }

    public function create()
    {
        $inst = $this->institute();
        $courses = Fellowship::courses();
        $fees = $courses->mapWithKeys(fn ($c) => [$c => Fellowship::centreFee($inst, $c)]);
        $balance = (float) DB::table('institute_wallets')->where('institute_id', $inst->id)->value('balance');

        return view('fellowship.centre.form', compact('courses', 'fees', 'balance'));
    }

    public function store(Request $request)
    {
        $inst = $this->institute();
        $data = $request->validate(Fellowship::applicantRules(true), [], Fellowship::applicantLabels());
        $data = Fellowship::applicantColumns($data);
        $fee = Fellowship::centreFee($inst, $data['fellowship_course'] ?? null);
        $id = DB::table('fellows')->insertGetId($data + [
            'application_no' => Fellowship::newApplicationNo(), 'source' => 'centre',
            'institute_id' => $inst->id, 'institute_name' => $inst->institute_name,
            'photo' => $request->file('photo')->store('fellows', 'public'),
            'signature' => $request->hasFile('signature') ? $request->file('signature')->store('fellows', 'public') : null,
            'aadhaar_doc' => $request->hasFile('aadhaar_doc') ? $request->file('aadhaar_doc')->store('fellowship_docs', 'public') : null,
            'cv_document' => $request->hasFile('cv_document') ? $request->file('cv_document')->store('fellowship_docs', 'public') : null,
            'fee_amount' => $fee, 'fellowship_type' => Fellowship::settings()['fellowship_type'],
            'status' => 'pending', 'created_by_type' => 'center', 'created_by' => $inst->id,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        Fellowship::notifyNewApplication($id, $data['name'], $data['fellowship_course'] ?? null, 'Centre: ' . $inst->institute_name);
        $msg = 'Application sent to the Council for approval.';
        if ($fee > 0 && !(new \App\Services\WalletService())->hasSufficientBalance($inst->id, $fee)) {
            $msg .= ' Your wallet balance is less than the fee (₹' . number_format($fee, 2) . '): approval will wait until you top up.';
        }

        return redirect()->route('centre-fellowship-show', $id)->with('success', $msg);
    }

    public function show(int $id)
    {
        $fellow = $this->own($id);

        return view('fellowship.centre.show', compact('fellow'));
    }

    public function certificate(int $id)
    {
        $f = $this->own($id);
        abort_unless(Fellowship::issued($f), 404);

        return view('fellowship.certificate', Fellowship::documentData($f));
    }

    public function idCard(int $id)
    {
        $f = $this->own($id);
        abort_unless(Fellowship::issued($f), 404);

        return view('fellowship.id-card', Fellowship::documentData($f));
    }

    private function institute(): object
    {
        $u = Auth::guard('center')->user();
        abort_unless($u, 403);

        return $u;
    }

    private function own(int $id): object
    {
        $f = DB::table('fellows')->where('id', $id)->where('institute_id', $this->institute()->id)->where('source', 'centre')->first();
        abort_unless($f, 404);

        return $f;
    }
}
