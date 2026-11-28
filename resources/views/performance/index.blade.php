<x-panel-page title="Student performance">
    @php
        $home = match ($actor['type']) { 'centre' => route('center-dashboard'), 'staff' => route('staff-dashboard'), default => null };
        $pc = fn ($v, $good = 60, $ok = 40) => $v === null ? '#999' : ($v >= $good ? '#1d7a3a' : ($v >= $ok ? '#c99a06' : '#b42318'));
        $min = \App\Support\AttendanceService::MIN_PCT;
    @endphp
    @if($home)<div class="d-flex mb-3"><a href="{{ $home }}" class="btn btn-sm btn-outline-secondary ms-auto"><i class="bi bi-arrow-left me-1"></i>{{ $actor['type'] === 'centre' ? 'Centre dashboard' : 'Staff portal' }}</a></div>@endif
    <div class="row g-3 mb-3">
        <div class="col-lg-5">
            <div class="pp-card h-100">
                <h2>Find a student</h2>
                <form method="GET" action="{{ route('performance') }}" class="d-flex gap-2"><label class="visually-hidden" for="pq">Enrollment no. or name</label><input class="form-control form-control-sm" id="pq" name="q" value="{{ $q }}" minlength="2" placeholder="Enrollment no. or name"><button class="btn btn-sm btn-brand" type="submit">Find</button></form>
                @if($found !== null)
                    @forelse($found as $s)
                        <a class="d-block border rounded p-2 mt-2 small text-decoration-none" style="color:inherit" href="{{ route('performance-student', [$s['source'], $s['enrollment_no']]) }}"><strong>{{ $s['name'] ?: '—' }}</strong> {{ $s['enrollment_no'] }}<div class="text-muted">{{ $s['course'] ?? '' }} · {{ $s['institute'] ?? '' }}</div></a>
                    @empty
                        <p class="small text-muted mt-2 mb-0">No student found.</p>
                    @endforelse
                @endif
            </div>
        </div>
        <div class="col-lg-7">
            <div class="pp-card h-100">
                <h2>Whole class</h2>
                <form method="GET" action="{{ route('performance') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-md-6"><label class="form-label small mb-1" for="pc">Course</label><select class="form-select form-select-sm" id="pc" name="course" required><option value="">Choose…</option>@foreach($courses as $c)<option value="{{ $c }}" @selected($f['course'] === $c)>{{ $c }}</option>@endforeach</select></div>
                    <div class="col-6 col-md-3"><label class="form-label small mb-1" for="ps">Session</label><input class="form-control form-control-sm" id="ps" name="session" value="{{ $f['session'] }}" list="ps-l" placeholder="Any"><datalist id="ps-l">@foreach($sessions as $s)<option value="{{ $s }}">@endforeach</datalist></div>
                    <div class="col-6 col-md-3"><label class="form-label small mb-1" for="pb">Batch</label><select class="form-select form-select-sm" id="pb" name="batch"><option value="">Any</option>@foreach($months as $m)<option @selected($f['batch'] === $m)>{{ $m }}</option>@endforeach</select></div>
                    @if(!$actor['institute'])<div class="col-12 col-md-6"><label class="form-label small mb-1" for="pi">Centre</label><select class="form-select form-select-sm" id="pi" name="institute"><option value="">All centres</option>@foreach($institutes as $i)<option value="{{ $i }}" @selected($f['institute'] === $i)>{{ $i }}</option>@endforeach</select></div>@endif
                    <div class="col-6 col-md-3"><div class="form-check mb-1"><input class="form-check-input" type="checkbox" name="only" value="flagged" id="po" @checked($f['only'])><label class="form-check-label small" for="po">Only with warnings</label></div></div>
                    <div class="col-6 col-md-3"><button class="btn btn-sm btn-brand w-100" type="submit">Show</button></div>
                </form>
            </div>
        </div>
    </div>
    @if($group !== null)
        @php
            $flagged = $group->filter(fn ($s) => $s['flags'])->count();
            $avg = fn ($k) => ($v = $group->pluck($k)->filter(fn ($x) => $x !== null))->isEmpty() ? null : (int) round($v->avg());
            $rows = ($f['only'] ? $group->filter(fn ($s) => $s['flags']) : $group)->sortByDesc(fn ($s) => count($s['flags']));
        @endphp
        <div class="row g-3 mb-3">
            <div class="col-6 col-md-3"><div class="pp-card h-100"><div class="small text-muted">Students</div><div class="fs-5 fw-bold">{{ $group->count() }}</div></div></div>
            <div class="col-6 col-md-3"><div class="pp-card h-100"><div class="small text-muted">Need attention</div><div class="fs-5 fw-bold" style="color:{{ $flagged ? '#b42318' : '#1d7a3a' }}">{{ $flagged }}</div></div></div>
            <div class="col-6 col-md-3"><div class="pp-card h-100"><div class="small text-muted">Average attendance</div><div class="fs-5 fw-bold">{{ $avg('att') === null ? '—' : $avg('att') . '%' }}</div></div></div>
            <div class="col-6 col-md-3"><div class="pp-card h-100"><div class="small text-muted">Average latest result</div><div class="fs-5 fw-bold">{{ $avg('result') === null ? '—' : $avg('result') . '%' }}</div></div></div>
        </div>
        <div class="pp-card">
            <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                <span class="small text-muted me-auto">Students with warnings first. Attendance below {{ $min }}%, result below 40%, a subject or online exam not passed, or less than 25% of the learning done.</span>
                <a class="btn btn-sm btn-outline-success" href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}"><i class="bi bi-download me-1"></i>Download CSV</a>
            </div>
            @if($rows->isEmpty())
                <p class="small text-muted mb-0">No students here.</p>
            @else
                <div class="table-responsive" style="max-height:70vh">
                    <table class="table table-sm align-middle mb-0 small">
                        <thead class="table-light" style="position:sticky;top:0;z-index:1"><tr><th scope="col">Student</th><th scope="col" class="text-center">Attendance</th><th scope="col" class="text-center">Result</th><th scope="col" class="text-center">Learning</th><th scope="col" class="text-center">Quiz</th><th scope="col" class="text-center">Exams passed</th><th scope="col">Warnings</th></tr></thead>
                        <tbody>
                        @foreach($rows->take(500) as $s)
                            <tr>
                                <td style="min-width:200px"><a href="{{ route('performance-student', [$s['source'], $s['enrollment_no']]) }}">{{ trim($s['name']) ?: '—' }}</a> <span class="text-muted">{{ $s['enrollment_no'] }}</span>@if(!$f['institute'] && $s['institute'])<div class="text-muted">{{ $s['institute'] }}</div>@endif</td>
                                <td class="text-center fw-bold" style="color:{{ $pc($s['att'], $min, $min - 15) }}">{{ $s['att'] === null ? '—' : $s['att'] . '%' }}</td>
                                <td class="text-center fw-bold" style="color:{{ $pc($s['result']) }}">{{ $s['result'] === null ? '—' : $s['result'] . '%' }}</td>
                                <td class="text-center" style="color:{{ $pc($s['lms'], 75, 25) }}">{{ $s['lms'] === null ? '—' : $s['lms'] . '%' }}</td>
                                <td class="text-center" style="color:{{ $pc($s['quiz']) }}">{{ $s['quiz'] === null ? '—' : $s['quiz'] . '%' }}</td>
                                <td class="text-center" style="color:{{ $pc($s['exam_pass']) }}">{{ $s['exam_pass'] === null ? '—' : $s['exam_pass'] . '%' }}</td>
                                <td>@foreach($s['flags'] as $fl)<span class="badge text-bg-danger fw-normal me-1 mb-1">{{ $fl }}</span>@endforeach</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @if($rows->count() > 500)<p class="small text-muted mt-2 mb-0">Showing 500 of {{ $rows->count() }}. Download the CSV for everyone.</p>@endif
            @endif
        </div>
    @endif
</x-panel-page>
