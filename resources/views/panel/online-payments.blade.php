<x-panel-page title="Online payments (Razorpay)" :back="route('admindashboard')" back-label="Admin panel">
@php
    $inr = fn ($p) => \App\Services\FeeService::inr($p / 100);
    $ist = fn ($t) => $t ? \Illuminate\Support\Carbon::parse($t, 'UTC')->tz('Asia/Kolkata')->format('d M Y, h:i A') : '—';
    $what = \App\Services\OnlinePayments::PURPOSES;
    $tone = ['paid' => 'success', 'created' => 'secondary', 'failed' => 'danger'];
@endphp
<style>.op-card { background:#fff; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.06); padding:16px 18px; } .op-card .v { font-size:1.4rem; font-weight:800; color:{{ brand('primary', '#7A0202') }}; }</style>
@if(!$enabled)<div class="alert alert-info">Razorpay is not connected yet. <a href="{{ route('admin-integrations') }}#razorpay">Connect it on the Integrations page.</a></div>@elseif($test)<div class="alert alert-warning">TEST mode: payments here are not real money.</div>@endif
<div class="row g-3 mb-3">
    @foreach($what as $k => $label)
    <div class="col-md-6 col-xl-3"><div class="op-card"><div class="v">{{ $inr($totals[$k]->p ?? 0) }}</div><div class="small text-muted">{{ $label }} · {{ (int) ($totals[$k]->n ?? 0) }} paid</div></div></div>
    @endforeach
</div>
<div class="mb-2 d-flex gap-1 flex-wrap">
    @foreach(['' => 'All', 'paid' => 'Paid', 'created' => 'Started, not paid', 'failed' => 'Failed'] as $k => $v)
        <a href="{{ route('admin-online-payments', $k ? ['status' => $k] : []) }}" class="btn btn-sm {{ ($status ?? '') === $k ? 'btn-dark' : 'btn-outline-secondary' }}">{{ $v }}</a>
    @endforeach
</div>
<div class="op-card">
    <div class="table-responsive">
    <table class="table table-hover mb-0 small align-middle">
        <thead><tr><th>Time (IST)</th><th>For</th><th>Paid by</th><th class="text-end">Amount</th><th>Status</th><th>Method</th><th>Razorpay</th></tr></thead>
        <tbody>
        @forelse($rows as $r)
            <tr>
                <td class="text-nowrap">{{ $ist($r->paid_at ?? $r->created_at) }}</td>
                <td>{{ $what[$r->purpose] ?? $r->purpose }}</td>
                <td>{{ $r->payer_name ?: '—' }}<div class="text-muted">{{ match ($r->payer_type) { 'student' => str_replace('|', ' · ', $r->payer_ref), 'public' => ($r->purpose === 'exam_form' ? 'Exam form #' : 'Application #') . $r->payer_ref, default => 'Centre #' . $r->payer_ref } }}</div></td>
                <td class="text-end fw-semibold">{{ $inr($r->amount_paise) }}</td>
                <td><span class="badge bg-{{ $tone[$r->status] ?? 'secondary' }}-subtle text-{{ $tone[$r->status] ?? 'secondary' }}">{{ $r->status === 'created' ? 'not paid' : $r->status }}</span>@if($r->error)<div class="text-muted">{{ \Illuminate\Support\Str::limit($r->error, 60) }}</div>@endif</td>
                <td>{{ $r->method ?: '—' }}</td>
                <td class="text-muted"><div>{{ $r->rzp_payment_id ?: '—' }}</div><div>{{ $r->rzp_order_id }}</div></td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No online payment yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <div class="mt-2">{{ $rows->links('pagination::bootstrap-5') }}</div>
</div>
</x-panel-page>
