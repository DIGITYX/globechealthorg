<x-online-exam-portal pgheading="Online Exam Portal - My Exams">
    @if(!$student)
        <div class="oep-card text-center">
            <h3>Sign in to see your exams</h3>
            <p class="mb-3">Use your student login (enrollment number, email, date of birth and mobile). You will come back here after signing in.</p>
            <a href="{{ route('Studentlogin') }}" class="btn btn-oep px-4"><i class="bi bi-box-arrow-in-right me-1"></i>Student Login</a>
            <p class="small text-muted mt-3 mb-0">Online exams are for students admitted through the website's online admission. Students admitted at a study centre take their exam offline at the centre.</p>
        </div>
    @elseif($student['mode'] === 'offline')
        <div class="oep-card">
            <h3>Your exam is held offline</h3>
            <p class="mb-0">You were admitted through a study centre, so your examination is held offline at your centre. Please contact your centre for the schedule. You can fill in the exam form from the <a href="{{ route('exam-form') }}">Exam Form Fill Up</a> tab.</p>
        </div>
    @elseif($student['mode'] === 'review')
        <div class="oep-card">
            <h3>Your exam mode is being confirmed</h3>
            <p class="mb-0">The exam office is confirming whether you take the online or the offline exam. Please check again later or contact the office.</p>
        </div>
    @else
        <p class="mb-3">Signed in as <strong>{{ $student['name'] }}</strong> ({{ $student['enrollment_no'] }}).</p>
        @forelse($exams as $exam)
            @php
                $tz = 'Asia/Kolkata';
                $start = \Illuminate\Support\Carbon::parse($exam->start_at, 'UTC');
                $lastEntry = $start->copy()->addMinutes($exam->late_entry_min);
                $a = $exam->attempt;
            @endphp
            <div class="oep-card">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <div>
                        <h3>{{ $exam->title }}</h3>
                        <div class="small text-muted">{{ $exam->course_name }} · {{ $exam->code }}</div>
                        <div class="mt-2"><i class="bi bi-calendar-event me-1"></i>{{ $start->tz($tz)->format('d M Y, h:i A') }} (IST) · {{ $exam->duration_min }} minutes · entry closes {{ $lastEntry->tz($tz)->format('h:i A') }}</div>
                    </div>
                    <div class="text-lg-end">
                        @if($a && $a->status !== 'in_progress')
                            <span class="badge text-bg-success fs-6">Submitted</span>
                            <div class="small mt-1"><a href="{{ route('online-exam-results') }}">See in Results</a></div>
                        @elseif($a && $a->status === 'in_progress')
                            <form method="POST" action="{{ route('online-exam-start', $exam->id) }}">@csrf<button class="btn btn-oep" type="submit"><i class="bi bi-play-circle me-1"></i>Resume exam</button></form>
                        @elseif($exam->window === 'open')
                            <form method="POST" action="{{ route('online-exam-start', $exam->id) }}" onsubmit="return confirm('Start the exam now? The timer starts immediately and cannot be paused.');">@csrf<button class="btn btn-oep btn-lg" type="submit"><i class="bi bi-play-circle me-1"></i>Start exam</button></form>
                        @elseif($exam->window === 'not_yet')
                            <span class="badge text-bg-warning fs-6">Opens {{ $start->tz($tz)->format('d M, h:i A') }}</span>
                            <div class="small text-muted mt-1">The Start button appears here when the exam opens.</div>
                        @else
                            <span class="badge text-bg-secondary fs-6">Closed</span>
                        @endif
                    </div>
                </div>
                @if($exam->instructions && (!$a || $a->status === 'in_progress'))
                    <details class="mt-3"><summary class="fw-semibold">Instructions</summary><div class="mt-2 small" style="white-space:pre-line">{{ $exam->instructions }}</div></details>
                @endif
            </div>
        @empty
            <div class="oep-card"><h3>No online exam is scheduled for you</h3><p class="mb-0">When the exam office allots you an online exam it will appear here with its date and time.</p></div>
        @endforelse
        <div class="small text-muted mt-3"><i class="bi bi-info-circle me-1"></i>Before you start: use a laptop or phone with a stable connection, keep this tab in front, and do not open the exam in two windows. Your answers save automatically.</div>
    @endif
</x-online-exam-portal>
