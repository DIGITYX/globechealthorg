<?php

namespace App\Http\Controllers;

use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * ERP office registers (admin, HR or Accounts staff): visitors and assets.
 * Free: no outside service. QR labels are made on the server.
 */
class ErpOfficeController extends Controller
{
    private const TZ = 'Asia/Kolkata';
    public const PURPOSES = ['enquiry' => 'Admission enquiry', 'admission' => 'Admission / documents', 'meeting' => 'Meeting', 'exam' => 'Exam / result',
        'fees' => 'Fees / payment', 'interview' => 'Interview', 'delivery' => 'Delivery / courier', 'vendor' => 'Vendor / service', 'other' => 'Other'];
    public const ID_TYPES = ['' => 'Not checked', 'aadhaar' => 'Aadhaar', 'voter' => 'Voter ID', 'driving' => 'Driving licence', 'pan' => 'PAN', 'student' => 'Student ID', 'company' => 'Company ID', 'other' => 'Other'];
    public const ASSET_STATUSES = ['in_use' => 'In use', 'in_store' => 'In store', 'repair' => 'Under repair', 'dispose_requested' => 'Disposal requested', 'disposed' => 'Disposed'];
    public const CONDITIONS = ['good' => 'Good', 'fair' => 'Fair', 'poor' => 'Poor'];
    public const CATEGORIES = ['Computer / laptop', 'Printer / scanner', 'Projector / TV', 'Furniture', 'Lab equipment', 'Medical equipment', 'Electrical / AC', 'Vehicle', 'Books', 'Other'];
    public const PHONE_KEEP_DAYS = 180;

    // ================================================================ visitors

