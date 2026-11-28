<x-panel-page title="ERP — Payroll" :back="route('erp-employees')" back-label="Employees">
    @php
        $inr = fn ($v) => \App\Services\FeeService::inr($v);
        $badge = ['draft' => 'text-bg-light border', 'final' => 'text-bg-warning', 'paid' => 'text-bg-success'];
        $drafts = $slips->where('status', 'draft')->count();
    @endphp
    <div class="pp-card mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-end">
            <form method="GET" action="{{ route('erp-payroll') }}" class="d-flex gap-2 align-items-end">
                <div><label class="form-label small" for="pm">Month</label><input type="month" class="form-control form-control-sm" id="pm" name="month" value="{{ $month }}" max="{{ now('Asia/Kolkata')->format('Y-m') }}"></div>
                <button class="btn btn-sm btn-outline-secondary" type="submit">Open</button>
            </form>
            <form method="POST" action="{{ route('erp-payroll-generate') }}" class="ms-md-auto">@csrf<input type="hidden" name="month" value="{{ $month }}"><button class="btn btn-sm btn-brand" type="submit"><i class="bi bi-calculator me-1"></i>{{ $slips->isEmpty() ? 'Make payslips' : 'Recalculate drafts' }}@if($missing) ({{ $missing }} new)@endif</button></form>
            @if($drafts)<form method="POST" action="{{ route('erp-payroll-finalize') }}" onsubmit="return confirm('Finalise {{ $drafts }} draft payslip(s)? They cannot be changed after this.');">@csrf<input type="hidden" name="month" value="{{ $month }}"><button class="btn btn-sm btn-warning" type="submit"><i class="bi bi-lock me-1"></i>Finalise {{ $drafts }}</button></form>@endif
        </div>
        <p class="small text-muted mt-2 mb-0">Pay = monthly salary × payable days ÷ days in month. Absent and unpaid-leave days are cut, a half day counts as half; days not marked count as present. Bonus and deductions can be changed while a payslip is a draft.</p>
    </div>
    <div class="pp-card">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
            <h2 class="mb-0">{{ $label }}</h2>
            <span class="small">Net {{ $inr($slips->sum('net_pay')) }} · paid {{ $inr($slips->where('status', 'paid')->sum('net_pay')) }}</span>
        </div>
        @if($slips->isEmpty())
            <p class="text-muted mb-0">No payslip for this month yet. Press "Make payslips".</p>
        @else
        <div class="table-responsive"><table class="table table-sm align-middle">
            <thead><tr><th>Employee</th><th class="text-end">Salary</th><th class="text-center">Days</th><th class="text-end">Earned</th><th class="text-end">Bonus</th><th class="text-end">Deductions</th><th class="text-end">Net</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach($slips as $s)
                <tr>
                    <td><strong>{{ $s->name }}</strong><br><small class="text-muted">{{ $s->emp_code }}</small></td>
                    <td class="text-end"><small>{{ $inr($s->base_salary) }}</small></td>
                    <td class="text-center"><small>{{ rtrim(rtrim((string) $s->payable_days, '0'), '.') }}/{{ $s->days_in_month }}@unless($s->attendance_marked)<br><span class="text-muted">not marked</span>@endunless</small></td>
                    <td class="text-end">{{ $inr($s->earned) }}</td>
                    <td class="text-end">{{ (float) $s->bonus ? $inr($s->bonus) : '—' }}</td>
                    <td class="text-end">{{ (float) $s->deductions ? $inr($s->deductions) : '—' }}</td>
                    <td class="text-end fw-bold">{{ $inr($s->net_pay) }}</td>
                    <td><span class="badge {{ $badge[$s->status] }}">{{ ucfirst($s->status) }}</span></td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-payslip', $s->id) }}" target="_blank" rel="noopener" aria-label="Payslip of {{ $s->name }}"><i class="bi bi-printer"></i></a></td>
                </tr>
                @if($s->status === 'draft')
                <tr class="table-light"><td colspan="9">
                    <form method="POST" action="{{ route('erp-payslip-update', $s->id) }}" class="d-flex flex-wrap gap-2 align-items-center small">@csrf
                        <label for="b{{ $s->id }}">Bonus ₹</label><input type="number" step="0.01" min="0" class="form-control form-control-sm" style="width:110px" id="b{{ $s->id }}" name="bonus" value="{{ (float) $s->bonus }}">
                        <label for="d{{ $s->id }}">Deductions ₹</label><input type="number" step="0.01" min="0" class="form-control form-control-sm" style="width:110px" id="d{{ $s->id }}" name="deductions" value="{{ (float) $s->deductions }}">
                        <label class="visually-hidden" for="n{{ $s->id }}">Deduction note</label><input class="form-control form-control-sm" style="max-width:260px" id="n{{ $s->id }}" name="deduction_note" value="{{ $s->deduction_note }}" maxlength="250" placeholder="e.g. advance, PF">
                        <button class="btn btn-sm btn-outline-secondary" type="submit">Save</button>
                    </form>
                </td></tr>
                @elseif($s->status === 'final')
                <tr class="table-light"><td colspan="9">
                    <form method="POST" action="{{ route('erp-payslip-pay', $s->id) }}" class="d-flex flex-wrap gap-2 align-items-center small">@csrf
                        <label for="pd{{ $s->id }}">Paid on</label><input type="date" class="form-control form-control-sm" style="width:150px" id="pd{{ $s->id }}" name="paid_on" value="{{ $today }}" max="{{ $today }}" required>
                        <label class="visually-hidden" for="pmo{{ $s->id }}">Mode</label><select class="form-select form-select-sm" style="width:140px" id="pmo{{ $s->id }}" name="pay_mode">@foreach($modes as $k => $v)<option value="{{ $k }}" {{ $k === 'bank' ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select>
                        <label class="visually-hidden" for="pr{{ $s->id }}">Reference</label><input class="form-control form-control-sm" style="max-width:200px" id="pr{{ $s->id }}" name="pay_reference" maxlength="120" placeholder="UTR / cheque no.">
                        <button class="btn btn-sm btn-success" type="submit"><i class="bi bi-cash me-1"></i>Mark paid {{ $inr($s->net_pay) }}</button>
                    </form>
                </td></tr>
                @endif
            @endforeach
            </tbody>
        </table></div>
        @endif
    </div>
</x-panel-page>
