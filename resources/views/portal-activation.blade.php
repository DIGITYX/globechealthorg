<x-DefaultLayout subheading="Student Portal Activation">
    @php
        $inr = fn ($v) => \App\Services\FeeService::inr($v);
        $last = $history->first();
        $fmt = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d M Y') : '—';
    @endphp
    <main id="portal-act">
        <section class="pa-wrap">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="pa-head">
                    <img src="{{ brand_asset('assets/images/admission-form-header.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}" class="pa-head-img" width="1800" height="360">
                    <div class="pa-head-title">STUDENT PORTAL ACTIVATION</div>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div><strong>{{ $me['name'] ?: 'Student' }}</strong> <span class="text-muted">({{ $me['enrollment_no'] }})</span></div>
                    <form method="POST" action="{{ route('student-logout') }}" class="m-0">@csrf<button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i>Logout</button></form>
                </div>
                @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
                @if(session('failed'))<div class="alert alert-danger" role="alert">{{ session('failed') }}</div>@endif
                @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif

                @if($s['active'])
                    <div class="pa-state ok"><i class="bi bi-check-circle-fill"></i><div><strong>Your student portal is active</strong> until {{ $fmt($s['until']) }}.<br><a href="{{ route('student-portal') }}">Go to the student portal</a></div></div>
                @else
                    <div class="pa-state no"><i class="bi bi-lock-fill"></i><div><strong>Your student portal is not active.</strong>
                        {{ $s['until'] && $s['free_until'] && $s['until']->eq($s['free_until']) ? 'The free first year after admission ended on ' . $fmt($s['until']) . '.' : 'Your last activation ended on ' . $fmt($s['until']) . '.' }}
                        Pay the yearly portal activation fee of <strong>{{ $inr($fee) }}</strong> to open the portal for one year (results, ID card, classes, exams, learning and everything else).</div></div>
                @endif

                @if($s['pending'])
                    <div class="pa-state wait"><i class="bi bi-hourglass-split"></i><div><strong>Payment proof received</strong> on {{ \Illuminate\Support\Carbon::parse($s['pending']->requested_at, 'UTC')->tz('Asia/Kolkata')->format('d M Y, h:i A') }} ({{ $s['pending']->payment_reference }}). The office is checking it; your portal opens once it is approved.</div></div>
                @else
                    @if($last && $last->status === 'rejected')
                        <div class="alert alert-warning"><strong>Your last request was not approved:</strong> {{ $last->admin_note }}. Please check and send it again.</div>
                    @endif
                    <div class="mt-3"><x-razorpay-pay purpose="portal" :fee="$fee" /></div>
                    @if(\App\Support\Razorpay::enabled())<p class="small text-muted mb-0">Or pay by UPI / bank transfer yourself and send the proof below (the office checks it).</p>@endif
                    <div class="row g-3 mt-1">
                        <div class="col-lg-5">
                            <div class="pa-box h-100">
                                <h2>1. Pay {{ $inr($fee) }}</h2>
                                @if($bank && $bank->qr_image)
                                    <p class="small mb-2">Scan with any UPI app:</p>
                                    <img src="{{ asset('storage/' . $bank->qr_image) }}" alt="UPI QR code for payment" class="pa-qr">
                                @endif
                                @if($bank && $bank->account_number)
                                    <table class="table table-sm mt-3 mb-0 small">
                                        <tr><th>Account name</th><td>{{ $bank->holder_name }}</td></tr>
                                        <tr><th>Bank</th><td>{{ $bank->bank_name }}@if($bank->branch_name) · {{ $bank->branch_name }}@endif</td></tr>
                                        <tr><th>Account no.</th><td>{{ $bank->account_number }}</td></tr>
                                        <tr><th>IFSC</th><td>{{ $bank->ifsc_code }}</td></tr>
                                    </table>
                                @endif
                                @if(!$bank)<p class="small text-muted mb-0">Payment details are not set yet. Please contact the office: {{ org_contact('phone', '+91 9432 719 713') }}.</p>@endif
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="pa-box h-100">
                                <h2>2. Send the payment proof</h2>
                                <form method="POST" action="{{ route('portal-activation-store') }}" enctype="multipart/form-data" class="row g-2">
                                    @csrf
                                    <div class="col-sm-6"><label class="form-label small" for="pm">Paid by</label><select class="form-select" id="pm" name="payment_mode"><option value="upi">UPI</option><option value="bank">Bank transfer (NEFT / IMPS)</option></select></div>
                                    <div class="col-sm-6"><label class="form-label small" for="pd">Payment date</label><input type="date" class="form-control" id="pd" name="payment_date" value="{{ old('payment_date', $today) }}" max="{{ $today }}" required></div>
                                    <div class="col-12"><label class="form-label small" for="pr">UPI / UTR / transaction number</label><input class="form-control" id="pr" name="payment_reference" value="{{ old('payment_reference') }}" required minlength="4" maxlength="120"></div>
                                    <div class="col-12"><label class="form-label small" for="ps">Payment screenshot or receipt (JPG, PNG or PDF, max 5 MB)</label><input type="file" class="form-control" id="ps" name="screenshot" accept=".jpg,.jpeg,.png,.pdf" required></div>
                                    <div class="col-12"><button class="btn btn-pa w-100" type="submit"><i class="bi bi-send-check me-1"></i>Send activation request</button></div>
                                </form>
                                <p class="small text-muted mt-2 mb-0">You can also pay at your centre or the head office; the office then activates your portal directly.</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if($history->isNotEmpty())
                    <h2 class="pa-h2 mt-4">Your activations</h2>
                    <div class="table-responsive"><table class="table table-sm small">
                        <thead><tr><th>Sent</th><th>Reference</th><th>Status</th><th>Open until</th></tr></thead>
                        <tbody>@foreach($history as $h)<tr><td>{{ $fmt($h->payment_date) }}</td><td>{{ $h->payment_reference ?: ucfirst($h->payment_mode) }}</td><td>{{ ucfirst($h->status) }}</td><td>{{ $fmt($h->valid_until) }}</td></tr>@endforeach</tbody>
                    </table></div>
                @endif
            </div></div>
        </section>
    </main>
    @section('extracss')
    <style>
        #portal-act { background: {{ brand('primary', '#7a0202') }}21; }
        #portal-act .pa-wrap { padding: 2.5rem clamp(12px, 4vw, 72px); }
        #portal-act .pa-head { text-align: center; margin-bottom: 18px; }
        #portal-act .pa-head-img { display: block; margin: 0 auto; width: 100%; max-width: 560px; height: auto; }
        #portal-act .pa-head-title { display: inline-block; margin-top: 8px; background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-weight: 800; font-size: 18px; padding: 6px 18px; }
        #portal-act .pa-state { display: flex; gap: 12px; align-items: flex-start; border-radius: 12px; padding: 14px 16px; margin-bottom: 12px; }
        #portal-act .pa-state > i { font-size: 26px; }
        #portal-act .pa-state.no { background: #fdecec; color: {{ brand('primary', '#7a0202') }}; } #portal-act .pa-state.ok { background: #e6f4e8; color: #1B6F1B; } #portal-act .pa-state.wait { background: #fff7e0; color: #6b4a00; }
        #portal-act .pa-box { border: 1px solid #f0dfc0; border-radius: 14px; padding: 16px; background: #fffdf6; }
        #portal-act .pa-box h2, #portal-act .pa-h2 { font-size: 17px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; margin: 0 0 10px; }
        #portal-act .pa-qr { width: 100%; max-width: 240px; border: 2px solid #eee; border-radius: 10px; padding: 8px; background: #fff; display: block; }
        #portal-act .btn-pa { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; font-weight: 700; }
        #portal-act .btn-pa:hover { background: {{ brand('primary_dark', '#5c0101') }}; color: {{ brand('accent', '#FBD13A') }}; }
        @media (max-width: 767.98px) { #portal-act .pa-wrap { padding: 1rem; } }
    </style>
    @endsection
</x-DefaultLayout>
