<x-panel-page title="Student attendance">
    @include('attendance._nav')
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="pp-card">
                <h2>Take attendance for a class</h2>
                <p class="small text-muted">Choose the class group. The next page lists every enrolled student; all start as Present, change only the absent ones.</p>
                <form method="POST" action="{{ route('attendance-start') }}" class="row g-2">
                    @csrf
                    <div class="col-12"><label class="form-label small fw-semibold mb-1" for="a-course">Course</label>
                        <select class="form-select form-select-sm" id="a-course" name="course" required><option value="">Choose…</option>@foreach($courses as $c)<option value="{{ $c }}" @selected(old('course', $f['course']) === $c)>{{ $c }}</option>@endforeach</select></div>
                    <div class="col-6"><label class="form-label small fw-semibold mb-1" for="a-session">Session <span class="text-muted fw-normal">(optional)</span></label>
                        <input class="form-control form-control-sm" id="a-session" name="session" list="a-sessions" value="{{ old('session') }}" maxlength="60" placeholder="Any"><datalist id="a-sessions">@foreach($sessions as $s)<option value="{{ $s }}">@endforeach</datalist></div>
                    <div class="col-6"><label class="form-label small fw-semibold mb-1" for="a-batch">Batch month <span class="text-muted fw-normal">(optional)</span></label>
                        <select class="form-select form-select-sm" id="a-batch" name="batch_month"><option value="">Any</option>@foreach($months as $m)<option @selected(old('batch_month') === $m)>{{ $m }}</option>@endforeach</select></div>
                    @if(!$actor['institute'])
                        <div class="col-12"><label class="form-label small fw-semibold mb-1" for="a-inst">Study centre <span class="text-muted fw-normal">(optional)</span></label>
                            <select class="form-select form-select-sm" id="a-inst" name="institute"><option value="">All centres</option>@foreach($institutes as $i)<option value="{{ $i }}" @selected(old('institute') === $i)>{{ $i }}</option>@endforeach</select></div>
                    @endif
                    <div class="col-12"><label class="form-label small fw-semibold mb-1" for="a-subject">Subject <span class="text-muted fw-normal">(optional)</span></label><input class="form-control form-control-sm" id="a-subject" name="subject" value="{{ old('subject') }}" maxlength="150"></div>
                    <div class="col-6"><label class="form-label small fw-semibold mb-1" for="a-date">Date</label><input type="date" class="form-control form-control-sm" id="a-date" name="held_on" value="{{ old('held_on', now('Asia/Kolkata')->toDateString()) }}" max="{{ now('Asia/Kolkata')->toDateString() }}" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold mb-1" for="a-period">Period / time <span class="text-muted fw-normal">(optional)</span></label><input class="form-control form-control-sm" id="a-period" name="period" value="{{ old('period') }}" maxlength="40" placeholder="e.g. 10:00 AM"></div>
                    <div class="col-12"><label class="form-label small fw-semibold mb-1" for="a-topic">Topic taught <span class="text-muted fw-normal">(optional)</span></label><input class="form-control form-control-sm" id="a-topic" name="topic" value="{{ old('topic') }}" maxlength="250"></div>
                    <div class="col-12"><button class="btn btn-brand w-100" type="submit">Open the student list <i class="bi bi-arrow-right ms-1"></i></button></div>
                </form>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="pp-card">
                <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                    <h2 class="me-auto mb-0">Attendance taken</h2>
                    <form method="GET" action="{{ route('attendance') }}" class="d-flex gap-1"><label class="visually-hidden" for="fl-course">Course</label><select class="form-select form-select-sm" id="fl-course" name="course" style="max-width:240px" onchange="this.form.submit()"><option value="">All courses</option>@foreach($courses as $c)<option value="{{ $c }}" @selected($f['course'] === $c)>{{ $c }}</option>@endforeach</select></form>
                </div>
                @forelse($list as $s)
                    <div class="d-flex flex-wrap gap-2 align-items-center border-top py-2 small">
                        <div class="me-auto" style="min-width:0">
                            <strong>{{ \Illuminate\Support\Carbon::parse($s->held_on)->format('d M Y') }}</strong>@if($s->period) · {{ $s->period }}@endif · {{ $s->course_name }}
                            <div class="text-muted">{{ collect([$s->subject, $s->session, $s->batch_month, $s->institute_name ?: 'All centres'])->filter()->implode(' · ') }} · by {{ $s->taken_by_name }}</div>
                        </div>
                        @if(isset($marked[$s->id]))<span class="badge text-bg-success">{{ $s->present }} / {{ $s->total }} present</span>@else<span class="badge text-bg-warning">Not saved yet</span>@endif
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('attendance-take', $s->id) }}">Open</a>
                    </div>
                @empty
                    <p class="small text-muted mb-0">No attendance taken yet.</p>
                @endforelse
                <div class="mt-2">{{ $list->links() }}</div>
            </div>
        </div>
    </div>
</x-panel-page>
