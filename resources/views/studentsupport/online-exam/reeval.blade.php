<x-online-exam-portal pgheading="Online Exam Portal - Re-evaluation">
    <div class="oep-card">
        <a href="{{ route('online-exam-results') }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>My results</a>
        <h3 class="mt-2">Ask for re-evaluation — {{ $a->title }}</h3>
        <div class="small text-muted">{{ $a->course_name }} · {{ $a->code }} · your total {{ \App\Http\Controllers\ExamReevalController::num($a->final_score) }} marks</div>
        <ul class="small mt-2 mb-0">
            <li>Tick the written answers you want checked again. A <strong>different examiner</strong> checks them without seeing your earlier marks or your name.</li>
            <li>The new marks replace the old ones — they can <strong>go up, stay the same or go down</strong>.</li>
            <li>Multiple-choice answers are marked by the computer and are not re-evaluated.</li>
            <li>You can ask once per exam, within {{ $days }} days of the result. It is free.</li>
        </ul>
    </div>
    <form method="POST" action="{{ route('online-exam-reeval-request', $a->id) }}" class="oep-card">
        @csrf
        @foreach($items as $it)
            <div class="d-flex gap-2 align-items-start py-2 border-top">
                <input class="form-check-input mt-1" type="checkbox" name="questions[]" value="{{ $it->question_id }}" id="q{{ $it->question_id }}" @checked(in_array($it->question_id, old('questions', [])))>
                <label class="form-check-label flex-grow-1" for="q{{ $it->question_id }}">
                    <strong>Q{{ $it->position }}.</strong> {{ \Illuminate\Support\Str::limit(strip_tags($it->body), 220) }}
                    <div class="small text-muted">You got {{ \App\Http\Controllers\ExamReevalController::num($it->marks) }} of {{ \App\Http\Controllers\ExamReevalController::num($it->max_marks) }}@if($it->feedback) · Examiner's note: {{ \Illuminate\Support\Str::limit($it->feedback, 160) }}@endif</div>
                </label>
            </div>
        @endforeach
        <label class="form-label fw-bold mt-3" for="rv-reason">Why should these answers be checked again?</label>
        <textarea class="form-control" id="rv-reason" name="reason" rows="4" required minlength="15" maxlength="2000" placeholder="e.g. I wrote all the steps for Q3 but got only 2 marks.">{{ old('reason') }}</textarea>
        <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="agree" value="1" id="rv-agree" required><label class="form-check-label small" for="rv-agree">I understand the marks can go up or down after re-evaluation.</label></div>
        <button class="btn btn-oep px-4 mt-3" type="submit"><i class="bi bi-send me-1"></i>Send request</button>
    </form>
</x-online-exam-portal>