    public function visitors(Request $request)
    {
        $actor = ErpHrController::actor();
        $day = $this->date($request->query('date')) ?? Carbon::today(self::TZ);
        $q = trim((string) $request->query('q', ''));
        $list = DB::table('erp_visitors')
            ->when($q === '', fn ($x) => $x->where('visit_date', $day->toDateString()))
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('phone', 'like', "%$q%")->orWhere('pass_no', $q)->orWhere('to_meet', 'like', "%$q%"))->limit(200))
            ->orderByRaw("FIELD(status, 'in', 'expected', 'out', 'cancelled')")->orderByDesc('in_at')->orderByDesc('id')->get();
        $today = Carbon::today(self::TZ)->toDateString();
        $stats = [
            'inside' => DB::table('erp_visitors')->where('status', 'in')->count(),
            'today' => DB::table('erp_visitors')->where('visit_date', $today)->whereIn('status', ['in', 'out'])->count(),
            'expected' => DB::table('erp_visitors')->where('visit_date', $today)->where('status', 'expected')->count(),
            'month' => DB::table('erp_visitors')->where('visit_date', '>=', Carbon::today(self::TZ)->startOfMonth()->toDateString())->whereIn('status', ['in', 'out'])->sum('people'),
        ];

        return view('erp.office.visitors', compact('actor', 'list', 'day', 'q', 'stats') + ['purposes' => self::PURPOSES, 'idTypes' => self::ID_TYPES, 'today' => $today]);
    }

    public function visitorStore(Request $request)
    {
        $actor = ErpHrController::actor();
        $data = $request->validate([
            'name' => 'required|string|min:2|max:120', 'phone' => ['nullable', 'string', 'regex:/^(\+?91[\s\-]?)?[6-9]\d{9}$/'],
            'coming_from' => 'nullable|string|max:150', 'purpose' => ['required', Rule::in(array_keys(self::PURPOSES))], 'to_meet' => 'nullable|string|max:120',
            'people' => 'nullable|integer|min:1|max:50', 'id_seen' => ['nullable', Rule::in(array_keys(self::ID_TYPES))], 'note' => 'nullable|string|max:300',
            'expected_on' => 'nullable|date|after_or_equal:today',
        ], ['phone.regex' => 'Enter a valid 10-digit mobile number.']);
        $expected = !empty($data['expected_on']);
        $day = $expected ? Carbon::parse($data['expected_on'], self::TZ) : Carbon::today(self::TZ);
        $id = DB::transaction(function () use ($data, $expected, $day, $actor) {
            // Next number after the last pass issued for that day (a pre-registered visitor checked in early keeps its pass, so counting rows would clash).
            $prefix = 'V-' . $day->format('ymd') . '-';
            $last = DB::table('erp_visitors')->where('pass_no', 'like', $prefix . '%')->lockForUpdate()->pluck('pass_no')
                ->map(fn ($p) => (int) substr($p, strlen($prefix)))->max() ?? 0;
            $id = DB::table('erp_visitors')->insertGetId([
                'pass_no' => $prefix . str_pad((string) ($last + 1), 3, '0', STR_PAD_LEFT), 'name' => trim($data['name']), 'phone' => ($data['phone'] ?? null) ? preg_replace('/\D/', '', $data['phone']) : null,
                'coming_from' => $data['coming_from'] ?? null, 'purpose' => $data['purpose'], 'to_meet' => $data['to_meet'] ?? null, 'people' => $data['people'] ?? 1,
                'id_seen' => ($data['id_seen'] ?? '') ?: null, 'note' => $data['note'] ?? null, 'status' => $expected ? 'expected' : 'in',
                'visit_date' => $day->toDateString(), 'in_at' => $expected ? null : now('UTC'),
                'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now(),
            ]);

            return $id;
        });
        $this->audit($expected ? 'visitor.expected' : 'visitor.in', 'visitor:' . $id);

        return redirect()->route('erp-visitors', $expected ? ['date' => $day->toDateString()] : [])
            ->with('success', $expected ? 'Expected visit saved for ' . $day->format('d M Y') . '. Check them in when they arrive.' : trim($data['name']) . ' checked in.')
            ->with('visitor_slip', $id);
    }

    /** Check in (expected → in), check out, or cancel an expected visit. */
    public function visitorStatus(Request $request, int $id)
    {
        ErpHrController::actor();
        $v = DB::table('erp_visitors')->where('id', $id)->first();
        abort_unless($v, 404);
        $to = $request->validate(['to' => 'required|in:in,out,cancelled'])['to'];
        $ok = ['in' => ['expected'], 'out' => ['in'], 'cancelled' => ['expected']][$to];
        abort_unless(in_array($v->status, $ok, true), 409, 'This visitor cannot be moved to that state.');
        $upd = ['status' => $to, 'updated_at' => now()];
        if ($to === 'in') {
            $upd += ['in_at' => now('UTC'), 'visit_date' => Carbon::today(self::TZ)->toDateString()];
        } elseif ($to === 'out') {
            $upd['out_at'] = now('UTC');
        }
        DB::table('erp_visitors')->where('id', $id)->update($upd);
        $this->audit('visitor.' . $to, 'visitor:' . $id);

        return back()->with('success', $v->name . ' ' . ['in' => 'checked in', 'out' => 'checked out', 'cancelled' => '— visit cancelled'][$to] . '.');
    }

    public function visitorSlip(int $id)
    {
        ErpHrController::actor();
        $v = DB::table('erp_visitors')->where('id', $id)->first();
        abort_unless($v, 404);

        return view('erp.office.visitor-slip', ['v' => $v, 'purposes' => self::PURPOSES, 'qr' => $this->qr($v->pass_no)]);
    }

    public function visitorsCsv(Request $request)
    {
        ErpHrController::actor();
        $to = $this->date($request->query('to')) ?? Carbon::today(self::TZ);
        $from = $this->date($request->query('from')) ?? $to->copy()->startOfMonth();
        $rows = DB::table('erp_visitors')->whereBetween('visit_date', [$from->toDateString(), $to->toDateString()])->whereIn('status', ['in', 'out'])->orderBy('visit_date')->orderBy('in_at')->get();
        $this->audit('visitor.export', 'visitors', ['from' => $from->toDateString(), 'to' => $to->toDateString(), 'rows' => $rows->count()]);

        return $this->csv('visitors-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.csv',
            ['Pass', 'Date', 'Name', 'Phone', 'Coming from', 'Purpose', 'To meet', 'People', 'ID seen', 'In', 'Out', 'Note'],
            $rows->map(fn ($v) => [$v->pass_no, $v->visit_date, $v->name, $v->phone, $v->coming_from, self::PURPOSES[$v->purpose] ?? $v->purpose, $v->to_meet, $v->people,
                self::ID_TYPES[$v->id_seen ?? ''] ?? '', $this->ist($v->in_at), $this->ist($v->out_at), $v->note]));
    }

    /** Privacy: clear phone numbers of visits older than PHONE_KEEP_DAYS (runs daily). */
    public static function prunePhones(): int
    {
        return DB::table('erp_visitors')->whereNotNull('phone')->where('visit_date', '<', Carbon::today(self::TZ)->subDays(self::PHONE_KEEP_DAYS)->toDateString())->update(['phone' => null]);
    }

    // ================================================================ assets

    public function assets(Request $request)
    {
        $actor = ErpHrController::actor();
        $f = ['q' => trim((string) $request->query('q', '')), 'category' => (string) $request->query('category', ''), 'location' => (string) $request->query('location', ''),
            'status' => array_key_exists((string) $request->query('status'), self::ASSET_STATUSES) ? $request->query('status') : ''];
        $base = DB::table('erp_assets')
            ->when($f['q'] !== '', fn ($x) => $x->where(fn ($w) => $w->where('name', 'like', "%{$f['q']}%")->orWhere('code', 'like', "%{$f['q']}%")->orWhere('serial_no', 'like', "%{$f['q']}%")->orWhere('custodian', 'like', "%{$f['q']}%")))
            ->when($f['category'] !== '', fn ($x) => $x->where('category', $f['category']))
            ->when($f['location'] !== '', fn ($x) => $x->where('location', $f['location']))
            ->when($f['status'] !== '', fn ($x) => $x->where('status', $f['status']), fn ($x) => $x->where('status', '!=', 'disposed'));
        if ($request->query('export') === 'csv') {
            $rows = (clone $base)->orderBy('code')->get();
            $this->audit('asset.export', 'assets', ['rows' => $rows->count()]);

            return $this->csv('assets-' . now(self::TZ)->format('Ymd') . '.csv',
                ['Code', 'Name', 'Category', 'Brand / model', 'Serial no.', 'Location', 'Custodian', 'Qty', 'Purchased', 'Vendor', 'Cost', 'Book value', 'Warranty until', 'Next service', 'Status', 'Condition'],
                $rows->map(fn ($a) => [$a->code, $a->name, $a->category, $a->brand_model, $a->serial_no, $a->location, $a->custodian, $a->quantity, $a->purchase_date, $a->vendor,
                    $a->cost, self::bookValue($a), $a->warranty_until, $a->next_service_on, self::ASSET_STATUSES[$a->status] ?? $a->status, self::CONDITIONS[$a->condition] ?? $a->condition]));
        }
        $assets = (clone $base)->orderBy('code')->paginate(50)->withQueryString();
        $soon = Carbon::today(self::TZ)->addDays(30)->toDateString();
        $live = DB::table('erp_assets')->where('status', '!=', 'disposed');
        $all = (clone $live)->get(['cost', 'quantity', 'purchase_date', 'life_years', 'status']);
        $stats = [
            'count' => $all->sum('quantity'), 'cost' => $all->sum(fn ($a) => (float) $a->cost), 'book' => $all->sum(fn ($a) => self::bookValue($a) ?? 0),
            'repair' => (clone $live)->where('status', 'repair')->count(), 'dispose' => DB::table('erp_assets')->where('status', 'dispose_requested')->count(),
            'warranty' => (clone $live)->whereNotNull('warranty_until')->whereBetween('warranty_until', [Carbon::today(self::TZ)->toDateString(), $soon])->count(),
            'service' => (clone $live)->whereNotNull('next_service_on')->where('next_service_on', '<=', $soon)->count(),
        ];

        return view('erp.office.assets', compact('actor', 'assets', 'f', 'stats') + $this->assetOptions());
    }

    public function assetStore(Request $request)
    {
        $actor = ErpHrController::actor();
        $data = $this->assetData($request);
        $bill = $request->hasFile('bill') ? $request->file('bill')->store('erp-assets', 'local') : null;
        $id = DB::transaction(function () use ($data, $bill, $actor) {
            $id = DB::table('erp_assets')->insertGetId(array_merge($data, ['code' => $data['code'] ?: 'TMP-' . bin2hex(random_bytes(6)), 'bill_path' => $bill, 'status' => 'in_use',
                'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now()]));
            if (!$data['code']) {
                DB::table('erp_assets')->where('id', $id)->update(['code' => 'AST-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT)]);
            }
            $this->event($id, 'added', 'Added to the register', null, $actor);

            return $id;
        });
        $this->audit('asset.added', 'asset:' . $id);

        return redirect()->route('erp-asset', $id)->with('success', 'Asset added. Print its QR label and stick it on the item.');
    }

    public function asset(int $id)
    {
        $actor = ErpHrController::actor();
        $a = DB::table('erp_assets')->where('id', $id)->first();
        abort_unless($a, 404);
        $events = DB::table('erp_asset_events')->where('erp_asset_id', $id)->orderByDesc('id')->get();

        return view('erp.office.asset', compact('actor', 'a', 'events') + ['book' => self::bookValue($a), 'repairCost' => $events->whereIn('type', ['repair', 'service'])->sum('cost')] + $this->assetOptions());
    }

    public function assetUpdate(Request $request, int $id)
    {
        $actor = ErpHrController::actor();
        $a = DB::table('erp_assets')->where('id', $id)->first();
        abort_unless($a && $a->status !== 'disposed', 404);
        $data = $this->assetData($request, $id);
        $data['code'] = $data['code'] ?: $a->code;
        if ($request->hasFile('bill')) {
            $data['bill_path'] = $request->file('bill')->store('erp-assets', 'local');
        }
        $changed = collect($data)->filter(fn ($v, $k) => $k !== 'bill_path' && (string) ($a->{$k} ?? '') !== (string) ($v ?? ''))->keys();
        DB::table('erp_assets')->where('id', $id)->update($data + ['updated_at' => now()]);
        if ($changed->contains('location') || $changed->contains('custodian')) {
            $this->event($id, 'moved', trim(($changed->contains('location') ? 'Location: ' . ($a->location ?: '—') . ' → ' . ($data['location'] ?: '—') . '. ' : '')
                . ($changed->contains('custodian') ? 'Custodian: ' . ($a->custodian ?: '—') . ' → ' . ($data['custodian'] ?: '—') . '.' : '')), null, $actor);
        }
        $other = $changed->diff(['location', 'custodian']);
        if ($other->isNotEmpty()) {
            $this->event($id, 'edited', 'Changed: ' . $other->map(fn ($k) => str_replace('_', ' ', $k))->implode(', '), null, $actor);
        }
        $this->audit('asset.edited', 'asset:' . $id, ['fields' => $changed->values()->all()]);

        return back()->with('success', 'Saved.');
    }

    /** Repair / service log, status change, disposal request, and (admin) disposal decision. */
    public function assetEvent(Request $request, int $id)
    {
        $actor = ErpHrController::actor();
        $a = DB::table('erp_assets')->where('id', $id)->first();
        abort_unless($a && $a->status !== 'disposed', 404);
        $data = $request->validate([
            'type' => 'required|in:repair,service,status,dispose_request,dispose_approve,dispose_reject',
            'note' => 'required_if:type,repair,dispose_request,dispose_reject|nullable|string|max:300', 'cost' => 'nullable|numeric|min:0|max:99999999',
            'status' => ['required_if:type,status', 'nullable', Rule::in(['in_use', 'in_store', 'repair'])], 'next_service_on' => 'nullable|date',
            'condition' => ['nullable', Rule::in(array_keys(self::CONDITIONS))],
        ], ['note.required_if' => 'Write a short note.']);
        $data += ['note' => null, 'cost' => null, 'status' => null, 'next_service_on' => null, 'condition' => null];
        $t = $data['type'];
        $upd = [];
        $msg = 'Saved.';
        if (in_array($t, ['dispose_approve', 'dispose_reject'], true)) {
            abort_unless($actor['type'] === 'admin', 403, 'Only the admin approves a disposal.');
            abort_unless($a->status === 'dispose_requested', 409, 'No disposal is waiting.');
            if ($t === 'dispose_approve') {
                $upd = ['status' => 'disposed', 'disposed_at' => now('UTC'), 'disposal_note' => trim(($a->disposal_note ?? '') . ($data['note'] ? ' / Approved: ' . $data['note'] : ''), ' /')];
                $this->event($id, 'disposed', 'Disposal approved' . ($data['note'] ? ': ' . $data['note'] : ''), $data['cost'] ?? null, $actor);
                $msg = 'Disposal approved. The asset stays in the records as disposed.';
            } else {
                $upd = ['status' => 'in_store'];
                $this->event($id, 'status', 'Disposal not approved: ' . $data['note'], null, $actor);
                $msg = 'Disposal not approved; the asset is back in store.';
            }
        } elseif ($t === 'dispose_request') {
            abort_if($a->status === 'dispose_requested', 409, 'A disposal is already waiting for the admin.');
            $upd = ['status' => 'dispose_requested', 'disposal_note' => 'Requested by ' . $actor['name'] . ': ' . $data['note']];
            $this->event($id, 'dispose_request', $data['note'], null, $actor);
            \App\Support\Notify::admin('Asset disposal to approve: ' . $a->code, $a->name . ' — ' . $data['note'], route('admindashboard') . '#open=' . rawurlencode(parse_url(route('erp-asset', $id), PHP_URL_PATH)), 'box-seam');
            $msg = 'Disposal requested. The admin has to approve it.';
        } elseif ($t === 'status') {
            abort_if($a->status === 'dispose_requested' && $actor['type'] !== 'admin', 409, 'A disposal is waiting for the admin.');
            $upd = ['status' => $data['status']];
            $this->event($id, 'status', (self::ASSET_STATUSES[$a->status] ?? $a->status) . ' → ' . self::ASSET_STATUSES[$data['status']] . ($data['note'] ? '. ' . $data['note'] : ''), null, $actor);
        } else {
            $this->event($id, $t, $data['note'] ?: ($t === 'service' ? 'Serviced' : 'Repaired'), $data['cost'] ?? null, $actor);
            if ($t === 'repair' && $a->status === 'repair') {
                $upd['status'] = 'in_use';
            }
            if (!empty($data['next_service_on'])) {
                $upd['next_service_on'] = $data['next_service_on'];
            }
        }
        if (!empty($data['condition'])) {
            $upd['condition'] = $data['condition'];
        }
        if ($upd) {
            DB::table('erp_assets')->where('id', $id)->update($upd + ['updated_at' => now()]);
        }
        $this->audit('asset.' . $t, 'asset:' . $id, array_filter(['cost' => $data['cost'] ?? null]));

        return back()->with('success', $msg);
    }

    public function assetLabels(Request $request)
    {
        ErpHrController::actor();
        $ids = collect(explode(',', (string) $request->query('ids')))->map(fn ($v) => (int) $v)->filter()->take(200);
        $assets = DB::table('erp_assets')->whereIn('id', $ids)->orderBy('code')->get();
        abort_if($assets->isEmpty(), 404);

        $assets->each(function ($a) {
            $a->qr = $this->qr(route('erp-asset', $a->id));
        });

        return view('erp.office.asset-labels', ['assets' => $assets]);
    }

    public function assetBill(int $id)
    {
        ErpHrController::actor();
        $a = DB::table('erp_assets')->where('id', $id)->first();
        abort_unless($a && $a->bill_path && Storage::disk('local')->exists($a->bill_path), 404);

        return response()->file(Storage::disk('local')->path($a->bill_path), ['X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, max-age=300']);
    }

    /** Straight-line estimate: cost × (1 − age / life), never below 0. Null without cost or date. */
    public static function bookValue(object $a): ?float
    {
        if ($a->cost === null || !$a->purchase_date) {
            return null;
        }
        $years = Carbon::parse($a->purchase_date)->floatDiffInYears(Carbon::today(self::TZ));
        $life = max(1, (int) ($a->life_years ?: 5));

        return round(max(0, (float) $a->cost * (1 - $years / $life)), 2);
    }

    // ================================================================ helpers

    private function assetData(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'code' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9\/\-_.]+$/', Rule::unique('erp_assets', 'code')->ignore($id)],
            'name' => 'required|string|min:2|max:150', 'category' => 'required|string|max:60', 'brand_model' => 'nullable|string|max:150', 'serial_no' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:150', 'custodian' => 'nullable|string|max:120', 'quantity' => 'nullable|integer|min:1|max:10000',
            'purchase_date' => 'nullable|date|before_or_equal:today', 'vendor' => 'nullable|string|max:150', 'cost' => 'nullable|numeric|min:0|max:9999999999',
            'life_years' => 'nullable|integer|min:1|max:50', 'warranty_until' => 'nullable|date', 'next_service_on' => 'nullable|date',
            'condition' => ['nullable', Rule::in(array_keys(self::CONDITIONS))], 'notes' => 'nullable|string|max:500', 'bill' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], ['code.regex' => 'The code may use letters, numbers and / - _ . only.']);
        unset($data['bill']);
        $data['code'] = ($data['code'] ?? null) ? strtoupper(trim($data['code'])) : null;
        $data['quantity'] ??= 1;
        $data['life_years'] ??= 5;
        $data['condition'] ??= 'good';

        return $data;
    }

    private function assetOptions(): array
    {
        return [
            'statuses' => self::ASSET_STATUSES, 'conditions' => self::CONDITIONS,
            'categories' => collect(self::CATEGORIES)->merge(DB::table('erp_assets')->distinct()->pluck('category'))->unique()->sort()->values(),
            'locations' => DB::table('erp_assets')->whereNotNull('location')->distinct()->orderBy('location')->pluck('location'),
        ];
    }

    private function event(int $assetId, string $type, ?string $note, $cost, array $actor): void
    {
        DB::table('erp_asset_events')->insert(['erp_asset_id' => $assetId, 'type' => $type, 'note' => $note ? mb_substr($note, 0, 300) : null, 'cost' => $cost,
            'actor_type' => $actor['type'], 'actor_id' => $actor['id'], 'actor_name' => $actor['name'], 'created_at' => now('UTC')]);
    }

    private function qr(string $text): string
    {
        return (new QRCode(new QROptions(['outputInterface' => QRGdImagePNG::class, 'outputBase64' => true, 'scale' => 4, 'quietzoneSize' => 1])))->render($text);
    }

    private function csv(string $name, array $head, $rows)
    {
        return response()->streamDownload(function () use ($head, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $head);
            foreach ($rows as $r) {
                fputcsv($out, array_map(fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : $v, $r));
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function date($v): ?Carbon
    {
        try {
            return is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? Carbon::parse($v, self::TZ) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function ist(?string $utc): string
    {
        return $utc ? Carbon::parse($utc, 'UTC')->tz(self::TZ)->format('d-m-Y h:i A') : '';
    }

    private function audit(string $action, string $subject, array $meta = []): void
    {
        $actor = ErpHrController::actor();
        DB::table('exam_audit_logs')->insert(['actor_type' => $actor['type'] ?? 'system', 'actor_id' => $actor['id'] ?? null, 'action' => $action, 'subject' => $subject,
            'meta' => $meta ? json_encode($meta) : null, 'ip' => request()->ip(), 'created_at' => now('UTC')]);
    }
}
