<x-panel-page title="ERP — Income & expense" :back="route('erp-fees')" back-label="Fees & Accounts">
    @php
        $inr = fn ($v) => \App\Services\FeeService::inr($v);
        $tin = array_sum($income);
        $tout = array_sum($expense);
        $net = $tin - $tout;
        $maxOut = max(1, max($expense ?: [0]));
        $run = 0;
    @endphp
    <style>
        .fin-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 14px; }
        .fin-kpi { background: #fff; border-radius: 14px; padding: 14px 16px; box-shadow: 0 6px 18px rgba({{ brand_rgb('primary', '122,2,2') }},.07); }
        .fin-kpi .k { font-size: 12px; text-transform: uppercase; color: #6b5b5b; font-weight: 600; } .fin-kpi .v { font-size: 24px; font-weight: 800; font-variant-numeric: tabular-nums; }
        .fin-bar { height: 8px; background: #f1e6c8; border-radius: 6px; overflow: hidden; } .fin-bar span { display: block; height: 100%; background: #b00020; }
        .fin-t td, .fin-t th { font-variant-numeric: tabular-nums; }
    </style>
    <div class="pp-card mb-3">
        <form method="GET" action="{{ route('erp-report') }}" class="row g-2 align-items-end">
            @include('erp.finance._period')
            <div class="col-sm-auto ms-sm-auto d-flex gap-2">
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-entries', request()->only(['period', 'from', 'to'])) }}"><i class="bi bi-plus-circle me-1"></i>Expenses / income</a>
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-report', request()->only(['period', 'from', 'to', 'mode']) + ['csv' => 1]) }}" target="_blank" rel="noopener"><i class="bi bi-download me-1"></i>Day book CSV</a>
            </div>
        </form>
    </div>
    <div class="fin-kpis">
        <div class="fin-kpi" style="border-left:5px solid #1B6F1B"><div class="k">Income · {{ $label }}</div><div class="v text-success">{{ $inr($tin) }}</div></div>
        <div class="fin-kpi" style="border-left:5px solid #b00020"><div class="k">Expenses</div><div class="v text-danger">{{ $inr($tout) }}</div></div>
        <div class="fin-kpi" style="border-left:5px solid {{ $net >= 0 ? '#1B6F1B' : '#b00020' }}"><div class="k">{{ $net >= 0 ? 'Surplus' : 'Deficit' }}</div><div class="v">{{ $inr(abs($net)) }}</div></div>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="pp-card h-100">
                <h2>Income</h2>
                <table class="table table-sm fin-t mb-2"><tbody>
                    @foreach($income as $k => $v)<tr><td>{{ $k }}</td><td class="text-end">{{ $inr($v) }}</td></tr>@endforeach
                    <tr class="fw-bold"><td>Total</td><td class="text-end">{{ $inr($tin) }}</td></tr>
                </tbody></table>
                @if($feeByMode)<p class="small text-muted mb-1">Student fees by mode: @foreach($feeByMode as $m => $v){{ $modes[$m] ?? $m }} {{ $inr($v) }}@if(!$loop->last) · @endif @endforeach</p>@endif
                @foreach($info as $k => $v)@if($v > 0)<p class="small text-muted mb-0"><i class="bi bi-info-circle me-1"></i>{{ $k }}: {{ $inr($v) }}</p>@endif @endforeach
            </div>
        </div>
        <div class="col-lg-6">
            <div class="pp-card h-100">
                <h2>Expenses</h2>
                @if(!$expense)
                    <p class="text-muted mb-0">No expense in this period.</p>
                @else
                <table class="table table-sm fin-t mb-0"><tbody>
                    @foreach($expense as $k => $v)
                        <tr><td style="width:45%">{{ $k }}</td><td><div class="fin-bar" aria-hidden="true"><span style="width: {{ round(100 * $v / $maxOut) }}%"></span></div></td><td class="text-end">{{ $inr($v) }}</td></tr>
                    @endforeach
                    <tr class="fw-bold"><td>Total</td><td></td><td class="text-end">{{ $inr($tout) }}</td></tr>
                </tbody></table>
                @endif
            </div>
        </div>
    </div>
    <div class="pp-card">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
            <h2 class="mb-0">Day book</h2>
            <form method="GET" action="{{ route('erp-report') }}" class="d-flex gap-1">
                @foreach(request()->only(['period', 'from', 'to']) as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
                <label class="visually-hidden" for="bm">Mode</label>
                <select class="form-select form-select-sm" id="bm" name="mode" onchange="this.form.submit()"><option value="">All modes</option>@foreach($modes as $k => $v)<option value="{{ $k }}" {{ $mode === $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select>
            </form>
        </div>
        @if($book->isEmpty())
            <p class="text-muted mb-0">No money moved in this period.</p>
        @else
        <div class="table-responsive" style="max-height:520px"><table class="table table-sm fin-t align-middle">
            <thead><tr><th>Date</th><th>Head</th><th>Party</th><th>Mode</th><th class="text-end">In</th><th class="text-end">Out</th><th class="text-end">Net so far</th></tr></thead>
            <tbody>
            @foreach($book as $b)
                @php($run += $b['in'] - $b['out'])
                <tr>
                    <td><small>{{ \Illuminate\Support\Carbon::parse($b['d'])->format('d M') }}</small></td>
                    <td><small>{{ $b['what'] }}@if($b['ref']) <span class="text-muted">· {{ $b['ref'] }}</span>@endif</small></td>
                    <td><small>{{ $b['party'] ?: '—' }}</small></td>
                    <td><small>{{ $modes[$b['mode']] ?? $b['mode'] }}</small></td>
                    <td class="text-end text-success">{{ $b['in'] ? $inr($b['in']) : '' }}</td>
                    <td class="text-end text-danger">{{ $b['out'] ? $inr($b['out']) : '' }}</td>
                    <td class="text-end"><small>{{ $inr($run) }}</small></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
        @endif
    </div>
</x-panel-page>
