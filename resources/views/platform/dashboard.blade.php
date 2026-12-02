<x-platform-layout title="Institutes">
    @php $inr = fn ($v) => '₹' . number_format((float) $v, 0); @endphp
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-2"><div class="pf-card pf-k h-100"><div class="l">Client institutes</div><div class="v">{{ $stats['total'] }}</div></div></div>
        <div class="col-6 col-lg-2"><div class="pf-card pf-k h-100"><div class="l">Paying</div><div class="v text-success">{{ $stats['active'] }}</div></div></div>
        <div class="col-6 col-lg-2"><div class="pf-card pf-k h-100"><div class="l">On trial</div><div class="v" style="color:var(--pf-brand)">{{ $stats['trial'] }}</div></div></div>
        <div class="col-6 col-lg-2"><div class="pf-card pf-k h-100"><div class="l">Closed now</div><div class="v text-danger">{{ $stats['closed'] }}</div></div></div>
        <div class="col-6 col-lg-2"><div class="pf-card pf-k h-100"><div class="l">Received this year</div><div class="v">{{ $inr($stats['revenue_year']) }}</div></div></div>
        <div class="col-6 col-lg-2"><div class="pf-card pf-k h-100"><div class="l">Invoiced, unpaid</div><div class="v text-warning">{{ $inr($stats['due']) }}</div></div></div>
    </div>
    @if($proofs->isNotEmpty())
        <div class="alert alert-info small"><strong>Payments to check ({{ $proofs->count() }}):</strong> @foreach($proofs as $p)<a href="{{ route('platform-tenant', $p->tenant_id) }}#subs" class="me-2">{{ $p->tenant?->name }} ({{ $inr($p->amount) }})</a>@endforeach</div>
    @endif
    @if($soon->isNotEmpty())
        <div class="alert alert-warning small"><strong>Ending within 15 days:</strong> @foreach($soon as $t)<a href="{{ route('platform-tenant', $t->id) }}" class="me-2">{{ $t->name }} ({{ ($t->status === 'trial' ? $t->trial_ends_on : $t->paid_until)->format('d M') }})</a>@endforeach</div>
    @endif
    <div class="pf-card">
        <div class="d-flex align-items-center mb-2"><h2 class="mb-0 me-auto">All institutes</h2><a href="{{ route('platform-tenant-create') }}" class="btn btn-pf btn-sm"><i class="bi bi-plus-lg me-1"></i>New institute</a></div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th scope="col">Institute</th><th scope="col">Web address</th><th scope="col">Plan</th><th scope="col">Status</th><th scope="col">Open until</th><th scope="col" class="text-end">Action</th></tr></thead>
                <tbody>
                @foreach($tenants as $t)
                    @php $until = $t->is_primary ? null : ($t->status === 'trial' ? $t->trial_ends_on : $t->paid_until); @endphp
                    <tr>
                        <td><span class="swatch me-2" style="background:{{ $t->primary_color }}"></span><strong>{{ $t->name }}</strong>@if($t->is_primary) <span class="badge text-bg-dark ms-1">Primary</span>@endif<div class="small text-secondary">{{ $t->slug }} · db {{ $t->db_database }}</div></td>
                        <td class="small">{{ $t->primaryDomain() ?: '—' }}@if($t->domains->count() > 1)<span class="text-secondary"> +{{ $t->domains->count() - 1 }}</span>@endif</td>
                        <td class="small">{{ $t->plan?->name ?? '—' }}</td>
                        <td><span class="badge badge-st-{{ $t->status }}">{{ \App\Models\Platform\Tenant::STATUSES[$t->status] ?? $t->status }}</span>@if(!$t->isOpen()) <span class="badge text-bg-danger">Closed</span>@endif</td>
                        <td class="small text-nowrap">{{ $t->is_primary ? 'Always' : ($until ? $until->format('d M Y') : '—') }}</td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('platform-tenant', $t->id) }}">Open</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-platform-layout>
