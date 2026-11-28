<x-panel-page :title="'Employee — ' . $e->name" :back="route('erp-employees')" back-label="Employees">
    <div class="pp-card mb-3">
        <div class="d-flex flex-wrap gap-3 justify-content-between">
            <div class="small"><strong>{{ $e->emp_code }}</strong> · {{ $e->designation ?: '—' }}@if($e->department) · {{ $e->department }}@endif · joined {{ \Illuminate\Support\Carbon::parse($e->joined_on)->format('d M Y') }}@if($e->status === 'left') · <span class="text-danger">left {{ \Illuminate\Support\Carbon::parse($e->left_on)->format('d M Y') }}</span>@endif<br>
                Bank: {{ $acctMasked ?: 'not given' }}@if($e->bank_ifsc) · {{ $e->bank_ifsc }}@endif</div>
            <div class="small">This month: @foreach($statuses as $k => $v)@if($att[$k] ?? 0)<span class="badge text-bg-light border me-1">{{ $v }} {{ $att[$k] }}</span>@endif @endforeach @if($att->isEmpty())<span class="text-muted">no attendance marked</span>@endif</div>
        </div>
    </div>
    <div class="pp-card mb-3">
        <h2>Details</h2>
        @include('erp.hr._form', ['action' => route('erp-employee-update', $e->id)])
    </div>
    <div class="pp-card">
        <h2>Payslips</h2>
        @if($slips->isEmpty())
            <p class="text-muted mb-0">No payslip yet.</p>
        @else
        <div class="list-group">
            @foreach($slips as $s)
                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('erp-payslip', $s->id) }}" target="_blank" rel="noopener"><span>{{ \Illuminate\Support\Carbon::parse($s->month . '-01')->format('F Y') }} · {{ \App\Services\FeeService::inr($s->net_pay) }}</span><span class="badge {{ $s->status === 'paid' ? 'text-bg-success' : ($s->status === 'final' ? 'text-bg-warning' : 'text-bg-light border') }}">{{ ucfirst($s->status) }}</span></a>
            @endforeach
        </div>
        @endif
    </div>
</x-panel-page>
