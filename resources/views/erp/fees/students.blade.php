<x-panel-page title="ERP — Students & receipts" :back="route('erp-fees')" back-label="Fees & Accounts">
    <div class="pp-card mb-3">
        <form method="GET" action="{{ route('erp-students') }}" class="d-flex gap-2">
            <label class="visually-hidden" for="sq">Find a student</label>
            <input class="form-control" id="sq" name="q" value="{{ $q }}" placeholder="Enrollment number or name" minlength="2" required>
            <button class="btn btn-brand" type="submit"><i class="bi bi-search"></i> Find</button>
        </form>
        @if($q !== '')
            @if($found->isEmpty())
                <p class="text-muted mt-3 mb-0">No student found for “{{ $q }}”.</p>
            @else
            <div class="table-responsive mt-3"><table class="table table-sm align-middle">
                <thead><tr><th>Student</th><th>Course</th><th>Centre</th><th></th></tr></thead>
                <tbody>
                @foreach($found as $s)
                    @php($acc = $have[$s['source'] . '|' . $s['enrollment_no']] ?? null)
                    <tr>
                        <td><strong>{{ $s['name'] ?: '—' }}</strong><br><small class="text-muted">{{ $s['enrollment_no'] }}</small></td>
                        <td><small>{{ $s['course'] ?? '—' }}@if(!empty($s['session'])) · {{ $s['session'] }}@endif</small></td>
                        <td><small>{{ $s['institute'] ?? '—' }}</small></td>
                        <td class="text-end">
                            @if($acc)
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-account', $acc->id) }}">Open account</a>
                            @else
                                <details><summary class="btn btn-sm btn-brand">Open fee account</summary>
                                    <form method="POST" action="{{ route('erp-account-open') }}" class="row g-2 mt-2 text-start" style="min-width:280px">
                                        @csrf
                                        <input type="hidden" name="student" value="{{ $s['source'] }}|{{ $s['enrollment_no'] }}">
                                        <div class="col-12"><label class="form-label small">Fee plan</label><select class="form-select form-select-sm" name="plan_id"><option value="">No plan (add charges by hand)</option>@foreach($plans as $p)<option value="{{ $p->id }}" {{ ($s['course'] ?? '') === $p->course_name ? 'selected' : '' }}>{{ $p->name }}</option>@endforeach</select></div>
                                        <div class="col-6"><label class="form-label small">Start date</label><input type="date" class="form-control form-control-sm" name="start_date" value="{{ $today }}" required></div>
                                        <div class="col-6"><label class="form-label small">Discount (₹)</label><input type="number" step="0.01" min="0" class="form-control form-control-sm" name="discount" value="0"></div>
                                        <div class="col-12"><button class="btn btn-sm btn-brand" type="submit">Open account</button></div>
                                    </form>
                                </details>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
            @endif
        @endif
    </div>

    <div class="pp-card mb-3">
        <h2>Give a plan to a whole course</h2>
        <form method="POST" action="{{ route('erp-bulk') }}" class="row g-2 align-items-end" onsubmit="return confirm('Open fee accounts for every student of this course who has none?');">
            @csrf
            <div class="col-md-5"><label class="form-label small" for="bp">Fee plan</label><select class="form-select form-select-sm" id="bp" name="plan_id" required>@foreach($plans as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label small" for="bs">Only session (optional)</label><input class="form-control form-control-sm" id="bs" name="session" placeholder="e.g. 2026-27"></div>
            <div class="col-md-2"><label class="form-label small" for="bd">Start date</label><input type="date" class="form-control form-control-sm" id="bd" name="start_date" value="{{ $today }}" required></div>
            <div class="col-md-2"><button class="btn btn-sm btn-brand w-100" type="submit" {{ $plans->isEmpty() ? 'disabled' : '' }}>Assign</button></div>
            <div class="col-12 form-text">Students who already have a fee account are left as they are.</div>
        </form>
    </div>

    <div class="pp-card">
        <h2>Recently updated accounts</h2>
        @if($recent->isEmpty())
            <p class="text-muted mb-0">No fee account yet.</p>
        @else
        <div class="list-group">
            @foreach($recent as $a)
                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('erp-account', $a->id) }}"><span><strong>{{ $a->student_name ?: $a->enrollment_no }}</strong> <small class="text-muted">{{ $a->enrollment_no }} · {{ $a->course_name }}</small></span><i class="bi bi-chevron-right"></i></a>
            @endforeach
        </div>
        @endif
    </div>
</x-panel-page>
