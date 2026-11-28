<x-panel-page title="My payslips" :back="route('staff-dashboard')" back-label="Staff portal">
    <div class="pp-card">
        @if(!$employee)
            <p class="text-muted mb-0">Your login is not linked to an employee record yet. Please ask the office (HR) to link it.</p>
        @elseif($slips->isEmpty())
            <p class="text-muted mb-0">No payslip yet.</p>
        @else
        <p class="small text-muted">{{ $employee->name }} · {{ $employee->emp_code }}@if($employee->designation) · {{ $employee->designation }}@endif</p>
        <div class="list-group">
            @foreach($slips as $s)
                <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="{{ route('staff-payslip', $s->id) }}" target="_blank" rel="noopener">
                    <span><strong>{{ \Illuminate\Support\Carbon::parse($s->month . '-01')->format('F Y') }}</strong> · {{ \App\Services\FeeService::inr($s->net_pay) }}</span>
                    <span class="badge {{ $s->status === 'paid' ? 'text-bg-success' : 'text-bg-warning' }}">{{ $s->status === 'paid' ? 'Paid' : 'To be paid' }}</span>
                </a>
            @endforeach
        </div>
        @endif
    </div>
</x-panel-page>
