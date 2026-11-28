<x-panel-page title="Doubt clearance" :back="$actor['type'] === 'staff' ? route('staff-dashboard') : null" back-label="Staff portal">
    @php $tabs = ['open' => 'Waiting for answer', 'answered' => 'Answered', 'solved' => 'Solved', 'all' => 'All']; @endphp
    <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach($tabs as $k => $label)
            <a href="{{ route('doubt-desk', array_filter(['status' => $k, 'mine' => $mine ? 1 : null, 'q' => $q, 'course' => $course])) }}" class="btn btn-sm {{ $status === $k ? 'btn-brand' : 'btn-outline-secondary' }}" @if($status === $k) aria-current="page" @endif>{{ $label }} <span class="badge {{ $status === $k ? 'bg-light text-dark' : 'text-bg-secondary' }} ms-1">{{ $k === 'all' ? $counts->sum() : ($counts[$k] ?? 0) }}</span></a>
        @endforeach
    </div>
    <div class="pp-card">
        <form method="GET" action="{{ route('doubt-desk') }}" class="row g-2 align-items-end mb-3">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="col-12 col-md-4"><label class="form-label small mb-1" for="dq">Search</label><input class="form-control form-control-sm" id="dq" name="q" value="{{ $q }}" placeholder="Title, subject, name or enrollment"></div>
            <div class="col-12 col-md-4"><label class="form-label small mb-1" for="dcourse">Course</label><select class="form-select form-select-sm" id="dcourse" name="course"><option value="">All courses</option>@foreach($courses as $c)<option value="{{ $c }}" @selected($course === $c)>{{ $c }}</option>@endforeach</select></div>
            @if($actor['type'] === 'staff')<div class="col-6 col-md-2"><div class="form-check mb-1"><input class="form-check-input" type="checkbox" name="mine" value="1" id="dmine" @checked($mine)><label class="form-check-label small" for="dmine">Only mine</label></div></div>@endif
            <div class="col-6 col-md-2"><button class="btn btn-sm btn-brand w-100" type="submit">Filter</button></div>
        </form>
        @if($doubts->isEmpty())
            <p class="text-muted small mb-0">No doubts here.</p>
        @else
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th scope="col">Doubt</th><th scope="col">Student</th><th scope="col">Course</th><th scope="col">Teacher</th><th scope="col">Last activity</th><th scope="col">Action</th></tr></thead>
                    <tbody>
                    @foreach($doubts as $d)
                        <tr>
                            <td style="min-width:220px"><strong>{{ $d->title }}</strong>@if($d->subject)<div class="small text-muted">{{ $d->subject }}</div>@endif</td>
                            <td class="small">{{ $d->student_name ?: '—' }}<div class="text-muted">{{ $d->enrollment_no }}</div></td>
                            <td class="small">{{ $d->course_name ?: '—' }}</td>
                            <td class="small">{{ $d->staff_name ?: '—' }}</td>
                            <td class="small text-nowrap">{{ \App\Http\Controllers\DoubtController::when($d->last_activity_at) }}</td>
                            <td><a class="btn btn-sm btn-brand" href="{{ route('doubt-desk-show', $d->id) }}">{{ $d->status === 'open' ? 'Answer' : 'Open' }}</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $doubts->links() }}</div>
        @endif
    </div>
</x-panel-page>
