<x-panel-page title="ERP — Fees & Accounts" :back="\App\Support\ExamActor::homeUrl($actor)" back-label="{{ $actor['type'] === 'staff' ? 'Staff portal' : 'Admin panel' }}">
    @php($inr = fn ($v) => \App\Services\FeeService::inr($v))
    <style>
        .erp-kpis { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 12px; margin-bottom: 16px; }
        .erp-kpi { background: #fff; border-radius: 14px; padding: 14px 16px; box-shadow: 0 6px 18px rgba({{ brand_rgb('primary', '122,2,2') }},.07); border-left: 5px solid {{ brand('primary', '#7a0202') }}; }
        .erp-kpi .k { font-size: 12.5px; color: #6b5b5b; font-weight: 600; text-transform: uppercase; letter-spacing: .3px; }
        .erp-kpi .v { font-size: 22px; font-weight: 800; color: #2b1a1a; margin-top: 2px; font-variant-numeric: tabular-nums; }
        .erp-kpi.warn { border-left-color: #b00020; } .erp-kpi.ok { border-left-color: #1B6F1B; } .erp-kpi.gold { border-left-color: #d4a72c; }
        .erp-nav { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
    </style>
    <nav class="erp-nav" aria-label="Fees sections">
        <a class="btn btn-brand" href="{{ route('erp-students') }}"><i class="bi bi-person-lines-fill me-1"></i>Students &amp; receipts</a>
        <a class="btn btn-outline-secondary" href="{{ route('erp-plans') }}"><i class="bi bi-list-check me-1"></i>Fee plans</a>
        <a class="btn btn-outline-secondary" href="{{ route('erp-activations') }}"><i class="bi bi-unlock me-1"></i>Portal activation</a>
        <a class="btn btn-outline-secondary" href="{{ route('erp-dues') }}"><i class="bi bi-exclamation-diamond me-1"></i>Dues report</a>
        <a class="btn btn-outline-secondary" href="{{ route('erp-entries') }}"><i class="bi bi-wallet me-1"></i>Expenses &amp; other income</a>
        <a class="btn btn-outline-secondary" href="{{ route('erp-report') }}"><i class="bi bi-graph-up me-1"></i>Income &amp; expense</a>
    </nav>
    <div class="erp-kpis">
        <div class="erp-kpi ok"><div class="k">Collected today</div><div class="v">{{ $inr($stats['today']) }}</div></div>
        <div class="erp-kpi ok"><div class="k">This month</div><div class="v">{{ $inr($stats['month']) }}</div></div>
        <div class="erp-kpi gold"><div class="k">Financial year {{ $fyLabel }}</div><div class="v">{{ $inr($stats['fy']) }}</div></div>
        <div class="erp-kpi"><div class="k">Outstanding</div><div class="v">{{ $inr($stats['outstanding']) }}</div></div>
        <div class="erp-kpi warn"><div class="k">Overdue · {{ $stats['dueCount'] }} student(s)</div><div class="v">{{ $inr($stats['overdue']) }}</div></div>
        <div class="erp-kpi"><div class="k">Fee accounts</div><div class="v">{{ $stats['accounts'] }}</div></div>
    </div>
    <div class="pp-card">
        <h2>Latest receipts</h2>
        @if($recent->isEmpty())
            <p class="text-muted mb-0">No payment recorded yet. Open a student's fee account from <a href="{{ route('erp-students') }}">Students &amp; receipts</a>.</p>
        @else
        <div class="table-responsive"><table class="table table-sm align-middle">
            <thead><tr><th>Receipt</th><th>Date</th><th>Student</th><th>Mode</th><th class="text-end">Amount</th><th></th></tr></thead>
            <tbody>
            @foreach($recent as $r)
                <tr class="{{ $r->cancelled_at ? 'text-decoration-line-through text-muted' : '' }}">
                    <td><small>{{ $r->receipt_no }}</small></td>
                    <td><small>{{ \Illuminate\Support\Carbon::parse($r->paid_on)->format('d M Y') }}</small></td>
                    <td><a href="{{ route('erp-account', $r->erp_fee_account_id) }}">{{ $r->student_name ?: $r->enrollment_no }}</a><br><small class="text-muted">{{ $r->enrollment_no }}</small></td>
                    <td><small>{{ $modes[$r->mode] ?? $r->mode }}</small></td>
                    <td class="text-end fw-bold">{{ $inr($r->amount) }}</td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-receipt', $r->id) }}" target="_blank" rel="noopener"><i class="bi bi-printer"></i></a></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
        @endif
    </div>
</x-panel-page>
