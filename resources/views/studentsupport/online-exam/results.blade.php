<x-online-exam-portal pgheading="Online Exam Portal - Results">
    @if(!$student)
        <div class="oep-card text-center">
            <h3>Sign in to see your results</h3>
            <a href="{{ route('Studentlogin') }}" class="btn btn-oep px-4 mt-2"><i class="bi bi-box-arrow-in-right me-1"></i>Student Login</a>
        </div>
    @elseif($attempts->isEmpty())
        <div class="oep-card"><h3>No online exam taken yet</h3><p class="mb-0">Exams you submit appear here. Results show once the exam office releases them.</p></div>
    @else
        @foreach($attempts as $a)
            @php($released = $a->result_released_at && \Illuminate\Support\Carbon::parse($a->result_released_at, 'UTC')->isPast())
            <div class="oep-card">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <div>
                        <h3>{{ $a->title }}</h3>
                        <div class="small text-muted">{{ $a->course_name }} · {{ $a->code }}</div>
                        <div class="small mt-1">Submitted {{ $a->submitted_at ? \Illuminate\Support\Carbon::parse($a->submitted_at, 'UTC')->tz('Asia/Kolkata')->format('d M Y, h:i A') : '—' }}@if($a->status === 'expired') (time ran out; saved answers were submitted)@endif</div>
                    </div>
                    <div class="text-lg-end">
                        @if($a->status === 'in_progress')
                            <a href="{{ route('online-exam') }}" class="btn btn-oep btn-sm">Continue exam</a>
                        @elseif(!$released)
                            <span class="badge text-bg-warning">Result not released yet</span>
                        @elseif($a->final_score === null)
                            <span class="badge text-bg-info">Written answers being evaluated</span>
                        @else
                            <div class="h4 mb-0" style="color:{{ brand('primary', '#7a0202') }}">{{ rtrim(rtrim(number_format($a->final_score, 2), '0'), '.') }} marks</div>
                            <span class="badge {{ $a->final_score >= $a->pass_marks ? 'text-bg-success' : 'text-bg-danger' }}">{{ $a->final_score >= $a->pass_marks ? 'PASS' : 'NOT PASSED' }}</span>
                            @php($rv = $reevals[$a->id] ?? null)
                            @if($rv)
                                <div class="small mt-1"><i class="bi bi-arrow-repeat me-1"></i>Re-evaluation: <strong>{{ \App\Http\Controllers\ExamReevalController::STATUSES[$rv->status] ?? $rv->status }}</strong>
                                    @if($rv->status === 'done') ({{ \App\Http\Controllers\ExamReevalController::num($rv->old_score) }} → {{ \App\Http\Controllers\ExamReevalController::num($rv->new_score) }})@elseif($rv->status === 'rejected' && $rv->decision_note)<div class="text-muted">{{ $rv->decision_note }}</div>@endif</div>
                            @elseif(!\App\Http\Controllers\ExamReevalController::notEligible($a))
                                <div class="mt-1"><a href="{{ route('online-exam-reeval', $a->id) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-repeat me-1"></i>Ask for re-evaluation</a></div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</x-online-exam-portal>
