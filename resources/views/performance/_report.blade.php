{{-- One student's performance report (used by the student page and the staff / centre page). --}}
@php
    $pc = fn ($v, $good = 60, $ok = 40) => $v === null ? '#888' : ($v >= $good ? '#1d7a3a' : ($v >= $ok ? '#c99a06' : '#b42318'));
    $fmt = fn ($v) => $v === null ? '—' : rtrim(rtrim(number_format((float) $v, 1), '0'), '.') . '%';
    $lastSem = $r['semesters']->last();
    $examPass = $r['exams']->count() ? (int) round(100 * $r['exams']->where('passed', true)->count() / $r['exams']->count()) : null;
    $min = \App\Support\AttendanceService::MIN_PCT;
@endphp
<style>
    .pf .pf-k { background: #fff; border: 1px solid #f0dfc0; border-radius: 14px; padding: 14px; height: 100%; }
    .pf .pf-k .l { font-size: 12px; text-transform: uppercase; letter-spacing: .04em; color: #6b6b6b; font-weight: 700; }
    .pf .pf-k .v { font-size: 26px; font-weight: 800; line-height: 1.2; }
    .pf .pf-k .s { font-size: 12px; color: #6b6b6b; }
    .pf .pf-box { background: #fff; border: 1px solid #f0dfc0; border-radius: 14px; padding: 16px; margin-bottom: 14px; }
    .pf .pf-box h2 { font-size: 17px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; margin: 0 0 10px; }
    .pf .pf-bar { height: 8px; background: #f1e6c8; border-radius: 4px; overflow: hidden; }
    .pf .pf-bar span { display: block; height: 100%; }
    .pf .pf-row { display: flex; gap: 10px; align-items: center; padding: 8px 0; border-top: 1px solid #f4ead0; font-size: 14px; }
    .pf .pf-row:first-of-type { border-top: 0; }
    .pf .pf-flag { background: #fdecea; color: #8f1d14; border-radius: 20px; padding: 4px 12px; font-size: 13px; font-weight: 600; display: inline-block; margin: 0 6px 6px 0; }
</style>
<div class="pf">
    @if($r['flags'])
        <div class="pf-box" style="border-color:#f3c2bd;background:#fff8f7">
            <h2 class="mb-2"><i class="bi bi-exclamation-triangle me-1"></i>Needs attention</h2>
            @foreach($r['flags'] as $flag)<span class="pf-flag">{{ $flag }}</span>@endforeach
        </div>
    @endif
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3"><div class="pf-k"><div class="l">Attendance</div><div class="v" style="color:{{ $pc($r['attendance']['pct'], $min, $min - 15) }}">{{ $fmt($r['attendance']['pct']) }}</div><div class="s">{{ $r['attendance']['present'] }} of {{ $r['attendance']['held'] }} classes</div></div></div>
        <div class="col-6 col-lg-3"><div class="pf-k"><div class="l">Latest result</div><div class="v" style="color:{{ $pc($lastSem['pct'] ?? null) }}">{{ $fmt($lastSem['pct'] ?? null) }}</div><div class="s">{{ $lastSem ? $lastSem['label'] : 'No approved result yet' }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="pf-k"><div class="l">Learning done</div><div class="v" style="color:{{ $pc($r['lms']['pct'], 75, 25) }}">{{ $fmt($r['lms']['pct']) }}</div><div class="s">{{ $r['lms']['total'] ? $r['lms']['done'] . ' of ' . $r['lms']['total'] . ' lessons' : 'No learning course yet' }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="pf-k"><div class="l">Online exams passed</div><div class="v" style="color:{{ $pc($examPass) }}">{{ $fmt($examPass) }}</div><div class="s">{{ $r['exams']->count() }} {{ $r['exams']->count() === 1 ? 'exam' : 'exams' }} with results</div></div></div>
    </div>
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="pf-box">
                <h2><i class="bi bi-award me-1"></i>Semester results</h2>
                @forelse($r['semesters'] as $s)
                    <div class="pf-row">
                        <div class="flex-grow-1" style="min-width:0">
                            <div class="fw-semibold">{{ $s['label'] }} <span class="text-muted small fw-normal">· {{ $s['subjects'] }} subjects</span></div>
                            <div class="pf-bar my-1"><span style="width:{{ min(100, $s['pct'] ?? 0) }}%;background:{{ $pc($s['pct']) }}"></span></div>
                            <div class="small text-muted">@if($s['best'])Best: {{ $s['best'] }}@endif @if($s['weak'] && $s['weak'] !== $s['best']) · Needs work: {{ $s['weak'] }}@endif</div>
                        </div>
                        <div class="text-end"><div class="fw-bold" style="color:{{ $pc($s['pct']) }}">{{ $fmt($s['pct']) }}</div><div class="small text-muted text-nowrap">{{ rtrim(rtrim(number_format($s['got'], 1), '0'), '.') }} / {{ rtrim(rtrim(number_format($s['max'], 1), '0'), '.') }}</div>@if($s['failed'])<span class="badge text-bg-danger">{{ $s['failed'] }} not passed</span>@endif</div>
                    </div>
                @empty
                    <p class="small text-muted mb-0">No approved semester result yet.</p>
                @endforelse
            </div>
            <div class="pf-box">
                <h2><i class="bi bi-laptop me-1"></i>Online exams</h2>
                @forelse($r['exams'] as $e)
                    <div class="pf-row">
                        <div class="flex-grow-1" style="min-width:0"><div class="fw-semibold" style="overflow-wrap:anywhere">{{ $e['title'] }}</div><div class="small text-muted">{{ $e['date']->format('d M Y') }} · pass mark {{ rtrim(rtrim(number_format($e['pass'], 2), '0'), '.') }}</div></div>
                        <div class="text-end"><div class="fw-bold">{{ rtrim(rtrim(number_format($e['score'], 2), '0'), '.') }}</div><span class="badge {{ $e['passed'] ? 'text-bg-success' : 'text-bg-danger' }}">{{ $e['passed'] ? 'Passed' : 'Not passed' }}</span></div>
                    </div>
                @empty
                    <p class="small text-muted mb-0">No online exam result yet.</p>
                @endforelse
            </div>
        </div>
        <div class="col-lg-6">
            <div class="pf-box">
                <h2><i class="bi bi-calendar-check me-1"></i>Attendance by subject</h2>
                @forelse($r['att_by_subject'] as $subject => $a)
                    <div class="d-flex justify-content-between small mt-2 gap-2"><span>{{ $subject }}</span><strong style="color:{{ $pc($a['pct'], $min, $min - 15) }}">{{ $fmt($a['pct']) }} <span class="text-muted fw-normal">({{ $a['present'] }}/{{ $a['held'] }})</span></strong></div>
                    <div class="pf-bar"><span style="width:{{ $a['pct'] ?? 0 }}%;background:{{ $pc($a['pct'], $min, $min - 15) }}"></span></div>
                @empty
                    <p class="small text-muted mb-0">No classes recorded yet.</p>
                @endforelse
            </div>
            <div class="pf-box">
                <h2><i class="bi bi-patch-question me-1"></i>Practice quizzes <span class="small text-muted fw-normal">best score</span></h2>
                @forelse($r['quizzes'] as $q)
                    <div class="d-flex justify-content-between small mt-2 gap-2"><span style="overflow-wrap:anywhere">{{ $q->title }} <span class="text-muted">· {{ $q->tries }} {{ $q->tries == 1 ? 'try' : 'tries' }}</span></span><strong style="color:{{ $pc((int) $q->best) }}">{{ (int) $q->best }}%</strong></div>
                    <div class="pf-bar"><span style="width:{{ (int) $q->best }}%;background:{{ $pc((int) $q->best) }}"></span></div>
                @empty
                    <p class="small text-muted mb-0">No quiz taken yet.</p>
                @endforelse
            </div>
            <div class="pf-box">
                <h2><i class="bi bi-journal-check me-1"></i>Assignments</h2>
                @forelse($r['assignments'] as $a)
                    <div class="pf-row">
                        <div class="flex-grow-1" style="min-width:0"><div class="fw-semibold" style="overflow-wrap:anywhere">{{ $a->title }}</div><div class="small text-muted">Sent {{ \Illuminate\Support\Carbon::parse($a->submitted_at, 'UTC')->tz('Asia/Kolkata')->format('d M Y') }}@if($a->is_late) · late @endif</div></div>
                        <div class="text-end small">
                            @if($a->status === 'graded')<strong>{{ rtrim(rtrim(number_format((float) $a->marks, 1), '0'), '.') }}@if($a->max_marks) / {{ $a->max_marks }}@endif</strong>
                            @elseif($a->status === 'returned')<span class="badge text-bg-warning">Returned</span>
                            @else<span class="badge text-bg-secondary">Waiting for marks</span>@endif
                        </div>
                    </div>
                @empty
                    <p class="small text-muted mb-0">No assignment sent yet.</p>
                @endforelse
            </div>
            <div class="small text-muted">Doubts asked: {{ $r['doubts'] }}</div>
        </div>
    </div>
</div>
