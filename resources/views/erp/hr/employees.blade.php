<x-panel-page title="ERP — Employees" :back="\App\Support\ExamActor::homeUrl($actor)" back-label="{{ $actor['type'] === 'staff' ? 'Staff portal' : 'Admin panel' }}">
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn btn-brand" href="{{ route('erp-attendance') }}"><i class="bi bi-calendar-check me-1"></i>Attendance</a>
        <a class="btn btn-outline-secondary" href="{{ route('erp-payroll') }}"><i class="bi bi-cash-stack me-1"></i>Payroll</a>
        <span class="ms-auto small text-muted align-self-center">Monthly salary bill (active): <strong>{{ \App\Services\FeeService::inr($payroll) }}</strong></span>
    </div>
    <div class="pp-card mb-3">
        <details {{ $emps->isEmpty() && $show === 'active' ? 'open' : '' }}><summary class="fw-semibold" style="color:{{ brand('primary', '#7a0202') }}"><i class="bi bi-person-plus me-1"></i>Add an employee</summary>
            @include('erp.hr._form', ['e' => null, 'action' => route('erp-employee-store')])
        </details>
    </div>
    <div class="pp-card">
        <div class="d-flex gap-2 mb-2">
            <a class="btn btn-sm {{ $show === 'active' ? 'btn-brand' : 'btn-outline-secondary' }}" href="{{ route('erp-employees') }}">Working</a>
            <a class="btn btn-sm {{ $show === 'left' ? 'btn-brand' : 'btn-outline-secondary' }}" href="{{ route('erp-employees', ['show' => 'left']) }}">Left</a>
        </div>
        @if($emps->isEmpty())
            <p class="text-muted mb-0">No employee here.</p>
        @else
        <div class="table-responsive"><table class="table align-middle">
            <thead><tr><th>Employee</th><th>Designation</th><th>Type</th><th>Joined</th><th class="text-end">Monthly salary</th><th></th></tr></thead>
            <tbody>
            @foreach($emps as $e)
                <tr>
                    <td><strong>{{ $e->name }}</strong><br><small class="text-muted">{{ $e->emp_code }}@if($e->staff_member_id) · <i class="bi bi-person-badge"></i> staff login @endif</small></td>
                    <td><small>{{ $e->designation ?: '—' }}@if($e->department)<br><span class="text-muted">{{ $e->department }}</span>@endif</small></td>
                    <td><small>{{ $types[$e->employment_type] ?? $e->employment_type }}</small></td>
                    <td><small>{{ \Illuminate\Support\Carbon::parse($e->joined_on)->format('d M Y') }}</small></td>
                    <td class="text-end">{{ \App\Services\FeeService::inr($e->monthly_salary) }}</td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-employee', $e->id) }}">Open</a></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
        @endif
    </div>
</x-panel-page>
