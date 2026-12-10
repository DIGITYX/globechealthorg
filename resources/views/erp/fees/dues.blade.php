<x-panel-page title="ERP — Dues report" :back="route('erp-fees')" back-label="Fees & Accounts">
    @php($inr = fn ($v) => \App\Services\FeeService::inr($v))
    @php($waTpl = \App\Support\WhatsApp::templates('student')->firstWhere('title', 'Fee reminder'))
    <div class="pp-card mb-3">
        <form method="GET" action="{{ route('erp-dues') }}" class="row g-2 align-items-end">
            <div class="col-md-4"><label class="form-label small" for="dc">Course</label><select class="form-select form-select-sm" id="dc" name="course"><option value="">All</option>@foreach($courses as $c)<option {{ ($f['course'] ?? '') === $c ? 'selected' : '' }}>{{ $c }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label small" for="ds">Session</label><select class="form-select form-select-sm" id="ds" name="session"><option value="">All</option>@foreach($sessions as $c)<option {{ ($f['session'] ?? '') === $c ? 'selected' : '' }}>{{ $c }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label small" for="dn">Centre</label><select class="form-select form-select-sm" id="dn" name="centre"><option value="">All</option>@foreach($centres as $c)<option {{ ($f['centre'] ?? '') === $c ? 'selected' : '' }}>{{ $c }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label small" for="do">Show</label><select class="form-select form-select-sm" id="do" name="only"><option value="balance" {{ $f['only'] === 'balance' ? 'selected' : '' }}>With balance</option><option value="overdue" {{ $f['only'] === 'overdue' ? 'selected' : '' }}>Overdue only</option><option value="all" {{ $f['only'] === 'all' ? 'selected' : '' }}>Everyone</option></select></div>
            <div class="col-md-1"><button class="btn btn-sm btn-brand w-100" type="submit">Show</button></div>
        </form>
    </div>
    <div class="pp-card">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
            <h2 class="mb-0">{{ $rows->count() }} student(s) · balance {{ $inr($rows->sum('balance')) }} · overdue {{ $inr($rows->sum('overdue')) }}</h2>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-dues', array_filter($f) + ['csv' => 1]) }}" target="_blank" rel="noopener"><i class="bi bi-download me-1"></i>CSV</a>
        </div>
        @if($rows->isEmpty())
            <p class="text-muted mb-0">Nothing to show for these filters.</p>
        @else
        <div class="table-responsive"><table class="table table-sm align-middle">
            <thead><tr><th>Student</th><th>Course</th><th>Centre</th><th class="text-end">Charges</th><th class="text-end">Paid</th><th class="text-end">Balance</th><th class="text-end">Overdue</th>@if($waTpl)<th><span class="visually-hidden">Remind</span></th>@endif</tr></thead>
            <tbody>
            @foreach($rows as $a)
                <tr>
                    <td><a href="{{ route('erp-account', $a->id) }}">{{ $a->student_name ?: '—' }}</a><br><small class="text-muted">{{ $a->enrollment_no }}</small></td>
                    <td><small>{{ $a->course_name }}@if($a->session) · {{ $a->session }}@endif</small></td>
                    <td><small>{{ $a->centre_name ?: 'Head office' }}</small></td>
                    <td class="text-end">{{ $inr($a->charges) }}</td>
                    <td class="text-end text-success">{{ $inr($a->paid) }}</td>
                    <td class="text-end fw-bold">{{ $inr($a->balance) }}</td>
                    <td class="text-end {{ $a->overdue > 0 ? 'text-danger fw-bold' : '' }}">{{ $a->overdue > 0 ? $inr($a->overdue) : '—' }}</td>
                    @if($waTpl)
                    <td class="text-end">
                        @if($a->balance >= 1)
                        <form method="POST" action="{{ route('wa-send') }}" target="_blank" class="d-inline">
                            @csrf
                            <input type="hidden" name="kind" value="student"><input type="hidden" name="template" value="{{ $waTpl->id }}">
                            <input type="hidden" name="source" value="{{ $a->student_source }}"><input type="hidden" name="enrollment" value="{{ $a->enrollment_no }}">
                            <button class="btn btn-sm btn-success text-nowrap" type="submit" aria-label="Send a WhatsApp fee reminder to {{ $a->student_name ?: $a->enrollment_no }}"><i class="bi bi-whatsapp me-1"></i>Remind</button>
                        </form>
                        @endif
                    </td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table></div>
        @endif
    </div>
</x-panel-page>
