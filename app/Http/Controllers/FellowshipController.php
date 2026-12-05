<?php

namespace App\Http\Controllers;

use App\Support\Fellowship;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Fellowship section (admin): fellows receive only a Fellowship Certificate and a
 * Fellowship ID Card, no marksheet. Every page opens inside the admin dashboard;
 * the certificate and card are shown there in a frame and printed from it.
 * Anyone can check a fellow through the QR code (public verify page).
 */
class FellowshipController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status');
        $fellows = DB::table('fellows')
            ->when($q !== '', function ($w) use ($q) {
                $like = '%' . addcslashes($q, '%_\\') . '%';
                $w->where(fn ($x) => $x->where('name', 'like', $like)->orWhere('fellow_no', 'like', $like)
                    ->orWhere('certificate_no', 'like', $like)->orWhere('membership_no', 'like', $like)
                    ->orWhere('mobile', 'like', $like)->orWhere('email', 'like', $like)->orWhere('field', 'like', $like));
            })
            ->when(in_array($status, ['active', 'revoked'], true), fn ($w) => $w->where('status', $status))
            ->orderByDesc('conferred_on')->orderByDesc('id')
            ->paginate(25)->withQueryString();
        $counts = DB::table('fellows')->selectRaw("COUNT(*) total, SUM(status = 'active') active, SUM(status = 'revoked') revoked")->first();

        return view('fellowship.index', compact('fellows', 'q', 'status', 'counts'));
    }

    public function create()
    {
        $s = Fellowship::settings();
        $fellow = (object) [
            'id' => null, 'name' => '', 'gender' => '', 'dob' => null, 'email' => '', 'mobile' => '', 'photo' => null,
            'fellowship_course' => '', 'field' => '', 'designation' => '', 'fellowship_type' => $s['fellowship_type'],
            'conferred_on' => now()->toDateString(), 'place_of_issue' => $s['place_of_issue'], 'certificate_valid' => 'Lifetime',
            'card_valid_until' => now()->addYears(max(1, (int) $s['card_years']))->toDateString(), 'membership_no' => '',
        ];

        return view('fellowship.form', ['fellow' => $fellow, 'courses' => Fellowship::courses()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $year = (int) Carbon::parse($data['conferred_on'])->format('Y');
        $id = DB::transaction(function () use ($data, $year, $request) {
            [$seq, $fellowNo, $certNo, $memberNo] = Fellowship::nextNumbers($year);
            $actor = $this->actor();

            return DB::table('fellows')->insertGetId($data + [
                'seq' => $seq, 'fellow_no' => $fellowNo, 'certificate_no' => $certNo,
                'membership_no' => ($data['membership_no'] ?? '') !== '' ? $data['membership_no'] : $memberNo,
                'verify_token' => Fellowship::newToken(),
                'photo' => $request->file('photo')->store('fellows', 'public'),
                'status' => 'active', 'created_by_type' => $actor[0], 'created_by' => $actor[1],
                'created_at' => now(), 'updated_at' => now(),
            ]);
        });

        return redirect()->route('fellowship-show', $id)->with('success', 'Fellow added. The certificate and ID card are ready below.');
    }

    public function show(int $id)
    {
        $fellow = $this->find($id);

        return view('fellowship.show', compact('fellow'));
    }

    public function edit(int $id)
    {
        return view('fellowship.form', ['fellow' => $this->find($id), 'courses' => Fellowship::courses()]);
    }

    public function update(Request $request, int $id)
    {
        $fellow = $this->find($id);
        $data = $this->validated($request, $fellow);
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('fellows', 'public');
            if ($fellow->photo && str_starts_with($fellow->photo, 'fellows/')) {
                Storage::disk('public')->delete($fellow->photo);
            }
        }
        if (($data['membership_no'] ?? '') === '') {
            unset($data['membership_no']);
        }
        DB::table('fellows')->where('id', $id)->update($data + ['updated_at' => now()]);

        return redirect()->route('fellowship-show', $id)->with('success', 'Fellow updated.');
    }

    /** Revoke (the QR page then says "revoked") or restore a fellowship. */
    public function status(Request $request, int $id)
    {
        $fellow = $this->find($id);
        if ($fellow->status === 'active') {
            $reason = trim((string) $request->validate(['reason' => 'required|string|max:255'])['reason']);
            DB::table('fellows')->where('id', $id)->update(['status' => 'revoked', 'revoked_reason' => $reason, 'updated_at' => now()]);
            $msg = 'Fellowship revoked. The QR code now shows it as revoked.';
        } else {
            DB::table('fellows')->where('id', $id)->update(['status' => 'active', 'revoked_reason' => null, 'updated_at' => now()]);
            $msg = 'Fellowship restored.';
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
        return view('fellowship.certificate', $this->documentData($this->find($id)));
    }

    /** The ID card as a printable page (front of a CR80 card, landscape). */
    public function idCard(int $id)
    {
        return view('fellowship.id-card', $this->documentData($this->find($id)));
    }

    /** Public: search by certificate number or Fellowship ID. */
    public function verify(Request $request)
    {
        $no = trim((string) $request->query('no', ''));
        $fellow = null;
        if ($no !== '') {
            $fellow = DB::table('fellows')->where('certificate_no', $no)->orWhere('fellow_no', $no)->first();
        }

        return view('fellowship.verify', ['no' => $no, 'fellow' => $fellow, 'searched' => $no !== '']);
    }

    /** Public: the page the QR code opens. */
    public function verifyShow(string $token)
    {
        $fellow = DB::table('fellows')->where('verify_token', $token)->first();

        return view('fellowship.verify', ['no' => $fellow->certificate_no ?? '', 'fellow' => $fellow, 'searched' => true]);
    }

    private function documentData(object $fellow): array
    {
        $s = Fellowship::settings();
        $signs = Fellowship::signatories();
        $cardSign = collect($signs)->firstWhere('slot', (int) $s['card_sign_slot']) ?? ($signs[0] ?? null);

        return [
            'fellow' => $fellow, 's' => $s, 'signatories' => $signs, 'cardSign' => $cardSign, 'stamp' => Fellowship::stamp(),
            'qr' => Fellowship::qrSvg(Fellowship::verifyUrl($fellow)), 'photo' => Fellowship::photoUrl($fellow),
            'org' => org_name('Globe Allied Healthcare Skill Council'), 'short' => strtoupper(org_short('GAHSC')),
            'address' => org_contact('address', 'Ground Floor, Right Side Block, 4 No. Debinibas Road, Motijheel, Telipukur, Dumdum, Kolkata, West Bengal, India'),
            'addressShort' => org_contact('address', 'Ground Floor, 4 Debinibas Road, Motijheel, Dumdum, Kolkata, West Bengal'),
            'email' => org_contact('email', 'globechealth@gmail.com'),
            'phone' => org_contact('phone', '+91 94327 19713'),
            'website' => org_contact('website', Fellowship::website()),
        ];
    }

    private function validated(Request $request, ?object $fellow = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'dob' => 'nullable|date|before:today',
            'email' => 'nullable|email|max:150',
            'mobile' => 'nullable|string|max:20',
            'photo' => [$fellow ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'fellowship_course' => 'nullable|string|max:200',
            'field' => 'required|string|max:200',
            'designation' => 'nullable|string|max:200',
            'fellowship_type' => 'required|string|max:200',
            'conferred_on' => 'required|date',
            'place_of_issue' => 'required|string|max:120',
            'certificate_valid' => 'required|string|max:60',
            'card_valid_until' => 'nullable|date|after:conferred_on',
            'membership_no' => ['nullable', 'string', 'max:40'],
        ], [], ['field' => 'field of excellence', 'conferred_on' => 'date of conferment']);
        unset($data['photo']);
        $data['membership_no'] = trim((string) ($data['membership_no'] ?? ''));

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
