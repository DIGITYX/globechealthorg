<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientWalletBalanceException;
use App\Support\Fellowship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Fellowship section (admin). Fellows receive only a Fellowship Certificate and a Fellowship
 * ID Card, no marksheet. Applications come in three ways, like New Students:
 *   online (website, with payment details) · centre (wallet charged on approval) · admin entry (approved at once).
 * Pending applications are approved or rejected here; approval gives the numbers and QR link.
 * Every page opens inside the admin dashboard; the certificate and card are printed from a frame.
 */
class FellowshipController extends Controller
{
    public const STATUSES = ['pending' => 'Pending', 'active' => 'Approved', 'rejected' => 'Rejected', 'revoked' => 'Revoked'];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = array_key_exists((string) $request->query('status'), self::STATUSES) ? $request->query('status') : null;
        $source = array_key_exists((string) $request->query('source'), Fellowship::SOURCES) ? $request->query('source') : null;
        $fellows = DB::table('fellows')
            ->when($q !== '', function ($w) use ($q) {
                $like = '%' . addcslashes($q, '%_\\') . '%';
                $w->where(fn ($x) => $x->where('name', 'like', $like)->orWhere('fellow_no', 'like', $like)->orWhere('application_no', 'like', $like)
                    ->orWhere('certificate_no', 'like', $like)->orWhere('membership_no', 'like', $like)->orWhere('institute_name', 'like', $like)
                    ->orWhere('mobile', 'like', $like)->orWhere('email', 'like', $like)->orWhere('field', 'like', $like));
            })
            ->when($status, fn ($w) => $w->where('status', $status))
            ->when($source, fn ($w) => $w->where('source', $source))
            ->orderByRaw("status = 'pending' DESC")->orderByDesc('id')
            ->paginate(25)->withQueryString();
        $counts = DB::table('fellows')->selectRaw("COUNT(*) total, SUM(status = 'pending') pending, SUM(status = 'active') active, SUM(status = 'rejected') rejected, SUM(status = 'revoked') revoked")->first();

