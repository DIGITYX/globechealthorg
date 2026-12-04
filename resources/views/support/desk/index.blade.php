<x-panel-page title="Help desk">
    @include('support._style')
    @php $tabs = ['open' => 'Waiting', 'overdue' => 'Overdue', 'replied' => 'Answered', 'resolved' => 'Resolved', 'all' => 'All']; @endphp
    <div class="hd">
        <div class="pp-card mb-3">
            <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                @foreach($tabs as $k => $label)
                    @php $n = $k === 'overdue' ? $overdue : ($k === 'all' ? $counts->sum() : ($counts[$k] ?? 0)); @endphp
                    <a href="{{ route('support-desk', array_filter(['status' => $k, 'category' => $f['category'], 'q' => $f['q'], 'mine' => $f['mine'] ? 1 : null])) }}"
                       class="btn btn-sm {{ $f['status'] === $k ? 'btn-brand' : ($k === 'overdue' && $n ? 'btn-outline-danger' : 'btn-outline-secondary') }}">{{ $label }} <span class="badge {{ $k === 'overdue' && $n ? 'text-bg-danger' : 'text-bg-light' }} ms-1">{{ $n }}</span></a>
                @endforeach
                @if($stats['rated'])<span class="ms-auto small text-muted"><i class="bi bi-star-fill text-warning"></i> {{ $stats['avg'] }} / 5 from {{ $stats['rated'] }} rating(s)</span>@endif
            </div>
            <form method="GET" action="{{ route('support-desk') }}" class="row g-2 align-items-end">
                <input type="hidden" name="status" value="{{ $f['status'] }}">
                <div class="col-md-4"><label class="form-label small mb-0" for="d-cat">Area</label>
                    <select class="form-select form-select-sm" id="d-cat" name="category"><option value="">All areas</option>@foreach($categories as $k => $label)<option value="{{ $k }}" @selected($f['category'] === $k)>{{ $label }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label small mb-0" for="d-q">Search</label>
                    <input class="form-control form-control-sm" id="d-q" name="q" value="{{ $f['q'] }}" placeholder="HD-00012, title, name, enrollment, centre"></div>
                <div class="col-auto"><div class="form-check"><input class="form-check-input" type="checkbox" name="mine" value="1" id="d-mine" @checked($f['mine'])><label class="form-check-label small" for="d-mine">Mine only</label></div></div>
                <div class="col-auto"><button class="btn btn-sm btn-brand" type="submit">Filter</button></div>
            </form>
        </div>
        <div class="pp-card">
            @forelse($tickets as $t)
                @php $late = $t->status === 'open' && $t->due_at && \Illuminate\Support\Carbon::parse($t->due_at, 'UTC')->isPast(); @endphp
                <a class="hd-item" href="{{ route('support-desk-show', $t->id) }}">
                    <div class="me-auto">
                        <div class="hd-title">@if($t->priority !== 'normal')<span class="badge {{ $t->priority === 'urgent' ? 'text-bg-danger' : 'text-bg-warning' }} me-1">{{ $priorities[$t->priority] }}</span>@endif{{ $t->subject }}</div>
                        <div class="small text-muted">{{ \App\Support\Helpdesk::ref($t->id) }} · {{ \App\Support\Helpdesk::label($t->category) }} · {{ $t->requester_type === 'centre' ? 'Centre' : 'Student' }}: {{ $t->requester_name ?: '—' }}@if($t->requester_type === 'student' && $t->institute_name) ({{ $t->institute_name }})@endif
                            · {{ $t->assigned_name ? 'with ' . $t->assigned_name : 'not assigned' }}</div>
                        <div class="small {{ $late ? 'text-danger fw-bold' : 'text-muted' }}">@if($t->status === 'open'){{ $late ? 'Overdue — was due ' : 'Answer by ' }}{{ \App\Support\Helpdesk::when($t->due_at) }}@else Last activity {{ \App\Support\Helpdesk::when($t->last_activity_at) }}@endif</div>
                    </div>
                    <span class="hd-st hd-st-{{ $t->status }}">{{ $statuses[$t->status] ?? $t->status }}</span>
                </a>
            @empty
                <p class="text-muted small mb-0">No requests here.</p>
            @endforelse
            <div class="mt-3">{{ $tickets->links() }}</div>
        </div>
    </div>
</x-panel-page>
