<x-DefaultLayout subheading="Mark Attendance">
    <main id="att-scan">
        <section style="padding:2.5rem 12px; background: {{ brand('primary', '#7a0202') }}21;">
            <div class="card border-0 shadow-sm mx-auto" style="max-width:520px"><div class="card-body text-center p-4">
                @if($state === 'confirm')
                    <i class="bi bi-qr-code-scan fs-1" style="color:{{ brand('primary', '#7A0202') }}"></i>
                    <h1 class="h4 mt-2">Mark my attendance</h1>
                    <p class="mb-1"><strong>{{ session('student_name') }}</strong> <span class="text-muted">({{ session('student_enrollment') }})</span></p>
                    <p class="text-muted small mb-3">{{ $s->course_name }}@if($s->subject) · {{ $s->subject }}@endif · {{ \Illuminate\Support\Carbon::parse($s->held_on)->format('d M Y') }}@if($s->period) · {{ $s->period }}@endif</p>
                    <form method="POST" action="{{ route('attendance-scan-confirm') }}">
                        @csrf
                        <button class="btn btn-success btn-lg px-5" type="submit"><i class="bi bi-check2-circle me-1"></i>Mark me present</button>
                    </form>
                    <p class="small text-muted mt-3 mb-0">Not you? <a href="{{ route('student-portal') }}">Open the student portal</a> and sign out first.</p>
                @elseif($state === 'done')
                    <i class="bi bi-check-circle-fill fs-1 text-success"></i>
                    <h1 class="h4 mt-2">{{ $message }}</h1>
                    @if($s)<p class="text-muted small">{{ $s->course_name }}@if($s->subject) · {{ $s->subject }}@endif · {{ \Illuminate\Support\Carbon::parse($s->held_on)->format('d M Y') }}</p>@endif
                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('my-attendance') }}">My attendance</a>
                @else
                    <i class="bi bi-exclamation-circle-fill fs-1 text-danger"></i>
                    <h1 class="h5 mt-2">Attendance not marked</h1>
                    <p class="mb-0">{{ $message }}</p>
                @endif
            </div></div>
        </section>
    </main>
</x-DefaultLayout>
