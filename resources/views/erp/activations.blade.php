<x-panel-page title="ERP — Student portal activation" :back="route('erp-fees')" back-label="Fees & Accounts">
    @php($fmt = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d M Y') : '—')
    <div class="pp-card mb-3 small">
        Rule: the student portal is free for the first year after admission; after that it opens for one year at a time on payment of <strong>{{ \App\Services\FeeService::inr($fee) }}</strong>. When it is closed the student can sign in but sees only the activation page.
    </div>
    <div class="pp-card mb-3">
        <h2>Payment taken at the office</h2>
        <form method="GET" action="{{ route('erp-activations') }}" class="d-flex gap-2"><label class="visually-hidden" for="aq">Find a student</label><input class="form-control form-control-sm" id="aq" name="q" value="{{ $q }}" placeholder="Enrollment number or name" minlength="2"><input type="hidden" name="tab" value="{{ $tab }}"><button class="btn btn-sm btn-brand" type="submit">Find</button></form>
        @if($found !== null)
            @if($found->isEmpty())<p class="small text-muted mt-2 mb-0">No student found.</p>@endif
            @foreach($found as $s)
                <div class="border rounded p-2 mt-2 small d-flex flex-wrap gap-2 align-items-center">
                    <div class="me-auto"><strong>{{ $s['name'] ?: '—' }}</strong> {{ $s['enrollment_no'] }} · {{ $s['course'] ?? '' }}<br>Admission {{ $fmt($s['state']['admission']) }} · {!! $s['state']['active'] ? '<span class="text-success">open until ' . e($fmt($s['state']['until'])) . '</span>' : '<span class="text-danger">closed since ' . e($fmt($s['state']['until'])) . '</span>' !!}</div>
                    <form method="POST" action="{{ route('erp-activation-manual') }}" class="d-flex flex-wrap gap-1 align-items-center" onsubmit="return confirm('Record {{ \App\Services\FeeService::inr($fee) }} and open the portal for one year?');">
                        @csrf
                        <input type="hidden" name="student" value="{{ $s['source'] }}|{{ $s['enrollment_no'] }}">
                        <select class="form-select form-select-sm" name="payment_mode" style="width:auto" aria-label="Mode"><option value="cash">Cash</option><option value="upi">UPI</option><option value="bank">Bank</option></select>
                        <input class="form-control form-control-sm" name="payment_reference" placeholder="Reference" style="width:130px" aria-label="Reference">
                        <input type="date" class="form-control form-control-sm" name="payment_date" value="{{ $today }}" max="{{ $today }}" style="width:140px" aria-label="Payment date">
                        <button class="btn btn-sm btn-success" type="submit">Activate 1 year</button>
                    </form>
                </div>
            @endforeach
        @endif
    </div>
    <div class="pp-card">
        <div class="d-flex gap-2 mb-2">
            @foreach(['pending' => 'Waiting', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $k => $v)
                <a class="btn btn-sm {{ $tab === $k ? 'btn-brand' : 'btn-outline-secondary' }}" href="{{ route('erp-activations', ['tab' => $k]) }}">{{ $v }} <span class="badge text-bg-light">{{ $counts[$k] ?? 0 }}</span></a>
            @endforeach
        </div>
        @if($rows->isEmpty())
            <p class="text-muted mb-0">Nothing here.</p>
        @else
        <div class="list-group">
            @foreach($rows as $r)
                <div class="list-group-item">
                    <div class="d-flex flex-wrap gap-2 justify-content-between">
                        <div><strong>{{ $r->student_name ?: '—' }}</strong> <span class="small text-muted">{{ $r->enrollment_no }}</span><br>
                            <small>{{ \App\Services\FeeService::inr($r->amount) }} · {{ strtoupper($r->payment_mode) }} · {{ $r->payment_reference ?: '—' }} · paid {{ $fmt($r->payment_date) }}
                            @if($r->screenshot) · <a href="{{ route('erp-activation-file', $r->id) }}" target="_blank" rel="noopener"><i class="bi bi-image"></i> proof</a>@endif</small><br>
                            <small class="text-muted">Admission {{ $fmt($r->state['admission']) }} · portal {{ $r->state['active'] ? 'open until ' . $fmt($r->state['until']) : 'closed' }}</small></div>
                        <div class="text-end small">
                            @if($r->status === 'approved')<span class="badge text-bg-success">Open {{ $fmt($r->valid_from) }} – {{ $fmt($r->valid_until) }}</span>@if($r->admin_note)<br>{{ $r->admin_note }}@endif
                            @elseif($r->status === 'rejected')<span class="badge text-bg-danger">Rejected</span><br>{{ $r->admin_note }}
                            @else
                                <form method="POST" action="{{ route('erp-activation-approve', $r->id) }}" class="d-inline" onsubmit="return confirm('Payment checked? Open the portal for one year.');">@csrf<button class="btn btn-sm btn-success" type="submit"><i class="bi bi-check2 me-1"></i>Approve</button></form>
                                <details class="mt-1"><summary class="text-danger">Reject</summary><form method="POST" action="{{ route('erp-activation-reject', $r->id) }}" class="d-flex gap-1 mt-1">@csrf<input class="form-control form-control-sm" name="note" required minlength="5" maxlength="250" placeholder="Why (student sees this)" aria-label="Reason"><button class="btn btn-sm btn-outline-danger" type="submit">Reject</button></form></details>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $rows->links('pagination::bootstrap-5') }}
        @endif
    </div>
</x-panel-page>
