<x-panel-page title="ERP — Attendance" :back="route('erp-employees')" back-label="Employees">
    @php
        $colors = ['P' => 'success', 'A' => 'danger', 'H' => 'warning', 'L' => 'info', 'U' => 'secondary', 'O' => 'dark'];
    @endphp
    <div class="pp-card mb-3">
        <form method="GET" action="{{ route('erp-attendance') }}" class="d-flex flex-wrap gap-2 align-items-end">
            <div><label class="form-label small" for="ad">Day</label><input type="date" class="form-control form-control-sm" id="ad" name="day" value="{{ $day }}" max="{{ now('Asia/Kolkata')->toDateString() }}"></div>
            <button class="btn btn-sm btn-brand" type="submit">Open</button>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-attendance', ['day' => \Illuminate\Support\Carbon::parse($day)->subDay()->toDateString()]) }}">‹ Previous day</a>
            @if($day < now('Asia/Kolkata')->toDateString())<a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-attendance', ['day' => \Illuminate\Support\Carbon::parse($day)->addDay()->toDateString()]) }}">Next day ›</a>@endif
        </form>
    </div>
    <div class="pp-card mb-3">
        <h2>{{ \Illuminate\Support\Carbon::parse($day)->format('l, d M Y') }}</h2>
        @if($emps->isEmpty())
            <p class="text-muted mb-0">Nobody was employed on this day. Add employees first.</p>
        @else
        <form method="POST" action="{{ route('erp-attendance-save') }}">
            @csrf
            <input type="hidden" name="day" value="{{ $day }}">
            <div class="d-flex flex-wrap gap-2 mb-2 small">
                <span class="text-muted">Mark everyone:</span>
                @foreach(['P', 'O'] as $k)<button type="button" class="btn btn-sm btn-outline-{{ $colors[$k] }}" onclick="document.querySelectorAll('.att-r[value=&quot;{{ $k }}&quot;]').forEach(function(r){r.checked=true})">{{ $statuses[$k] }}</button>@endforeach
            </div>
            <div class="table-responsive"><table class="table table-sm align-middle">
                <thead><tr><th>Employee</th><th>Status</th><th>Note</th></tr></thead>
                <tbody>
                @foreach($emps as $e)
                    @php($cur = $marks[$e->id]->status ?? '')
                    <tr>
                        <td><strong>{{ $e->name }}</strong><br><small class="text-muted">{{ $e->designation }}</small></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1" role="radiogroup" aria-label="Attendance of {{ $e->name }}">
                                @foreach($statuses as $k => $v)
                                    <input type="radio" class="btn-check att-r" name="mark[{{ $e->id }}]" id="m{{ $e->id }}{{ $k }}" value="{{ $k }}" {{ $cur === $k ? 'checked' : '' }}>
                                    <label class="btn btn-sm btn-outline-{{ $colors[$k] }}" for="m{{ $e->id }}{{ $k }}" title="{{ $v }}">{{ $k }}</label>
                                @endforeach
                                <input type="radio" class="btn-check" name="mark[{{ $e->id }}]" id="m{{ $e->id }}x" value="" {{ $cur === '' ? 'checked' : '' }}>
                                <label class="btn btn-sm btn-outline-light text-muted border" for="m{{ $e->id }}x" title="Not marked">–</label>
                            </div>
                        </td>
                        <td><input class="form-control form-control-sm" name="note[{{ $e->id }}]" value="{{ $marks[$e->id]->note ?? '' }}" maxlength="190" aria-label="Note for {{ $e->name }}"></td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
            <p class="small text-muted">{{ collect($statuses)->map(fn ($v, $k) => $k . ' = ' . $v)->implode(' · ') }}. Days not marked count as present for pay.</p>
            <button class="btn btn-brand" type="submit"><i class="bi bi-check2-all me-1"></i>Save attendance</button>
        </form>
        @endif
    </div>
    <div class="pp-card">
        <h2>{{ \Illuminate\Support\Carbon::parse($month . '-01')->format('F Y') }} — summary</h2>
        <div class="table-responsive"><table class="table table-sm">
            <thead><tr><th>Employee</th>@foreach($statuses as $k => $v)<th class="text-center" title="{{ $v }}">{{ $k }}</th>@endforeach</tr></thead>
            <tbody>
            @foreach($allEmps as $e)
                @php($c = ($sum[$e->id] ?? collect())->pluck('n', 'status'))
                <tr><td><small>{{ $e->name }}</small></td>@foreach($statuses as $k => $v)<td class="text-center"><small>{{ $c[$k] ?? '' }}</small></td>@endforeach</tr>
            @endforeach
            </tbody>
        </table></div>
    </div>
</x-panel-page>
