<x-panel-page title="ERP — Admission enquiries" :back="\App\Support\ExamActor::homeUrl($actor)" back-label="{{ $actor['type'] === 'staff' ? 'Staff portal' : 'Admin panel' }}">
    @php
        $stages = \App\Support\LeadService::STAGES;
        $sources = \App\Support\LeadService::SOURCES;
        $stageBadge = ['new' => 'text-bg-primary', 'contacted' => 'text-bg-info', 'interested' => 'text-bg-warning', 'counselling' => 'text-bg-warning', 'applied' => 'text-bg-secondary', 'admitted' => 'text-bg-success', 'lost' => 'text-bg-dark'];
        $now = now('UTC');
        $conv = $kpi['leads_month'] ? round(100 * $kpi['admitted_month'] / $kpi['leads_month']) : 0;
        $cur = $f['stage'] ?? '';
    @endphp
    <style>
        .crm-kpis { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 10px; margin-bottom: 14px; }
        .crm-kpi { background: #fff; border-radius: 12px; padding: 12px 14px; box-shadow: 0 6px 18px rgba({{ brand_rgb('primary', '122,2,2') }},.07); border-left: 5px solid {{ brand('primary', '#7a0202') }}; text-decoration: none; color: inherit; display: block; }
        .crm-kpi .k { font-size: 12px; color: #6b5b5b; font-weight: 600; text-transform: uppercase; } .crm-kpi .v { font-size: 22px; font-weight: 800; }
        .crm-kpi.warn { border-left-color: #b00020; } .crm-kpi.ok { border-left-color: #1B6F1B; } .crm-kpi.gold { border-left-color: #d4a72c; }
        .crm-tabs { display: flex; gap: 6px; overflow-x: auto; padding-bottom: 4px; margin-bottom: 10px; }
        .crm-tabs a { white-space: nowrap; }
        .crm-due { color: #b00020; font-weight: 700; }
    </style>
    @if($unimported > 0)
        <div class="alert alert-warning d-flex flex-wrap gap-2 align-items-center"><span class="me-auto">{{ $unimported }} website contact message(s) are not in the CRM yet.</span><form method="POST" action="{{ route('erp-crm-import') }}">@csrf<button class="btn btn-sm btn-brand" type="submit">Import them as leads</button></form></div>
    @endif
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn btn-brand" href="{{ route('erp-calls') }}"><i class="bi bi-telephone-outbound me-1"></i>Start calling (call queue)</a>
        <a class="btn btn-outline-secondary" href="{{ route('erp-call-report') }}"><i class="bi bi-bar-chart me-1"></i>Call report</a>
        <a class="btn btn-outline-secondary" href="{{ route('erp-call-scripts') }}"><i class="bi bi-card-text me-1"></i>Scripts{{ $actor['type'] === 'admin' ? ' & auto-sharing' : '' }}</a>
    </div>
    <div class="crm-kpis">
        <a class="crm-kpi" href="{{ route('erp-crm') }}"><div class="k">New today</div><div class="v">{{ $kpi['new_today'] }}</div></a>
        <a class="crm-kpi gold" href="{{ route('erp-crm', ['due' => 'today']) }}"><div class="k">Follow-ups today</div><div class="v">{{ $kpi['due_today'] }}</div></a>
        <a class="crm-kpi warn" href="{{ route('erp-crm', ['due' => 'overdue']) }}"><div class="k">Overdue follow-ups</div><div class="v">{{ $kpi['overdue'] }}</div></a>
        <a class="crm-kpi" href="{{ route('erp-crm', ['stage' => 'open']) }}"><div class="k">Open leads</div><div class="v">{{ $kpi['open'] }}</div></a>
        <a class="crm-kpi ok" href="{{ route('erp-crm', ['stage' => 'admitted']) }}"><div class="k">Admitted this month</div><div class="v">{{ $kpi['admitted_month'] }} <small class="fs-6 text-muted">({{ $conv }}%)</small></div></a>
    </div>

    <div class="pp-card mb-3">
        <details {{ $leads->total() === 0 && !array_filter($f) ? 'open' : '' }}><summary class="fw-semibold" style="color:{{ brand('primary', '#7a0202') }}"><i class="bi bi-person-plus me-1"></i>Add an enquiry (walk-in, phone call…)</summary>
            <form method="POST" action="{{ route('erp-crm-store') }}" class="row g-2 mt-1">
                @csrf
                <div class="col-md-4"><label class="form-label small" for="ln">Name</label><input class="form-control form-control-sm" id="ln" name="name" required maxlength="250" value="{{ old('name') }}"></div>
                <div class="col-md-3"><label class="form-label small" for="lp">Phone</label><input class="form-control form-control-sm" id="lp" name="phone" required maxlength="16" inputmode="tel" value="{{ old('phone') }}"></div>
                <div class="col-md-5"><label class="form-label small" for="le">Email (optional)</label><input type="email" class="form-control form-control-sm" id="le" name="email" maxlength="250" value="{{ old('email') }}"></div>
                <div class="col-md-5"><label class="form-label small" for="lc">Course of interest</label><input class="form-control form-control-sm" id="lc" name="course_interest" list="crm-courses" maxlength="250" value="{{ old('course_interest') }}"><datalist id="crm-courses">@foreach($courses as $c)<option value="{{ $c }}">@endforeach</datalist></div>
                <div class="col-md-3"><label class="form-label small" for="lt">City</label><input class="form-control form-control-sm" id="lt" name="city" maxlength="120" value="{{ old('city') }}"></div>
                <div class="col-md-4"><label class="form-label small" for="ls">Source</label><select class="form-select form-select-sm" id="ls" name="source">@foreach($sources as $k => $v)<option value="{{ $k }}" {{ old('source', 'walk_in') === $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select></div>
                <div class="col-12"><label class="form-label small" for="lo">Note</label><input class="form-control form-control-sm" id="lo" name="note" maxlength="2000" value="{{ old('note') }}" placeholder="What they asked about"></div>
                <div class="col-12"><button class="btn btn-sm btn-brand" type="submit">Add lead</button></div>
            </form>
        </details>
    </div>

    <div class="pp-card">
        <nav class="crm-tabs" aria-label="Stages">
            <a class="btn btn-sm {{ $cur === '' && empty($f['due']) ? 'btn-brand' : 'btn-outline-secondary' }}" href="{{ route('erp-crm') }}">All <span class="badge text-bg-light">{{ $stageCounts->sum() }}</span></a>
            @foreach($stages as $k => $v)
                <a class="btn btn-sm {{ $cur === $k ? 'btn-brand' : 'btn-outline-secondary' }}" href="{{ route('erp-crm', ['stage' => $k]) }}">{{ $v }} <span class="badge text-bg-light">{{ $stageCounts[$k] ?? 0 }}</span></a>
            @endforeach
        </nav>
        <form method="GET" action="{{ route('erp-crm') }}" class="row g-2 mb-2">
            @if($cur)<input type="hidden" name="stage" value="{{ $cur }}">@endif
            <div class="col-md-5"><label class="visually-hidden" for="cq">Search</label><input class="form-control form-control-sm" id="cq" name="q" value="{{ $f['q'] ?? '' }}" placeholder="Search name, phone, email or course"></div>
            <div class="col-md-3"><label class="visually-hidden" for="cs">Source</label><select class="form-select form-select-sm" id="cs" name="source"><option value="">Any source</option>@foreach($sources as $k => $v)<option value="{{ $k }}" {{ ($f['source'] ?? '') === $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="visually-hidden" for="co">Owner</label><select class="form-select form-select-sm" id="co" name="owner"><option value="">Anyone</option><option value="me" {{ ($f['owner'] ?? '') === 'me' ? 'selected' : '' }}>Mine</option><option value="none" {{ ($f['owner'] ?? '') === 'none' ? 'selected' : '' }}>Unassigned</option></select></div>
            <div class="col-md-2 d-flex gap-1"><button class="btn btn-sm btn-brand flex-grow-1" type="submit">Filter</button><a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-crm', array_filter($f) + ['csv' => 1]) }}" target="_blank" rel="noopener" title="Download CSV"><i class="bi bi-download"></i></a></div>
        </form>
        @if($leads->isEmpty())
            <p class="text-muted mb-0">No enquiry here.</p>
        @else
        <div class="table-responsive"><table class="table align-middle">
            <thead><tr><th>Lead</th><th>Course</th><th>Source</th><th>Stage</th><th>Next follow-up</th><th>Owner</th></tr></thead>
            <tbody>
            @foreach($leads as $l)
                @php($fu = $l->next_followup_at ? \Illuminate\Support\Carbon::parse($l->next_followup_at, 'UTC') : null)
                <tr>
                    <td><a href="{{ route('erp-lead', $l->id) }}"><strong>{{ $l->name }}</strong></a><br><small class="text-muted">{{ $l->phone }}</small></td>
                    <td><small>{{ $l->course_interest ?: '—' }}</small></td>
                    <td><small>{{ $sources[$l->source] ?? $l->source }}</small></td>
                    <td><span class="badge {{ $stageBadge[$l->stage] ?? 'text-bg-light' }}">{{ $stages[$l->stage] ?? $l->stage }}</span></td>
                    <td><small class="{{ $fu && $fu->lt($now) && !in_array($l->stage, ['admitted', 'lost'], true) ? 'crm-due' : '' }}">{{ $fu ? $fu->copy()->tz($tz)->format('d M, h:i A') : '—' }}</small></td>
                    <td><small>{{ $l->owner_name ?: '—' }}</small></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
        {{ $leads->links('pagination::bootstrap-5') }}
        @endif
    </div>
</x-panel-page>
