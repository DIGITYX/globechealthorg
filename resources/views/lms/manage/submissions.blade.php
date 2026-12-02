<x-panel-page :title="'Assignments — ' . $course->title" :back="route('lms-course', $course->id)" back-label="Course editor">
    @php
        $tz = 'Asia/Kolkata';
        $tabs = ['pending' => 'To mark', 'returned' => 'Returned', 'graded' => 'Marked', 'all' => 'All'];
        $n = ['pending' => $counts['submitted'] ?? 0, 'returned' => $counts['returned'] ?? 0, 'graded' => $counts['graded'] ?? 0];
        $n['all'] = array_sum($n);
    @endphp
    <div class="d-flex flex-wrap gap-2 mb-3" role="group" aria-label="Filter submissions">
        @foreach($tabs as $k => $label)
            <a href="{{ route('lms-submissions', [$course->id, 'show' => $k]) }}" class="btn btn-sm {{ $filter === $k ? 'btn-brand' : 'btn-outline-secondary' }}" @if($filter === $k) aria-current="page" @endif>{{ $label }} <span class="badge text-bg-light">{{ $n[$k] }}</span></a>
        @endforeach
    </div>

    @if($assignments->isEmpty())
        <div class="pp-card"><p class="text-muted mb-0">This course has no assignment yet. Add a lesson of type "Assignment" in the course editor.</p></div>
    @endif

    @foreach($assignments as $a)
        @php($list = $subs[$a->id] ?? collect())
        <div class="pp-card mb-3">
            <div class="d-flex flex-wrap justify-content-between gap-2">
                <h2 class="mb-1" style="font-size:16px"><i class="bi bi-journal-arrow-up me-1"></i>{{ $a->title }} <small class="text-muted fw-normal">· {{ $a->module_title }}</small></h2>
                <span class="small text-muted">Full marks {{ $a->max_marks ?? 10 }}@if($a->due_at) · due {{ \Illuminate\Support\Carbon::parse($a->due_at, 'UTC')->tz($tz)->format('d M Y, h:i A') }}@endif</span>
            </div>
            @if($list->isEmpty())
                <p class="small text-muted mb-0">Nothing here.</p>
            @else
            <div class="list-group">
                @foreach($list as $s)
                    <div class="list-group-item">
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <strong class="me-auto">{{ $s->student_name ?: '—' }} <span class="text-muted fw-normal small">{{ $s->enrollment_no }}</span></strong>
                            @if($s->is_late)<span class="badge text-bg-warning">Late</span>@endif
                            @if($s->times_submitted > 1)<span class="badge text-bg-light border">Sent {{ $s->times_submitted }}×</span>@endif
                            <span class="badge {{ $s->status === 'graded' ? 'text-bg-success' : ($s->status === 'returned' ? 'text-bg-danger' : 'text-bg-primary') }}">{{ $s->status === 'graded' ? 'Marked ' . rtrim(rtrim(number_format((float) $s->marks, 2), '0'), '.') . '/' . ($a->max_marks ?? 10) : ucfirst($s->status) }}</span>
                            <span class="small text-muted">{{ \Illuminate\Support\Carbon::parse($s->submitted_at, 'UTC')->tz($tz)->format('d M, h:i A') }}</span>
                        </div>
                        @if($s->answer)<div class="small mt-2 p-2 rounded" style="background:#fbf7ea;white-space:pre-line;max-height:240px;overflow:auto">{{ $s->answer }}</div>@endif
                        @if($s->file_path)<div class="small mt-2"><a href="{{ route('lms-submission-file', [$course->id, $s->id]) }}" target="_blank" rel="noopener"><i class="bi bi-paperclip me-1"></i>{{ $s->file_name ?: 'Attached file' }}</a></div>@endif
                        @if($s->feedback)<div class="small mt-2 text-muted"><strong>Feedback:</strong> {{ $s->feedback }}</div>@endif
                        <details class="mt-2" {{ $s->status === 'submitted' ? 'open' : '' }}><summary class="small fw-semibold" style="color:{{ brand('primary', '#7a0202') }}">{{ $s->status === 'submitted' ? 'Mark this' : 'Change marking' }}</summary>
                            <form method="POST" action="{{ route('lms-submission-grade', [$course->id, $s->id]) }}" class="row g-2 mt-1">
                                @csrf
                                <div class="col-md-2"><label class="form-label small" for="mk-{{ $s->id }}">Marks (of {{ $a->max_marks ?? 10 }})</label><input type="number" step="0.5" min="0" max="{{ $a->max_marks ?? 10 }}" class="form-control form-control-sm" id="mk-{{ $s->id }}" name="marks" value="{{ $s->marks !== null ? (float) $s->marks : '' }}"></div>
                                <div class="col-md-7"><label class="form-label small" for="fb-{{ $s->id }}">Feedback to the student</label><textarea class="form-control form-control-sm" id="fb-{{ $s->id }}" name="feedback" rows="2" maxlength="3000">{{ $s->feedback }}</textarea></div>
                                <div class="col-md-3 d-flex flex-column gap-1 justify-content-end">
                                    <button class="btn btn-sm btn-brand" type="submit" name="action" value="grade"><i class="bi bi-check2 me-1"></i>Save marks</button>
                                    <button class="btn btn-sm btn-outline-danger" type="submit" name="action" value="return"><i class="bi bi-arrow-counterclockwise me-1"></i>Return for rework</button>
                                </div>
                            </form>
                        </details>
                    </div>
                @endforeach
            </div>
            @endif
        </div>
    @endforeach
</x-panel-page>
