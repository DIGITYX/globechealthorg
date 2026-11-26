<x-panel-page title="Online Exam Portal — Exam Mode" :back="route('admindashboard')" back-label="Admin panel">
    <div class="pp-card mb-3">
        <h2 class="mb-1">How the exam mode is decided</h2>
        <p class="small mb-0">From how the student was admitted, never chosen by the student or centre: <strong>study centre admission → offline exam</strong>, <strong>online admission on the website → online exam</strong>, <strong>added by the head office → you decide below</strong>, with a reason. Student records are not changed.</p>
    </div>

    <div class="pp-card mb-3">
        <h2 class="mb-3">Students by admission source (with enrollment number)</h2>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Admission source</th><th class="text-end">Students</th><th class="text-end">Online exam</th><th class="text-end">Offline exam</th><th class="text-end">Needs your decision</th></tr></thead>
                <tbody>
                @foreach($summary as $r)
                    <tr>
                        <td>{{ $r['label'] }}</td>
                        <td class="text-end">{{ number_format($r['enrolled']) }}</td>
                        <td class="text-end">{{ number_format($r['online']) }}</td>
                        <td class="text-end">{{ number_format($r['offline']) }}</td>
                        <td class="text-end">{!! $r['review'] ? '<span class="badge text-bg-warning">' . number_format($r['review']) . '</span>' : '0' !!}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot><tr class="fw-bold"><td>Total</td><td class="text-end">{{ number_format(collect($summary)->sum('enrolled')) }}</td><td class="text-end">{{ number_format(collect($summary)->sum('online')) }}</td><td class="text-end">{{ number_format(collect($summary)->sum('offline')) }}</td><td class="text-end">{{ number_format(collect($summary)->sum('review')) }}</td></tr></tfoot>
            </table>
        </div>
    </div>

    <div class="pp-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="mb-0">Head-office students</h2>
            <form method="GET" class="d-flex gap-2" role="search">
                <label class="visually-hidden" for="q">Search</label>
                <input class="form-control form-control-sm" id="q" name="q" value="{{ $search }}" placeholder="Enrollment no. or name">
                <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
            </form>
        </div>
        @if(empty($students))
            <p class="text-muted mb-0">No students were added directly by the head office{{ $search ? ' matching your search' : '' }}. Nothing needs a decision.</p>
        @else
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Student</th><th>List</th><th>Centre</th><th>Current mode</th><th>Decide</th></tr></thead>
                <tbody>
                @foreach($students as $st)
                    <tr>
                        <td><strong>{{ $st['name'] }}</strong><br><small class="text-muted">{{ $st['enrollment_no'] }}</small></td>
                        <td><small>{{ $st['source_label'] }}</small></td>
                        <td><small>{{ $st['institute'] ?: '—' }}</small></td>
                        <td>@if($st['mode'])<span class="badge {{ $st['mode'] === 'online' ? 'text-bg-primary' : 'text-bg-secondary' }}">{{ ucfirst($st['mode']) }}</span><br><small class="text-muted">{{ $st['reason'] }}</small>@else<span class="badge text-bg-warning">Needs decision</span>@endif</td>
                        <td style="min-width:260px">
                            <form method="POST" action="{{ route('admin-exam-mode-decide') }}" class="d-flex flex-wrap gap-1">
                                @csrf
                                <input type="hidden" name="student_source" value="{{ $st['source'] }}">
                                <input type="hidden" name="enrollment_no" value="{{ $st['enrollment_no'] }}">
                                <select class="form-select form-select-sm" name="mode" aria-label="Exam mode" style="max-width:110px"><option value="offline">Offline</option><option value="online">Online</option></select>
                                <input class="form-control form-control-sm" name="reason" placeholder="Reason" required minlength="5" style="max-width:150px" aria-label="Reason">
                                <button class="btn btn-sm btn-brand" type="submit">Save</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</x-panel-page>
