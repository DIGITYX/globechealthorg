<x-panel-page title="ERP — Asset register">
    @php($inr = fn ($v) => '₹' . number_format((float) $v, 0))
    <div class="row g-3 mb-3">
        @foreach([['Items', number_format($stats['count']), 'box-seam'], ['Purchase cost', $inr($stats['cost']), 'cash'], ['Book value (estimate)', $inr($stats['book']), 'graph-down'], ['Under repair', $stats['repair'], 'tools'], ['Warranty ends ≤ 30 days', $stats['warranty'], 'shield-exclamation'], ['Service due ≤ 30 days', $stats['service'], 'calendar-event'], ['Disposal to approve', $stats['dispose'], 'trash']] as [$l, $n, $i])
            <div class="col-6 col-md-3 col-xl"><div class="pp-card py-3"><div class="small text-muted"><i class="bi bi-{{ $i }} me-1"></i>{{ $l }}</div><div class="fs-5 fw-bold">{{ $n }}</div></div></div>
        @endforeach
    </div>
    <div class="pp-card mb-3">
        <form method="GET" action="{{ route('erp-assets') }}" class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label small mb-0" for="fq">Search</label><input class="form-control form-control-sm" id="fq" name="q" value="{{ $f['q'] }}" placeholder="Name, code, serial, custodian"></div>
            <div class="col-md-2"><label class="form-label small mb-0" for="fc">Category</label><select class="form-select form-select-sm" id="fc" name="category"><option value="">All</option>@foreach($categories as $c)<option @selected($f['category'] === $c)>{{ $c }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label small mb-0" for="fl">Location</label><select class="form-select form-select-sm" id="fl" name="location"><option value="">All</option>@foreach($locations as $l)<option @selected($f['location'] === $l)>{{ $l }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label small mb-0" for="fs">Status</label><select class="form-select form-select-sm" id="fs" name="status"><option value="">All except disposed</option>@foreach($statuses as $k => $l)<option value="{{ $k }}" @selected($f['status'] === $k)>{{ $l }}</option>@endforeach</select></div>
            <div class="col-auto"><button class="btn btn-sm btn-brand" type="submit">Filter</button></div>
            <div class="col-auto ms-auto"><a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-assets', array_filter($f) + ['export' => 'csv']) }}"><i class="bi bi-download me-1"></i>CSV</a></div>
        </form>
    </div>
    <div class="pp-card mb-3">
        <form id="asset-labels" method="GET" action="{{ route('erp-asset-labels') }}" target="_blank" class="d-flex gap-2 align-items-center mb-2">
            <strong class="me-auto">{{ $assets->total() }} asset(s)</strong>
            <input type="hidden" name="ids" id="label-ids">
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-qr-code me-1"></i>Print QR labels for ticked</button>
        </form>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th><input type="checkbox" class="form-check-input" id="tick-all" aria-label="Tick all"></th><th>Code</th><th>Asset</th><th>Location / custodian</th><th>Cost</th><th>Book value</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($assets as $a)
                    @php($soon = $a->warranty_until && \Illuminate\Support\Carbon::parse($a->warranty_until)->between(now(), now()->addDays(30)))
                    <tr>
                        <td><input type="checkbox" class="form-check-input tick" value="{{ $a->id }}" aria-label="Tick {{ $a->code }}"></td>
                        <td class="small text-nowrap"><a href="{{ route('erp-asset', $a->id) }}">{{ $a->code }}</a></td>
                        <td><a href="{{ route('erp-asset', $a->id) }}" class="fw-bold text-decoration-none">{{ $a->name }}</a>@if($a->quantity > 1) <span class="badge text-bg-light">× {{ $a->quantity }}</span>@endif
                            <div class="small text-muted">{{ collect([$a->category, $a->brand_model, $a->serial_no ? 'S/N ' . $a->serial_no : null])->filter()->implode(' · ') }}</div>
                            @if($soon)<div class="small text-danger">Warranty ends {{ \Illuminate\Support\Carbon::parse($a->warranty_until)->format('d M Y') }}</div>@endif
                            @if($a->next_service_on && \Illuminate\Support\Carbon::parse($a->next_service_on)->lte(now()->addDays(30)))<div class="small text-warning">Service due {{ \Illuminate\Support\Carbon::parse($a->next_service_on)->format('d M Y') }}</div>@endif</td>
                        <td class="small">{{ $a->location ?: '—' }}<div class="text-muted">{{ $a->custodian }}</div></td>
                        <td class="small">{{ $a->cost !== null ? $inr($a->cost) : '—' }}</td>
                        <td class="small">@php($bv = \App\Http\Controllers\ErpOfficeController::bookValue($a)){{ $bv !== null ? $inr($bv) : '—' }}</td>
                        <td><span class="badge {{ match($a->status) { 'in_use' => 'text-bg-success', 'repair' => 'text-bg-warning', 'dispose_requested' => 'text-bg-danger', 'disposed' => 'text-bg-secondary', default => 'text-bg-light border' } }}">{{ $statuses[$a->status] ?? $a->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted small">No assets yet. Add the first one below.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $assets->links() }}</div>
    </div>
    <div class="pp-card">
        <h2>Add an asset</h2>
        <form method="POST" action="{{ route('erp-asset-store') }}" enctype="multipart/form-data">
            @csrf
            @include('erp.office._asset-form', ['a' => null])
            <button class="btn btn-sm btn-brand mt-3" type="submit"><i class="bi bi-plus-circle me-1"></i>Add asset</button>
        </form>
    </div>
    <script>
    (function () {
        var all = document.getElementById('tick-all'), f = document.getElementById('asset-labels');
        if (all) all.addEventListener('change', function () { document.querySelectorAll('.tick').forEach(function (c) { c.checked = all.checked; }); });
        if (f) f.addEventListener('submit', function (e) {
            var ids = Array.prototype.map.call(document.querySelectorAll('.tick:checked'), function (c) { return c.value; });
            if (!ids.length) { e.preventDefault(); alert('Tick the assets to label first.'); return; }
            document.getElementById('label-ids').value = ids.join(',');
        });
    })();
    </script>
</x-panel-page>
