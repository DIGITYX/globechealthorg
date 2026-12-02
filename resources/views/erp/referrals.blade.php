<x-panel-page title="ERP — Student referrals" :back="route('erp-fees')" back-label="Fees & Accounts">
    @php
        $inr = fn ($v) => \App\Services\FeeService::inr($v);
        $tabs = ['pending' => 'Waiting', 'approved' => 'To be paid', 'paid' => 'Paid', 'rejected' => 'Not eligible', 'all' => 'All', 'rates' => 'Amount per course'];
    @endphp
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3"><div class="pp-card h-100"><div class="small text-muted">To be paid</div><div class="fs-5 fw-bold" style="color:{{ brand('primary', '#7A0202') }}">{{ $inr($owed) }}</div></div></div>
        <div class="col-6 col-md-3"><div class="pp-card h-100"><div class="small text-muted">Paid so far</div><div class="fs-5 fw-bold" style="color:#1d7a3a">{{ $inr($paid) }}</div></div></div>
        <div class="col-12 col-md-6"><div class="pp-card h-100 small">A student's referral code is their <strong>enrollment number</strong>. Online applicants enter it on the admission form (or open the student's share link). For office or study-centre admissions, record the referral below. Approve once the new student is enrolled, then pay.</div></div>
    </div>
    <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach($tabs as $k => $label)
            <a href="{{ route('erp-referrals', array_filter(['tab' => $k, 'q' => $k === 'rates' ? null : $q])) }}" class="btn btn-sm {{ $tab === $k ? 'btn-brand' : 'btn-outline-secondary' }}">{{ $label }}@if(!in_array($k, ['rates'], true)) <span class="badge text-bg-secondary ms-1">{{ $k === 'all' ? $counts->sum() : ($counts[$k] ?? 0) }}</span>@endif</a>
        @endforeach
    </div>

    @if($tab === 'rates')
        <div class="pp-card">
            <h2>Referral amount per course</h2>
            <p class="small text-muted">The student who refers gets this amount when the new student of this course is enrolled. Leave 0 for no reward.</p>
            <form method="POST" action="{{ route('erp-referral-rates') }}">
                @csrf
                <div class="table-responsive"><table class="table table-sm align-middle">
                    <thead><tr><th scope="col">Course</th><th scope="col" style="width:180px">Amount (₹)</th></tr></thead>
                    <tbody>
                    @foreach($courses as $i => $c)
                        <tr><td><label for="rate-{{ $i }}" class="mb-0">{{ $c }}</label></td><td><input type="number" min="0" max="100000" step="1" class="form-control form-control-sm" id="rate-{{ $i }}" name="rate[{{ $c }}]" value="{{ isset($rates[$c]) ? (float) $rates[$c] : '' }}" placeholder="0"></td></tr>
                    @endforeach
                    </tbody>
                </table></div>
                <button class="btn btn-brand" type="submit">Save amounts</button>
            </form>
        </div>
    @else
        <details class="pp-card mb-3" @if($errors->any() || session('failed')) open @endif>
            <summary class="fw-bold" style="color:{{ brand('primary', '#7A0202') }};cursor:pointer">Record a referral (office / study-centre admission)</summary>
            <form method="POST" action="{{ route('erp-referral-store') }}" class="row g-2 align-items-end mt-2">
                @csrf
                <div class="col-12 col-md-4"><label class="form-label small mb-1" for="rf-a">Referred by (enrollment no. = code)</label><input class="form-control form-control-sm" id="rf-a" name="referrer" value="{{ old('referrer') }}" required maxlength="100"></div>
                <div class="col-12 col-md-4"><label class="form-label small mb-1" for="rf-b">New student's enrollment no.</label><input class="form-control form-control-sm" id="rf-b" name="referred" value="{{ old('referred') }}" required maxlength="100"></div>
                <div class="col-12 col-md-2"><label class="form-label small mb-1" for="rf-n">Note</label><input class="form-control form-control-sm" id="rf-n" name="note" value="{{ old('note') }}" maxlength="250"></div>
                <div class="col-12 col-md-2"><button class="btn btn-sm btn-brand w-100" type="submit">Record</button></div>
            </form>
        </details>
        <div class="pp-card">
            <form method="GET" action="{{ route('erp-referrals') }}" class="d-flex gap-2 mb-3" style="max-width:460px"><input type="hidden" name="tab" value="{{ $tab }}"><label class="visually-hidden" for="rq">Search</label><input class="form-control form-control-sm" id="rq" name="q" value="{{ $q }}" placeholder="Name, enrollment or application no."><button class="btn btn-sm btn-brand" type="submit">Search</button></form>
            @forelse($rows as $r)
                <div class="border rounded p-2 mb-2 small">
                    <div class="d-flex flex-wrap gap-2 align-items-start">
                        <div class="me-auto">
                            <div><strong>{{ $r->referrer_name ?: '—' }}</strong> ({{ $r->referrer_enrollment }}) <i class="bi bi-arrow-right mx-1" aria-label="referred"></i> <strong>{{ $r->referred_name ?: '—' }}</strong> ({{ $r->referred_enrollment ?: 'application ' . $r->referred_application_no }})</div>
                            <div class="text-muted">{{ $r->course_name ?: '—' }} · {{ $r->channel === 'online_form' ? 'Online form' : 'Office' }} · {{ \Illuminate\Support\Carbon::parse($r->created_at)->format('d M Y') }}@if($r->referred_phone) · {{ $r->referred_phone }}@endif</div>
                            @if($r->note)<div class="text-muted">Note: {{ $r->note }}</div>@endif
                            @if($r->status === 'paid')<div class="text-success">Paid {{ $inr($r->amount) }} on {{ \Illuminate\Support\Carbon::parse($r->paid_on)->format('d M Y') }} ({{ $modes[$r->pay_mode] ?? $r->pay_mode }}{{ $r->pay_reference ? ', ' . $r->pay_reference : '' }})</div>@endif
                        </div>
                        <span class="badge {{ ['pending' => 'text-bg-warning', 'approved' => 'text-bg-primary', 'paid' => 'text-bg-success', 'rejected' => 'text-bg-secondary'][$r->status] ?? 'text-bg-light' }}">{{ $statuses[$r->status] ?? $r->status }}@if($r->status === 'approved') · {{ $inr($r->amount) }}@endif</span>
                    </div>
                    @if($r->status === 'pending')
                        <div class="d-flex flex-wrap gap-2 mt-2 align-items-center">
                            @if($r->enrolled)
                                <form method="POST" action="{{ route('erp-referral-approve', $r->id) }}" class="d-flex gap-1 align-items-center">@csrf<label class="visually-hidden" for="amt-{{ $r->id }}">Amount</label><input type="number" min="0" step="1" class="form-control form-control-sm" style="width:110px" id="amt-{{ $r->id }}" name="amount" value="{{ (float) ($rates[$r->course_name] ?? 0) }}" required><button class="btn btn-sm btn-brand" type="submit">Approve</button></form>
                            @else
                                <span class="text-muted">{{ ($r->app_rejected ?? false) ? 'Admission rejected.' : 'Waiting for the admission to be approved.' }}</span>
                            @endif
                            <details><summary class="btn btn-sm btn-outline-secondary">Not eligible</summary><form method="POST" action="{{ route('erp-referral-reject', $r->id) }}" class="d-flex gap-1 mt-1">@csrf<label class="visually-hidden" for="rn-{{ $r->id }}">Reason</label><input class="form-control form-control-sm" id="rn-{{ $r->id }}" name="note" required maxlength="250" placeholder="Reason"><button class="btn btn-sm btn-outline-danger" type="submit">Save</button></form></details>
                        </div>
                    @elseif($r->status === 'approved')
                        <form method="POST" action="{{ route('erp-referral-pay', $r->id) }}" class="d-flex flex-wrap gap-1 mt-2 align-items-center">
                            @csrf
                            <label class="visually-hidden" for="pd-{{ $r->id }}">Paid on</label><input type="date" class="form-control form-control-sm" style="width:150px" id="pd-{{ $r->id }}" name="paid_on" value="{{ now('Asia/Kolkata')->toDateString() }}" max="{{ now('Asia/Kolkata')->toDateString() }}" required>
                            <label class="visually-hidden" for="pm-{{ $r->id }}">Mode</label><select class="form-select form-select-sm" style="width:140px" id="pm-{{ $r->id }}" name="pay_mode">@foreach($modes as $k => $m)<option value="{{ $k }}">{{ $m }}</option>@endforeach</select>
                            <label class="visually-hidden" for="pr-{{ $r->id }}">Reference</label><input class="form-control form-control-sm" style="width:150px" id="pr-{{ $r->id }}" name="pay_reference" placeholder="UTR / reference" maxlength="120">
                            <button class="btn btn-sm btn-success" type="submit">Mark paid {{ $inr($r->amount) }}</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-muted small mb-0">No referrals here.</p>
            @endforelse
        </div>
    @endif
</x-panel-page>
