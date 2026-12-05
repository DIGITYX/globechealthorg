{{-- Student portal Dashboard: "At a glance" (loaded by StudentPortalController@overview).
     Every card opens its page inside the portal (data-embed). --}}
@php
    $att = $report['attendance'] ?? null;
    $lms = $report['lms'] ?? null;
    $lastSem = ($report['semesters'] ?? collect())->last();
    $examsDone = $report['exams'] ?? collect();
    $flags = $report['flags'] ?? [];
    $minAtt = \App\Support\AttendanceService::MIN_PCT;
    $ring = function (?int $pct, string $color) {
        $p = max(0, min(100, (int) $pct));
        return "background:conic-gradient($color {$p}%, #f1e4e4 0);";
    };
    $classStart = $class ? \Illuminate\Support\Carbon::parse($class->starts_at, 'UTC') : null;
    $classOpen = $classStart && now('UTC')->gte($classStart->copy()->subMinutes(\App\Http\Controllers\StudentClassController::JOIN_EARLY_MIN));
@endphp
<div class="spo">
    @if($flags)
        <div class="spo-alert mb-3" role="status">
            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i><strong>Needs attention:</strong>
            @foreach($flags as $f)<span class="spo-chip">{{ $f }}</span>@endforeach
        </div>
    @endif

    <div class="row g-3 mb-3">
        {{-- Attendance --}}
        <div class="col-6 col-xl-3">
            <a href="{{ route('my-attendance') }}" data-embed class="spo-card">
                <div class="spo-ring" style="{{ $ring($att['pct'] ?? 0, ($att['pct'] ?? 100) < $minAtt ? '#c0392b' : '#198754') }}"><span>{{ isset($att['pct']) ? $att['pct'] . '%' : '—' }}</span></div>
                <div>
                    <div class="spo-label">Attendance</div>
                    <div class="spo-sub">@if($att && $att['held']){{ $att['present'] }} of {{ $att['held'] }} classes · need {{ $minAtt }}% @else No classes marked yet @endif</div>
                </div>
            </a>
        </div>
        {{-- Learning --}}
        <div class="col-6 col-xl-3">
            <a href="{{ route('learn') }}" data-embed class="spo-card">
                <div class="spo-ring" style="{{ $ring($lms['pct'] ?? 0, '#7a0202') }}"><span>{{ isset($lms['pct']) ? $lms['pct'] . '%' : '—' }}</span></div>
                <div>
                    <div class="spo-label">My learning</div>
                    <div class="spo-sub">@if($lms && $lms['total']){{ $lms['done'] }} of {{ $lms['total'] }} lessons done @else No lessons yet @endif</div>
                </div>
            </a>
        </div>
        {{-- Result --}}
        <div class="col-6 col-xl-3">
            <a href="{{ route('my-progress') }}" data-embed class="spo-card">
                <div class="spo-ring" style="{{ $ring($lastSem['pct'] ?? 0, '#F39A2B') }}"><span>{{ isset($lastSem['pct']) ? round($lastSem['pct']) . '%' : '—' }}</span></div>
                <div>
                    <div class="spo-label">Latest result</div>
                    <div class="spo-sub">@if($lastSem){{ $lastSem['label'] }}@if($lastSem['failed']) · {{ $lastSem['failed'] }} not passed @endif @else Not published yet @endif</div>
                </div>
            </a>
        </div>
        {{-- Online exams --}}
        <div class="col-6 col-xl-3">
            <a href="{{ route('online-exam') }}" data-embed class="spo-card">
                <div class="spo-icon {{ ($exam['open'] ?? 0) ? 'spo-hot' : '' }}"><i class="bi bi-laptop" aria-hidden="true"></i></div>
                <div>
                    <div class="spo-label">Online exams</div>
                    <div class="spo-sub">
                        @if($exam && $exam['open']) <strong class="text-danger">{{ $exam['open'] }} open now</strong>
                        @elseif($exam && $exam['soon']) Next: {{ $exam['soon']->title }}, {{ \Illuminate\Support\Carbon::parse($exam['soon']->start_at, 'UTC')->tz($tz)->format('d M, h:i A') }}
                        @else No exam due @endif
                        @if($examsDone->count()) · {{ $examsDone->where('passed', true)->count() }}/{{ $examsDone->count() }} passed @endif
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        {{-- Next class --}}
        <div class="col-lg-5">
            <div class="spo-panel h-100">
                <div class="spo-panel-head"><i class="bi bi-camera-video me-2" aria-hidden="true"></i>Next online class</div>
                @if($class)
                    <div class="fw-bold">{{ $class->title }}</div>
                    <div class="spo-sub mb-2">{{ $classStart->copy()->tz($tz)->format('l, d M · h:i A') }} · {{ $class->duration_min }} min @if($class->teacher_name) · {{ $class->teacher_name }} @endif</div>
                    @if($classOpen)
                        <a href="{{ route('online-class-join', $class->id) }}" target="_blank" rel="noopener" class="btn btn-sm spo-btn"><i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>Join now</a>
                    @else
                        <a href="{{ route('online-class') }}" data-embed class="btn btn-sm btn-outline-secondary">All classes</a>
                    @endif
                @else
                    <p class="spo-sub mb-2">No class scheduled.</p>
                    <a href="{{ route('online-class') }}" data-embed class="btn btn-sm btn-outline-secondary">Past classes &amp; notes</a>
                @endif
            </div>
        </div>
        {{-- Fees --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('my-fees') }}" data-embed class="spo-panel spo-panel-link h-100 d-block">
                <div class="spo-panel-head"><i class="bi bi-wallet2 me-2" aria-hidden="true"></i>Fees</div>
                @if($fee)
                    @if($fee['balance'] > 0)
                        <div class="spo-big {{ $fee['overdue'] > 0 ? 'text-danger' : '' }}">₹{{ number_format($fee['balance']) }}</div>
                        <div class="spo-sub">{{ $fee['overdue'] > 0 ? '₹' . number_format($fee['overdue']) . ' overdue' : 'left to pay' }}</div>
                    @else
                        <div class="spo-big text-success"><i class="bi bi-check-circle me-1" aria-hidden="true"></i>Paid</div>
                        <div class="spo-sub">₹{{ number_format($fee['paid']) }} paid in all</div>
                    @endif
                @else
                    <div class="spo-sub">See your fee details and receipts.</div>
                @endif
            </a>
        </div>
        {{-- Doubts --}}
        <div class="col-sm-6 col-lg-4">
            <a href="{{ route('doubts') }}" data-embed class="spo-panel spo-panel-link h-100 d-block">
                <div class="spo-panel-head"><i class="bi bi-question-circle me-2" aria-hidden="true"></i>My doubts</div>
                @if($doubts && $doubts->total)
                    <div class="d-flex gap-3">
                        <div><div class="spo-big">{{ (int) $doubts->answered }}</div><div class="spo-sub">answered, to read</div></div>
                        <div><div class="spo-big">{{ (int) $doubts->waiting }}</div><div class="spo-sub">waiting for a teacher</div></div>
                    </div>
                @else
                    <div class="spo-sub">Stuck on a topic? Ask your teacher here.</div>
                @endif
            </a>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('doubts') }}" data-embed class="btn btn-sm spo-btn"><i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Ask a doubt</a>
        <a href="{{ route('learn') }}" data-embed class="btn btn-sm btn-outline-secondary"><i class="bi bi-collection-play me-1" aria-hidden="true"></i>Continue learning</a>
        <a href="{{ route('support') }}" data-embed class="btn btn-sm btn-outline-secondary"><i class="bi bi-life-preserver me-1" aria-hidden="true"></i>Help &amp; support</a>
        <a href="{{ route('refer') }}" data-embed class="btn btn-sm btn-outline-secondary"><i class="bi bi-gift me-1" aria-hidden="true"></i>Refer a friend</a>
    </div>
</div>
