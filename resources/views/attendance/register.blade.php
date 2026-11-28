<x-panel-page title="Attendance register">
    @include('attendance._nav')
    <div class="pp-card mb-3">
        <form method="GET" action="{{ route('attendance-register') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-4"><label class="form-label small mb-1" for="r-course">Course</label><select class="form-select form-select-sm" id="r-course" name="course" required><option value="">Choose…</option>@foreach($courses as $c)<option value="{{ $c }}" @selected($f['course'] === $c)>{{ $c }}</option>@endforeach</select></div>
            <div class="col-6 col-md-2"><label class="form-label small mb-1" for="r-session">Session</label><input class="form-control form-control-sm" id="r-session" name="session" value="{{ $f['session'] }}" list="r-sessions" placeholder="Any"><datalist id="r-sessions">@foreach($sessions as $s)<option value="{{ $s }}">@endforeach</datalist></div>
            <div class="col-6 col-md-2"><label class="form-label small mb-1" for="r-batch">Batch</label><select class="form-select form-select-sm" id="r-batch" name="batch"><option value="">Any</option>@foreach($months as $m)<option @selected($f['batch'] === $m)>{{ $m }}</option>@endforeach</select></div>
            @if(!$actor['institute'])<div class="col-12 col-md-4"><label class="form-label small mb-1" for="r-inst">Centre</label><select class="form-select form-select-sm" id="r-inst" name="institute"><option value="">All centres</option>@foreach($institutes as $i)<option value="{{ $i }}" @selected($f['institute'] === $i)>{{ $i }}</option>@endforeach</select></div>@endif
            <div class="col-6 col-md-2"><label class="form-label small mb-1" for="r-from">From</label><input type="date" class="form-control form-control-sm" id="r-from" name="from" value="{{ $f['from']->toDateString() }}"></div>
            <div class="col-6 col-md-2"><label class="form-label small mb-1" for="r-to">To</label><input type="date" class="form-control form-control-sm" id="r-to" name="to" value="{{ $f['to']->toDateString() }}"></div>
            <div class="col-12 col-md-2"><button class="btn btn-sm btn-brand w-100" type="submit">Show</button></div>
        </form>
    </div>
    @if($grid)
        @php
            $low = $grid['students']->filter(fn ($s) => $s['pct'] !== null && $s['pct'] < $min)->count();
            $avg = $grid['students']->whereNotNull('pct')->avg('pct');
        @endphp
        <div class="row g-3 mb-3">
            <div class="col-6 col-md-3"><div class="pp-card h-100"><div class="small text-muted">Students</div><div class="fs-5 fw-bold">{{ $grid['students']->count() }}</div></div></div>
            <div class="col-6 col-md-3"><div class="pp-card h-100"><div class="small text-muted">Classes held</div><div class="fs-5 fw-bold">{{ $grid['sessions']->count() }} <span class="small fw-normal text-muted">+ {{ $grid['online'] }} online</span></div></div></div>
            <div class="col-6 col-md-3"><div class="pp-card h-100"><div class="small text-muted">Average attendance</div><div class="fs-5 fw-bold">{{ $avg === null ? '—' : round($avg) . '%' }}</div></div></div>
            <div class="col-6 col-md-3"><div class="pp-card h-100"><div class="small text-muted">Below {{ $min }}%</div><div class="fs-5 fw-bold" style="color:{{ $low ? '#b42318' : '#1d7a3a' }}">{{ $low }}</div></div></div>
        </div>
        <div class="pp-card">
            <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                <span class="small text-muted me-auto">{{ $f['from']->format('d M Y') }} – {{ $f['to']->format('d M Y') }}. Online classes of the same course are included in the %.</span>
                <a class="btn btn-sm btn-outline-success" href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}"><i class="bi bi-download me-1"></i>Download CSV</a>
            </div>
            @if($grid['students']->isEmpty())
                <p class="small text-muted mb-0">No students in this group.</p>
            @else
                <div class="table-responsive" style="max-height:70vh">
                    <table class="table table-sm table-bordered align-middle mb-0 small" style="white-space:nowrap">
                        <thead class="table-light" style="position:sticky;top:0;z-index:1">
                            <tr>
                                <th scope="col">Student</th>
                                @foreach($grid['sessions'] as $s)<th scope="col" class="text-center" title="{{ $s->subject }} {{ $s->topic }}">{{ \Illuminate\Support\Carbon::parse($s->held_on)->format('d M') }}</th>@endforeach
                                <th scope="col" class="text-center">Present / held</th><th scope="col" class="text-center">%</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($grid['students']->sortBy('pct') as $st)
                            <tr>
                                <th scope="row" class="fw-normal">{{ trim($st['name']) ?: '—' }} <span class="text-muted">{{ $st['enrollment_no'] }}</span></th>
                                @foreach($grid['sessions'] as $s)
                                    @php $v = $st['cells'][$s->id] ?? null; @endphp
                                    <td class="text-center fw-bold" style="color:{{ ['P' => '#1d7a3a', 'L' => '#c99a06', 'A' => '#b42318', 'E' => '#5b6b7d'][$v] ?? '#bbb' }}">{{ $v ?? '·' }}</td>
                                @endforeach
                                <td class="text-center">{{ $st['present'] }} / {{ $st['held'] }}</td>
                                <td class="text-center fw-bold" style="color:{{ $st['pct'] === null ? '#888' : ($st['pct'] < $min ? '#b42318' : '#1d7a3a') }}">{{ $st['pct'] === null ? '—' : $st['pct'] . '%' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @else
        <div class="pp-card small text-muted">Choose a course to see the register.</div>
    @endif
</x-panel-page>