        return view('fellowship.index', compact('fellows', 'q', 'status', 'source', 'counts'));
    }

    /** Admin entry: the office adds a fellow directly; approved at once, no fee. */
    public function create()
    {
        $s = Fellowship::settings();
        $fellow = (object) [
            'id' => null, 'status' => 'new', 'source' => 'admin', 'name' => '', 'gender' => '', 'dob' => null, 'email' => '', 'mobile' => '', 'address' => '', 'photo' => null, 'cv_document' => null,
            'fellowship_course' => '', 'field' => '', 'designation' => '', 'qualification' => '', 'organisation' => '', 'experience_years' => null,
            'fellowship_type' => $s['fellowship_type'], 'conferred_on' => now()->toDateString(), 'place_of_issue' => $s['place_of_issue'], 'certificate_valid' => 'Lifetime',
            'card_valid_until' => now()->addYears(max(1, (int) $s['card_years']))->subDay()->toDateString(), 'membership_no' => '',
        ];

        return view('fellowship.form', ['fellow' => $fellow, 'courses' => Fellowship::courses()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $actor = $this->actor();
        $id = DB::table('fellows')->insertGetId($data + [
            'application_no' => Fellowship::newApplicationNo(), 'source' => 'admin',
            'photo' => $request->file('photo')->store('fellows', 'public'),
            'signature' => $request->hasFile('signature') ? $request->file('signature')->store('fellows', 'public') : null,
            'aadhaar_doc' => $request->hasFile('aadhaar_doc') ? $request->file('aadhaar_doc')->store('fellowship_docs', 'public') : null,
            'cv_document' => $request->hasFile('cv_document') ? $request->file('cv_document')->store('fellowship_docs', 'public') : null,
            'payment_mode' => 'none', 'status' => 'pending', 'created_by_type' => $actor[0], 'created_by' => $actor[1],
            'created_at' => now(), 'updated_at' => now(),
        ]);
        Fellowship::approve((object) ['id' => $id], 'admin', $actor[1]);

        return redirect()->route('fellowship-show', $id)->with('success', 'Fellow added. The certificate and ID card are ready below.');
    }

    public function show(int $id)
    {
        $fellow = $this->find($id);
        $centreFee = null;
        $wallet = null;
        if ($fellow->source === 'centre' && $fellow->institute_id && $fellow->status === 'pending') {
            $centreFee = Fellowship::centreFee(\App\Models\AddInstitute::find($fellow->institute_id), $fellow->fellowship_course);
            $wallet = (float) DB::table('institute_wallets')->where('institute_id', $fellow->institute_id)->value('balance');
        }

        return view('fellowship.show', compact('fellow', 'centreFee', 'wallet'));
    }

    public function edit(int $id)
    {
        return view('fellowship.form', ['fellow' => $this->find($id), 'courses' => Fellowship::courses()]);
    }

    public function update(Request $request, int $id)
    {
        $fellow = $this->find($id);
        $data = $this->validated($request, $fellow);
        foreach (['photo' => 'fellows', 'signature' => 'fellows', 'aadhaar_doc' => 'fellowship_docs', 'cv_document' => 'fellowship_docs'] as $field => $dir) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store($dir, 'public');
                if ($fellow->{$field} && str_starts_with($fellow->{$field}, $dir . '/')) {
                    Storage::disk('public')->delete($fellow->{$field});
                }
            }
        }
        if (($data['membership_no'] ?? '') === '' || !Fellowship::issued($fellow)) {
            unset($data['membership_no']);
        }
        DB::table('fellows')->where('id', $id)->update($data + ['updated_at' => now()]);

        return redirect()->route('fellowship-show', $id)->with('success', 'Saved.');
    }

    /** Approve a pending application (centre: the wallet is charged first). */
    public function approve(int $id)
    {
        $fellow = $this->find($id);
        if ($fellow->status !== 'pending') {
            return redirect()->route('fellowship-show', $id)->with('failed', 'Only a pending application can be approved.');
        }
        try {
            Fellowship::approve($fellow, 'admin', $this->actor()[1]);
        } catch (InsufficientWalletBalanceException $e) {
            $bal = (float) DB::table('institute_wallets')->where('institute_id', $fellow->institute_id)->value('balance');
            $fee = Fellowship::centreFee(\App\Models\AddInstitute::find($fellow->institute_id), $fellow->fellowship_course);

            return redirect()->route('fellowship-show', $id)->with('failed', "The centre's wallet is short (balance ₹" . number_format($bal, 2) . ', fee ₹' . number_format($fee, 2) . '). Ask the centre to top up, then approve again. Nothing was saved.');
        }
        Fellowship::mailDecision($fellow, true);

        return redirect()->route('fellowship-show', $id)->with('success', 'Approved. The Fellowship ID, certificate and ID card are ready.');
    }

    public function reject(Request $request, int $id)
    {
        $fellow = $this->find($id);
        $reason = trim((string) $request->validate(['reason' => 'required|string|max:255'])['reason']);
        if ($fellow->status !== 'pending') {
            return redirect()->route('fellowship-show', $id)->with('failed', 'Only a pending application can be rejected.');
        }
        DB::table('fellows')->where('id', $id)->update(['status' => 'rejected', 'reject_reason' => $reason, 'updated_at' => now()]);
        Fellowship::mailDecision($fellow, false);

        return redirect()->route('fellowship-show', $id)->with('success', 'Application rejected.');
    }

    /** A rejected application back to pending (e.g. rejected by mistake). */
    public function reopen(int $id)
    {
        $fellow = $this->find($id);
        if ($fellow->status === 'rejected') {
            DB::table('fellows')->where('id', $id)->update(['status' => 'pending', 'reject_reason' => null, 'updated_at' => now()]);
        }

        return redirect()->route('fellowship-show', $id)->with('success', 'Application is pending again.');
    }

    /** Revoke (the QR page then says "revoked") or restore an approved fellowship. */
    public function status(Request $request, int $id)
    {
        $fellow = $this->find($id);
        if ($fellow->status === 'active') {
            $reason = trim((string) $request->validate(['reason' => 'required|string|max:255'])['reason']);
            DB::table('fellows')->where('id', $id)->update(['status' => 'revoked', 'revoked_reason' => $reason, 'updated_at' => now()]);
            $msg = 'Fellowship revoked. The QR code now shows it as revoked.';
        } elseif ($fellow->status === 'revoked') {
            DB::table('fellows')->where('id', $id)->update(['status' => 'active', 'revoked_reason' => null, 'updated_at' => now()]);
            $msg = 'Fellowship restored.';
        } else {
            return redirect()->route('fellowship-show', $id);
        }

        return redirect()->route('fellowship-show', $id)->with('success', $msg);
    }

    public function settings()
    {
        return view('fellowship.settings', ['s' => Fellowship::settings(), 'signatories' => Fellowship::signatories(), 'stamp' => Fellowship::stamp()]);
    }

    public function saveSettings(Request $request)
    {
        $rules = [
            'tagline' => 'required|string|max:200', 'fellowship_type' => 'required|string|max:200',
            'place_of_issue' => 'required|string|max:120', 'card_years' => 'required|integer|min:1|max:20',
            'badge_text' => 'required|string|max:60', 'card_motto' => 'required|string|max:120',
            'card_sign_slot' => 'required|in:1,2,3',
        ];
        for ($i = 1; $i <= Fellowship::SIGNATORY_SLOTS; $i++) {
            $rules["sign_{$i}_name"] = 'nullable|string|max:100';
            $rules["sign_{$i}_title"] = 'nullable|string|max:100';
            $rules["sign_{$i}_image"] = 'nullable|image|mimes:png,jpg,jpeg,webp|max:1024';
            $rules["sign_{$i}_clear"] = 'nullable|boolean';
        }
        $data = $request->validate($rules);
        $old = Fellowship::settings();
        foreach (array_keys(Fellowship::defaults()) as $key) {
            if (preg_match('/^sign_(\d)_image$/', $key, $m)) {
                $i = $m[1];
                if ($request->hasFile($key)) {
                    Fellowship::put($key, $request->file($key)->store('fellows/signs', 'public'));
                } elseif (!empty($data["sign_{$i}_clear"])) {
                    Fellowship::put($key, '');
                } else {
                    continue;
                }
                if ($old[$key] && str_starts_with($old[$key], 'fellows/signs/')) {
                    Storage::disk('public')->delete($old[$key]);
                }
                continue;
            }
            Fellowship::put($key, trim((string) ($data[$key] ?? '')));
        }

        return redirect()->route('fellowship-settings')->with('success', 'Fellowship settings saved.');
    }

    /** The certificate as a printable page (A4 portrait); shown in a frame on the fellow's page. */
    public function certificate(int $id)
    {
        $f = $this->find($id);
        abort_unless(Fellowship::issued($f), 404);

        return view('fellowship.certificate', Fellowship::documentData($f));
    }

    /** The ID card as a printable page (front of a CR80 card, landscape). */
    public function idCard(int $id)
    {
        $f = $this->find($id);
        abort_unless(Fellowship::issued($f), 404);

        return view('fellowship.id-card', Fellowship::documentData($f));
    }

    /** Public: search by certificate number or Fellowship ID. */
    public function verify(Request $request)
    {
        $no = trim((string) $request->query('no', ''));
        $fellow = null;
        if ($no !== '') {
            $fellow = DB::table('fellows')->whereIn('status', ['active', 'revoked'])
                ->where(fn ($w) => $w->where('certificate_no', $no)->orWhere('fellow_no', $no))->first();
        }

        return view('fellowship.verify', ['no' => $no, 'fellow' => $fellow, 'searched' => $no !== '']);
    }

    /** Public: the page the QR code opens. */
    public function verifyShow(string $token)
    {
        $fellow = DB::table('fellows')->whereIn('status', ['active', 'revoked'])->where('verify_token', $token)->first();

        return view('fellowship.verify', ['no' => $fellow->certificate_no ?? '', 'fellow' => $fellow, 'searched' => true]);
    }

    private function validated(Request $request, ?object $fellow = null): array
    {
        $rules = Fellowship::applicantRules(!$fellow) + [
            'fellowship_type' => 'required|string|max:200',
            'conferred_on' => 'nullable|date',
            'place_of_issue' => 'nullable|string|max:120',
            'certificate_valid' => 'required|string|max:60',
            'card_valid_until' => 'nullable|date|after:conferred_on',
            'membership_no' => ['nullable', 'string', 'max:40'],
        ];
        $rules['mobile'] = ['nullable', 'regex:/^[0-9+\-\s]{10,15}$/'];   // the office may not have it
        $data = $request->validate($rules, [], Fellowship::applicantLabels() + ['conferred_on' => 'date of conferment']);
        $data = Fellowship::applicantColumns($data);
        $data['membership_no'] = trim((string) ($data['membership_no'] ?? ''));
        if (!$fellow) {
            $data['conferred_on'] = $data['conferred_on'] ?? now()->toDateString();
            $data['place_of_issue'] = $data['place_of_issue'] ?? Fellowship::settings()['place_of_issue'];
        }

        return $data;
    }

    private function find(int $id): object
    {
        $f = DB::table('fellows')->where('id', $id)->first();
        abort_unless($f, 404);

        return $f;
    }

    private function actor(): array
    {
        $u = Auth::guard('admin')->user();

        return $u ? ['admin', $u->getAuthIdentifier()] : [null, null];
    }
}
