{{-- "Today" for Teachers and Academic Admins (App\Support\TeacherDesk). --}}
@php
    $t = fn ($v) => \App\Support\TeacherDesk::local($v);
    $now = now('UTC');
@endphp
<style>
    .td-k { background: #fff; border-radius: 14px; box-shadow: 0 8px 24px rgba({{ brand_rgb('primary', '122,2,2') }},.08); padding: 14px 16px; height: 100%; display: block; color: inherit; text-decoration: none; }
    a.td-k:hover { box-shadow: 0 10px 28px rgba({{ brand_rgb('primary', '122,2,2') }},.16); color: inherit; }
    .td-k .l { font-size: 12px; text-transform: uppercase; letter-spacing: .04em; color: #6b6b6b; font-weight: 700; }
    .td-k .v { font-size: 26px; font-weight: 800; color: {{ brand('primary', '#7A0202') }}; line-height: 1.2; }
    .td-k .s { font-size: 12px; color: #6b6b6b; }
    .td-row { display: flex; gap: 10px; align-items: center; padding: 9px 0; border-top: 1px solid #f4ead0; font-size: 14px; }
    .td-row:first-of-type { border-top: 0; }
    .td-time { width: 74px; flex: 0 0 74px; font-weight: 700; color: {{ brand('primary', '#7A0202') }}; }
    .td-live { background: #1d7a3a; color: #fff; border-radius: 20px; padding: 2px 8px; font-size: 11px; font-weight: 700; }
</style>
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><a class="td-k" href="{{ route('class-manage') }}"><div class="l">Classes today</div><div class="v">{{ $desk['todayClasses']->count() }}</div><div class="s">{{ $desk['upcoming']->count() }} more in the next 7 days</div></a></div>
    <div class="col-6 col-lg-3"><a class="td-k" href="{{ $desk['toMark']->isNotEmpty() ? route('class-show', $desk['toMark']->first()->id) : route('attendance') }}"><div class="l">Attendance to mark</div><div class="v" style="color:{{ $desk['toMark']->isNotEmpty() ? '#b42318' : '#1d7a3a' }}">{{ $desk['toMark']->count() }}</div><div class="s">online classes · {{ $desk['classroomToday'] }} classroom taken today</div></a></div>
    <div class="col-6 col-lg-3"><a class="td-k" href="{{ route('doubt-desk', ['status' => 'open']) }}"><div class="l">Doubts waiting</div><div class="v" style="color:{{ $desk['doubtCount'] ? '#b42318' : '#1d7a3a' }}">{{ $desk['doubtCount'] }}</div><div class="s">{{ $desk['manager'] ? 'all students' : 'yours and unassigned' }}</div></a></div>
    <div class="col-6 col-lg-3"><a class="td-k" href="{{ $desk['subs']->isNotEmpty() ? route('lms-submissions', $desk['subs']->first()->course_id) : route('lms-manage') }}"><div class="l">Assignments to mark</div><div class="v" style="color:{{ $desk['subCount'] ? '#b42318' : '#1d7a3a' }}">{{ $desk['subCount'] }}</div><div class="s">waiting for marks</div></a></div>
</div>
<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="pp-card h-100">
            <h2 class="mb-2"><i class="bi bi-calendar-day me-1"></i>Today · {{ $desk['today']->format('D, d M') }}</h2>
            @forelse($desk['todayClasses'] as $c)
                @php $start = $t($c->starts_at); $end = $start->copy()->addMinutes((int) $c->duration_min); $live = now('Asia/Kolkata')->between($start->copy()->subMinutes(10), $end); @endphp
                <div class="td-row">
                    <div class="td-time">{{ $start->format('h:i A') }}</div>
                    <div class="flex-grow-1" style="min-width:0"><a href="{{ route('class-show', $c->id) }}" class="fw-semibold text-decoration-none" style="overflow-wrap:anywhere">{{ $c->title }}</a>@if($live) <span class="td-live">LIVE</span>@endif<div class="small text-muted">{{ $c->course_name }}@if($desk['manager'] && $c->teacher_name) · {{ $c->teacher_name }}@endif</div></div>
                    @if($c->meet_url && $live)<a class="btn btn-sm btn-success" href="{{ route('class-start', $c->id) }}" target="_blank" rel="noopener">Start</a>@endif
                </div>
            @empty
                <p class="small text-muted mb-2">No online class today.</p>
            @endforelse
            @if($desk['upcoming']->isNotEmpty())
                <div class="small fw-bold text-muted mt-3 mb-1">NEXT 7 DAYS</div>
                @foreach($desk['upcoming'] as $c)
                    <div class="small py-1"><span class="fw-semibold">{{ $t($c->starts_at)->format('D d M, h:i A') }}</span> · <a href="{{ route('class-show', $c->id) }}">{{ $c->title }}</a> <span class="text-muted">· {{ $c->course_name }}</span></div>
                @endforeach
            @endif
            <a href="{{ route('attendance') }}" class="btn btn-sm btn-outline-secondary mt-3"><i class="bi bi-calendar-check me-1"></i>Take classroom attendance</a>
        </div>
    </div>
    <div class="col-lg-6">
        @if($desk['toMark']->isNotEmpty())
            <div class="pp-card mb-3">
                <h2 class="mb-2" style="color:#b42318"><i class="bi bi-exclamation-circle me-1"></i>Mark attendance for these classes</h2>
                @foreach($desk['toMark']->take(5) as $c)
                    <div class="td-row"><div class="flex-grow-1" style="min-width:0"><div class="fw-semibold" style="overflow-wrap:anywhere">{{ $c->title }}</div><div class="small text-muted">{{ $t($c->starts_at)->format('d M, h:i A') }} · {{ $c->course_name }}</div></div><a class="btn btn-sm btn-brand" href="{{ route('class-show', $c->id) }}">Mark</a></div>
                @endforeach
            </div>
        @endif
        <div class="pp-card mb-3">
            <h2 class="mb-2"><i class="bi bi-question-circle me-1"></i>Oldest doubts waiting</h2>
            @forelse($desk['doubts'] as $d)
                <div class="td-row"><div class="flex-grow-1" style="min-width:0"><div class="fw-semibold" style="overflow-wrap:anywhere">{{ $d->title }}</div><div class="small text-muted">{{ $d->student_name ?: $d->enrollment_no }} · {{ $t($d->last_activity_at)->diffForHumans() }}</div></div><a class="btn btn-sm btn-brand" href="{{ route('doubt-desk-show', $d->id) }}">Answer</a></div>
            @empty
                <p class="small text-muted mb-0">No doubt waiting.</p>
            @endforelse
        </div>
        <div class="pp-card">
            <h2 class="mb-2"><i class="bi bi-journal-check me-1"></i>Assignments waiting for marks</h2>
            @forelse($desk['subs'] as $s)
                <div class="td-row"><div class="flex-grow-1" style="min-width:0"><div class="fw-semibold" style="overflow-wrap:anywhere">{{ $s->title }}</div><div class="small text-muted">{{ $s->student_name ?: $s->enrollment_no }} · {{ $s->course_name }} · {{ $t($s->submitted_at)->diffForHumans() }}@if($s->is_late) · <span class="text-danger">late</span>@endif</div></div><a class="btn btn-sm btn-brand" href="{{ route('lms-submissions', $s->course_id) }}">Mark</a></div>
            @empty
                <p class="small text-muted mb-0">Nothing to mark.</p>
            @endforelse
        </div>
    </div>
</div>
@if(!$desk['manager'] && $desk['courses'] !== null && $desk['courses']->isEmpty())
    <p class="small text-muted">Doubts and assignments show for every course until you have your own online classes.</p>
@endif
