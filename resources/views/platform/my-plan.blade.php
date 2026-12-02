<x-panel-page title="My plan" :back="$open ? route('admindashboard') : null" backLabel="Dashboard">
    @php
        $inr = fn ($v) => '₹' . number_format((float) $v, 0);
        $plan = $tenant->plan;
        $lim = fn ($k) => $plan?->limit($k);
        $bar = function ($used, $max) {
            if ($used === null || !$max) return null;
            return min(100, (int) round($used / $max * 100));
        };
        $rows = [
            ['Students', $usage['students'], $lim('students'), ''],
            ['Study centres', $usage['centres'], $lim('centres'), ''],
            ['Staff logins', $usage['staff'], $lim('staff'), ''],
            ['Uploads', $usage['storage_mb'], $lim('storage_gb') ? $lim('storage_gb') * 1024 : null, ' MB'],
        ];
        $statusLabel = !$open ? 'Closed' : ($tenant->status === 'trial' ? 'Free trial' : 'Active');
        $statusClass = !$open ? 'text-bg-danger' : ($days !== null && $days <= 7 ? 'text-bg-warning' : 'text-bg-success');
        $hasPay = collect($pay)->filter()->isNotEmpty();
    @endphp
    <style>
        .mp-k { font-size: 13px; color: #64748b; }
        .mp-v { font-size: 22px; font-weight: 800; }
        .mp-bar { height: 8px; border-radius: 4px; background: #e2e8f0; overflow: hidden; }
        .mp-bar > span { display: block; height: 100%; background: {{ brand('primary', '#7A0202') }}; }
        .mp-bar > span.hi { background: #dc2626; }
        .mp-plan { border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; height: 100%; }
        .mp-plan.current { border-color: {{ brand('primary', '#7A0202') }}; box-shadow: 0 0 0 2px {{ brand('soft', '#F9EFC8') }}; }
        .mp-pay dt { font-size: 13px; color: #64748b; font-weight: 600; }
        .mp-pay dd { font-weight: 700; margin-bottom: 8px; word-break: break-all; }
    </style>

    @if(!$open)
        <div class="alert alert-danger" role="alert"><strong>Your website is closed:</strong> {{ $tenant->closedReason() }} Send your payment below; the site opens again as soon as it is confirmed.</div>
    @elseif($days !== null && $days <= 7)
        <div class="alert alert-warning" role="status"><strong>{{ $tenant->status === 'trial' ? 'Your free trial' : 'Your plan' }} ends {{ $days <= 0 ? 'today' : 'in ' . $days . ' ' . \Illuminate\Support\Str::plural('day', $days) }}.</strong> Renew now so your website, students and centres are not interrupted.</div>
    @endif
    @if($waiting)
        <div class="alert alert-info" role="status">{{ $waiting }} {{ \Illuminate\Support\Str::plural('payment', $waiting) }} sent by you {{ $waiting > 1 ? 'are' : 'is' }} being checked. You do not need to send it again.</div>
    @endif

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="pp-card h-100">
                <div class="mp-k">Current plan</div>
                <div class="mp-v">{{ $plan?->name ?? 'No plan yet' }}</div>
                <span class="badge {{ $statusClass }} mt-1">{{ $statusLabel }}</span>
                <div class="mt-2 small">
                    @if($until)
                        {{ $tenant->status === 'trial' ? 'Trial ends' : 'Paid until' }} <strong>{{ $until->format('d M Y') }}</strong>
                        @if($open && $days !== null)<span class="text-muted">({{ $days <= 0 ? 'today' : $days . ' ' . \Illuminate\Support\Str::plural('day', $days) . ' left' }})</span>@endif
                    @else
                        <span class="text-muted">No end date</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="pp-card h-100">
                <div class="mp-k mb-2">Usage</div>
                <div class="row g-3">
                    @foreach($rows as [$label, $used, $max, $unit])
                        @php $pct = $bar($used, $max); @endphp
                        <div class="col-6">
                            <div class="d-flex justify-content-between small"><span class="fw-semibold">{{ $label }}</span><span>{{ $used === null ? '—' : number_format($used) . $unit }}{{ $max ? ' of ' . ($unit ? number_format($max / 1024) . ' GB' : number_format($max)) : '' }}</span></div>
                            <div class="mp-bar mt-1" role="progressbar" aria-label="{{ $label }} used" aria-valuenow="{{ $pct ?? 0 }}" aria-valuemin="0" aria-valuemax="100"><span class="{{ $pct !== null && $pct >= 90 ? 'hi' : '' }}" style="width:{{ $pct ?? 0 }}%"></span></div>
                            @unless($max)<div class="text-muted" style="font-size:12px">No limit</div>@endunless
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @if($plans->isNotEmpty())
        <div class="pp-card mb-3">
            <h2>Plans</h2>
            <div class="row g-3">
                @foreach($plans as $p)
                    <div class="col-md-6 col-xl-4">
                        <div class="mp-plan {{ $tenant->plan_id === $p->id ? 'current' : '' }}">
                            <div class="d-flex align-items-baseline gap-2"><strong class="fs-5">{{ $p->name }}</strong>@if($tenant->plan_id === $p->id)<span class="badge text-bg-dark">Your plan</span>@endif</div>
                            @if($p->tagline)<div class="small text-muted">{{ $p->tagline }}</div>@endif
                            <div class="mt-2"><strong>{{ $inr($p->price_yearly) }}</strong>/year <span class="text-muted small">or {{ $inr($p->price_monthly) }}/month</span></div>
                            <ul class="small mt-2 mb-0 ps-3">
                                @foreach(\App\Models\Platform\Plan::LIMITS as $k => $label)
                                    <li>{{ $label }}: {{ $p->limit($k) === null ? 'No limit' : number_format($p->limit($k)) }}</li>
                                @endforeach
                                @foreach(\App\Models\Platform\Plan::FEATURES as $k => $label)
                                    @if($p->has($k))<li>{{ $label }}</li>@endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="row g-3 mb-3">
        <div class="col-lg-5">
            <div class="pp-card h-100">
                <h2>How to pay</h2>
                @if($hasPay)
                    <dl class="mp-pay mb-0">
                        @foreach(\App\Models\Platform\PlatformSetting::PAYMENT_KEYS as $k => $label)
                            @if($k !== 'pay_note' && $pay[$k])<dt>{{ $label }}</dt><dd>{{ $pay[$k] }}</dd>@endif
                        @endforeach
                    </dl>
                    @if($pay['pay_qr'])<img src="{{ asset($pay['pay_qr']) }}" alt="UPI QR code for payment" class="img-fluid border rounded mt-2" style="max-width:220px">@endif
                    @if($pay['pay_note'])<p class="small text-muted mt-2 mb-0">{!! nl2br(e($pay['pay_note'])) !!}</p>@endif
                @else
                    <p class="text-muted mb-0">Payment details will be shared with you by the platform team.</p>
                @endif
            </div>
        </div>
        <div class="col-lg-7">
            <form method="POST" action="{{ route('admin-plan-payment') }}" enctype="multipart/form-data" class="pp-card h-100">
                @csrf
                <h2>I have paid — send details</h2>
                <div class="row g-2">
                    <div class="col-md-6"><label class="form-label small fw-semibold" for="bp">Plan</label>
                        <select class="form-select" id="bp" name="plan_id" required>@foreach($plans as $p)<option value="{{ $p->id }}" data-m="{{ $p->price_monthly }}" data-y="{{ $p->price_yearly }}" @selected(old('plan_id', $tenant->plan_id) == $p->id)>{{ $p->name }}</option>@endforeach</select></div>
                    <div class="col-6 col-md-3"><label class="form-label small fw-semibold" for="bc">Period</label>
                        <select class="form-select" id="bc" name="cycle"><option value="yearly" @selected(old('cycle') !== 'monthly')>1 year</option><option value="monthly" @selected(old('cycle') === 'monthly')>1 month</option></select></div>
                    <div class="col-6 col-md-3"><label class="form-label small fw-semibold" for="ba">Amount paid (₹)</label><input type="number" class="form-control" id="ba" name="amount" min="1" step="1" value="{{ old('amount') }}" required></div>
                    <div class="col-6 col-md-4"><label class="form-label small fw-semibold" for="bm">Paid by</label>
                        <select class="form-select" id="bm" name="payment_mode" required>@foreach($modes as $k => $m)<option value="{{ $k }}" @selected(old('payment_mode') === $k)>{{ $m }}</option>@endforeach</select></div>
                    <div class="col-6 col-md-4"><label class="form-label small fw-semibold" for="br">UTR / reference no.</label><input class="form-control" id="br" name="payment_ref" maxlength="120" value="{{ old('payment_ref') }}" required></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold" for="bd">Paid on</label><input type="date" class="form-control" id="bd" name="paid_on" max="{{ now('Asia/Kolkata')->toDateString() }}" value="{{ old('paid_on', now('Asia/Kolkata')->toDateString()) }}" required></div>
                    <div class="col-12"><label class="form-label small fw-semibold" for="bf">Payment screenshot or receipt <span class="text-muted fw-normal">(PNG, JPG, WEBP or PDF, up to 4 MB)</span></label><input type="file" class="form-control" id="bf" name="proof" accept=".png,.jpg,.jpeg,.webp,.pdf" required></div>
                    <div class="col-12"><label class="form-label small fw-semibold" for="bn">Note <span class="text-muted fw-normal">(optional)</span></label><input class="form-control" id="bn" name="notes" maxlength="400" value="{{ old('notes') }}"></div>
                </div>
                <button class="btn btn-brand mt-3" type="submit">Send payment details</button>
                <p class="small text-muted mt-2 mb-0">The new period starts the day after your current one ends.</p>
            </form>
        </div>
    </div>

    <div class="pp-card">
        <h2>Payment history</h2>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th scope="col">Plan</th><th scope="col">Period</th><th scope="col">Amount</th><th scope="col">Status</th></tr></thead>
                <tbody>
                @forelse($tenant->subscriptions as $s)
                    <tr>
                        <td>{{ $s->plan?->name ?? '—' }}</td>
                        <td class="text-nowrap">{{ $s->starts_on->format('d M Y') }} – {{ $s->ends_on->format('d M Y') }}</td>
                        <td>{{ $inr($s->amount) }}@if($s->payment_ref)<div class="small text-muted">{{ $modes[$s->payment_mode] ?? $s->payment_mode }} · {{ $s->payment_ref }}</div>@endif</td>
                        <td>
                            @if($s->status === 'paid')<span class="badge text-bg-success">Paid</span>
                            @elseif($s->status === 'cancelled')<span class="badge text-bg-secondary">Not accepted</span>@if(str_starts_with((string) $s->notes, 'Not accepted: '))<div class="small text-muted">{{ \Illuminate\Support\Str::before(\Illuminate\Support\Str::after($s->notes, 'Not accepted: '), ' | ') }}</div>@endif
                            @else<span class="badge text-bg-warning">{{ $s->submitted_at ? 'Being checked' : 'Due' }}</span>@endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">No payments yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(!$open)
        <form method="POST" action="{{ route('logout') }}" class="mt-3">@csrf<button class="btn btn-outline-secondary btn-sm">Sign out</button></form>
    @endif

    <script>
        (function () {
            var p = document.getElementById('bp'), c = document.getElementById('bc'), a = document.getElementById('ba');
            if (!p) return;
            function fill() { var o = p.options[p.selectedIndex]; if (o && !a.dataset.touched) a.value = Math.round(c.value === 'monthly' ? o.dataset.m : o.dataset.y); }
            a.addEventListener('input', function () { a.dataset.touched = '1'; });
            p.addEventListener('change', fill); c.addEventListener('change', fill);
            if (!a.value) fill();
        })();
    </script>
</x-panel-page>
