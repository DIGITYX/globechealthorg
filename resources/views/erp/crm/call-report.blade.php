<x-panel-page title="Telecalling — call report" :back="route('erp-calls')" back-label="Call queue">
    @php
        $tot = ['calls' => $rows->sum('calls'), 'connected' => $rows->sum('connected'), 'minutes' => $rows->sum('minutes'), 'positive' => $rows->sum('positive')];
        $pct = fn ($a, $b) => $b ? round(100 * $a / $b) . '%' : '—';
    @endphp
    <div class="pp-card mb-3">
        <form method="GET" action="{{ route('erp-call-report') }}" class="row g-2 align-items-end">
            <div class="col-auto"><label class="form-label small mb-0" for="rf">From</label><input type="date" class="form-control form-control-sm" id="rf" name="from" value="{{ $from->toDateString() }}"></div>
            <div class="col-auto"><label class="form-label small mb-0" for="rt">To</label><input type="date" class="form-control form-control-sm" id="rt" name="to" value="{{ $to->toDateString() }}"></div>
            <div class="col-auto"><button class="btn btn-sm btn-brand" type="submit">Show</button></div>
            <div class="col-auto ms-auto"><a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-call-report', ['from' => $from->toDateString(), 'to' => $to->toDateString(), 'export' => 'csv']) }}"><i class="bi bi-download me-1"></i>All calls (CSV)</a></div>
        </form>
    </div>
    <div class="row g-3 mb-3">
        @foreach([['Calls', $tot['calls']], ['Talked', $tot['connected'] . ' (' . $pct($tot['connected'], $tot['calls']) . ')'], ['Talk time', $tot['minutes'] . ' min'], ['Interested / visit / applied', $tot['positive']], ['Overdue follow-ups now', $pending]] as [$l, $v])
            <div class="col-6 col-md"><div class="pp-card py-3"><div class="small text-muted">{{ $l }}</div><div class="fs-5 fw-bold">{{ $v }}</div></div></div>
        @endforeach
    </div>
    <div class="pp-card mb-3">
        <h2>By caller</h2>
        <div class="table-responsive"><table class="table table-sm align-middle mb-0">
            <thead><tr><th>Caller</th><th>Calls</th><th>Enquiries called</th><th>Talked</th><th>Talk time</th><th>Interested / visit / applied</th><th>Admitted (their enquiries)</th></tr></thead>
            <tbody>
            @forelse($rows as $r)
                <tr><td>{{ $r->name }}</td><td>{{ $r->calls }}</td><td>{{ $r->leads }}</td><td>{{ $r->connected }} <span class="text-muted small">({{ $pct($r->connected, $r->calls) }})</span></td><td>{{ $r->minutes }} min</td><td>{{ $r->positive }}</td><td>{{ $r->admitted ?? '—' }}</td></tr>
            @empty
                <tr><td colspan="7" class="small text-muted">No calls saved in these dates.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div>
    <div class="row g-3">
        <div class="col-md-6"><div class="pp-card">
            <h2>What happened</h2>
            @foreach($labels as $k => [$label])
                @php($n = (int) ($outcomes[$k] ?? 0))
                <div class="small d-flex align-items-center gap-2 mb-1"><span style="width:200px">{{ $label }}</span>
                    <div class="flex-grow-1 bg-light rounded" style="height:10px"><div class="rounded" style="height:10px;width:{{ $tot['calls'] ? round(100 * $n / $tot['calls']) : 0 }}%;background:{{ brand('primary', '#7A0202') }}"></div></div><span style="width:40px" class="text-end">{{ $n }}</span></div>
            @endforeach
        </div></div>
        <div class="col-md-6"><div class="pp-card">
            <h2>Day by day</h2>
            <table class="table table-sm mb-0"><thead><tr><th>Date</th><th>Calls</th><th>Talked</th></tr></thead><tbody>
                @forelse($byDay as $d => $x)<tr><td>{{ \Illuminate\Support\Carbon::parse($d)->format('d M (D)') }}</td><td>{{ $x['calls'] }}</td><td>{{ $x['connected'] }}</td></tr>@empty<tr><td colspan="3" class="small text-muted">—</td></tr>@endforelse
            </tbody></table>
        </div></div>
    </div>
</x-panel-page>
