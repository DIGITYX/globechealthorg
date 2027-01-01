<x-panel-page title="Fraud reports — fake centres, fake documents, money demanded" :back="route('admindashboard')" back-label="Admin panel">
    @if (session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger py-2"><ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="pp-card mb-3">
        <h2>How this works</h2>
        <p class="small text-muted mb-0">
            Anyone can send a report from the public <a href="{{ route('report-fraud') }}" target="_blank" rel="noopener">Report fraud</a>
            page, with or without giving their name. A report is <b>never deleted</b>: when it turns out to be
            unfounded, mark it &ldquo;Checked, nothing found&rdquo; and write why &mdash; if the same centre is
            reported again, that finding is what you will want to read.
            An anonymous report has no contact details stored at all, so it cannot be replied to.
        </p>
    </div>

    <div class="pp-card mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="small text-muted">{{ $counts['all'] }} in all &middot; {{ $counts['open'] }} still open</span>
            <div class="ms-auto d-flex flex-wrap gap-1">
                <a href="{{ route('admin-fraud-reports') }}" class="btn btn-sm btn-outline-{{ $only === '' ? 'danger' : 'secondary' }}">All</a>
                @foreach($statuses as $key => $label)
                    <a href="{{ route('admin-fraud-reports', ['status' => $key]) }}"
                       class="btn btn-sm btn-outline-{{ $only === $key ? 'danger' : 'secondary' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </div>

    @forelse($rows as $row)
        <div class="pp-card mb-3">
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start">
                <div>
                    <h2 class="mb-1">FR-{{ $row->id }} &middot; {{ $row->subject }}</h2>
                    <div class="small text-muted">
                        {{ $row->kindLabel() }} &middot;
                        {{ $row->created_at?->timezone('Asia/Kolkata')->format('d M Y, g:i a') }} &middot;
                        @if($row->is_anonymous)<b>Anonymous</b>@else{{ $row->reporter_name ?: 'No name given' }}@endif
                    </div>
                </div>
                <span class="badge bg-{{ in_array($row->status, ['new', 'checking'], true) ? 'warning text-dark' : 'secondary-subtle text-secondary' }}">{{ $row->statusLabel() }}</span>
            </div>

            <div class="row g-2 small mt-2">
                @if($row->about_centre)<div class="col-md-4"><b>Centre named</b><br>{{ $row->about_centre }}</div>@endif
                @if($row->about_person)<div class="col-md-4"><b>Person named</b><br>{{ $row->about_person }}</div>@endif
                @if($row->about_document)<div class="col-md-4"><b>Document</b><br>{{ $row->about_document }}</div>@endif
                @unless($row->is_anonymous)
                    @if($row->reporter_phone)<div class="col-md-4"><b>Phone</b><br>{{ $row->reporter_phone }}</div>@endif
                    @if($row->reporter_email)<div class="col-md-4"><b>Email</b><br>{{ $row->reporter_email }}</div>@endif
                @endunless
                @if($row->evidence_path)
                    <div class="col-md-4"><b>Attachment</b><br><a href="{{ route('admin-fraud-report-evidence', $row->id) }}">{{ $row->evidence_name ?: 'Download' }}</a></div>
                @endif
            </div>

            <p class="small mt-3 mb-2" style="white-space: pre-line">{{ $row->details }}</p>

            @if($row->office_note)
                <div class="alert alert-light border py-2 small mb-2"><b>Office note:</b> {{ $row->office_note }}</div>
            @endif

            <form method="POST" action="{{ route('admin-fraud-report-status', $row->id) }}" class="row g-2">
                @csrf
                <div class="col-md-3">
                    <label for="fr-status-{{ $row->id }}" class="form-label small mb-0">Where this has got to</label>
                    <select id="fr-status-{{ $row->id }}" name="status" class="form-select form-select-sm">
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($row->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-7">
                    <label for="fr-note-{{ $row->id }}" class="form-label small mb-0">What you found, or what was done (empty = keep the note above)</label>
                    <input id="fr-note-{{ $row->id }}" name="office_note" class="form-control form-control-sm" maxlength="2000">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-sm w-100" style="background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};font-weight:600">Save</button>
                </div>
            </form>
        </div>
    @empty
        <div class="pp-card"><p class="small text-muted mb-0">No reports{{ $only ? ' with that status' : '' }}.</p></div>
    @endforelse
</x-panel-page>
