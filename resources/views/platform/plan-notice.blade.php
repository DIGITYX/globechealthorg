{{-- Admin dashboard strip for other institutes: plan, days left, storage. Not shown for GAHSC. --}}
@php
    $pn = \Illuminate\Support\Facades\Cache::remember('plan_notice_' . md5(now('Asia/Kolkata')->toDateString() . $tenant->status . $tenant->trial_ends_on . $tenant->paid_until . $tenant->plan_id), 600, function () use ($tenant) {
        $st = \App\Http\Controllers\TenantBillingController::status($tenant->loadMissing('plan'));
        return ['plan' => $tenant->plan?->name, 'trial' => $tenant->status === 'trial', 'days' => $st['days'], 'storage' => $st['storagePct']];
    });
    $warn = ($pn['days'] !== null && $pn['days'] <= 7) || ($pn['storage'] !== null && $pn['storage'] >= 90);
@endphp
<div class="alert {{ $warn ? 'alert-warning' : 'alert-light border' }} d-flex flex-wrap align-items-center gap-2 py-2 mb-3" role="{{ $warn ? 'alert' : 'status' }}">
    <i class="bi bi-{{ $warn ? 'exclamation-triangle' : 'award' }}" aria-hidden="true"></i>
    <span><strong>{{ $pn['plan'] ?? 'No plan' }}</strong>{{ $pn['trial'] ? ' (free trial)' : '' }}@if($pn['days'] !== null) · {{ $pn['days'] <= 0 ? 'ends today' : $pn['days'] . ' ' . \Illuminate\Support\Str::plural('day', $pn['days']) . ' left' }}@endif</span>
    @if($pn['storage'] !== null && $pn['storage'] >= 90)<span>· Uploads {{ $pn['storage'] }}% full</span>@endif
    <a href="{{ route('admin-plan') }}" class="btn btn-sm {{ $warn ? 'btn-dark' : 'btn-outline-secondary' }} ms-auto">{{ $warn ? 'Renew / upgrade' : 'My plan' }}</a>
</div>
