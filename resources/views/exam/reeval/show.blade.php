<x-panel-page title="Re-evaluation #{{ $r->id }}" :back="route('exam-reeval')" back-label="Re-evaluation">
    @php($n = fn ($v) => \App\Http\Controllers\ExamReevalController::num($v))
    @php($showOld = $actor['manager'] && !$isExaminer)
    <div class="pp-card mb-3 small">
        <div class="d-flex flex-wrap gap-2 align-items-start">
            <div class="me-auto">
                <div class="fw-bold fs-6">{{ $exam->title }} <span class="text-muted">{{ $exam->code }}</span></div>
                <div>Script {{ $r->attempt_id }} · asked {{ \Illuminate\Support\Carbon::parse($r->created_at)->tz('Asia/Kolkata')->format('d M Y, h:i A') }}@if($examinerName) · second examiner: <strong>{{ $examinerName }}</strong>@endif</div>
                @if($showOld)<div>Total before: <strong>{{ $n($r->old_score) }}</strong>@if($r->status === 'done') · after: <strong>{{ $n($r->new_score) }}</strong>@endif</div>@endif
            </div>
            <span class="badge text-bg-light border fs-6">{{ $statuses[$r->status] ?? $r->status }}</span>
        </div>
        @if($actor['manager'])<div class="mt-2"><strong>Student's reason:</strong> <span style="white-space:pre-line">{{ $r->reason }}</span></div>@endif
        @if($r->decision_note)<div class="alert alert-warning py-2 mt-2 mb-0"><strong>{{ $r->status === 'rejected' ? 'Not accepted' : 'Note from the approver' }}:</strong> {{ $r->decision_note }}</div>@endif
    </div>

    @if($actor['manager'] && $r->status === 'requested')
        <div class="pp-card mb-3">
            <h2>Decide</h2>
            <form method="POST" action="{{ route('exam-reeval-decide', $r->id) }}" class="row g-2 align-items-end mb-3">
                @csrf<input type="hidden" name="decision" value="assign">
                <div class="col-md-6"><label class="form-label small mb-0" for="rv-ex">Second examiner</label>
                    <select class="form-select form-select-sm" id="rv-ex" name="examiner" required>
                        <option value="">Choose…</option>
                        @unless(in_array($actor['type'] . ':' . $actor['id'], $firstExaminers, true))<option value="me">Me</option>@endunless
                        @foreach($staff as $s)<option value="{{ $s->id }}">{{ $s->name }} ({{ \App\Models\StaffMember::ROLES[$s->role] ?? $s->role }})</option>@endforeach
                    </select>
                    <div class="form-text">People who marked these answers the first time are not listed.</div></div>
                <div class="col-auto"><button class="btn btn-sm btn-brand" type="submit">Accept &amp; assign</button></div>
            </form>
            <form method="POST" action="{{ route('exam-reeval-decide', $r->id) }}" class="row g-2 align-items-end border-top pt-3">
                @csrf<input type="hidden" name="decision" value="reject">
                <div class="col-md-8"><label class="form-label small mb-0" for="rv-note">Not accepted because (the student sees this)</label>
                    <input class="form-control form-control-sm" id="rv-note" name="note" maxlength="1000" required></div>
                <div class="col-auto"><button class="btn btn-sm btn-outline-danger" type="submit">Do not accept</button></div>
            </form>
        </div>
    @endif

    <div class="pp-card mb-3">
        <h2>Answers to re-check</h2>
        @if($isExaminer && $r->status === 'assigned')<form method="POST" action="{{ route('exam-reeval-mark', $r->id) }}">@csrf @endif
        @foreach($marks as $m)
            @php($ans = json_decode((string) $m->answer, true))
            <div class="border-top py-3">
                <div class="fw-bold">Q{{ $m->position }} <span class="text-muted small">(max {{ $n($m->max_marks) }})</span></div>
                <div class="mb-2" style="white-space:pre-line">{{ strip_tags($m->body) }}</div>
                <div class="p-2 rounded mb-2" style="background:#fffdf6;border:1px solid #f0dfc0;white-space:pre-line">{{ (is_array($ans) ? trim((string) ($ans['text'] ?? '')) : '') ?: '(no answer written)' }}</div>
                @if($m->explanation)<details class="small mb-2"><summary>Model answer / marking guide</summary><div style="white-space:pre-line">{{ $m->explanation }}</div></details>@endif
                @if($showOld)
                    <div class="small">First marks: <strong>{{ $n($m->old_marks) }}</strong>@if($m->first_feedback) — {{ $m->first_feedback }}@endif
                        @if($m->new_marks !== null) · Second marks: <strong class="{{ (float) $m->new_marks > (float) $m->old_marks ? 'text-success' : ((float) $m->new_marks < (float) $m->old_marks ? 'text-danger' : '') }}">{{ $n($m->new_marks) }}</strong>@if($m->feedback) — {{ $m->feedback }}@endif @endif</div>
                @endif
                @if($isExaminer && $r->status === 'assigned')
                    <div class="row g-2">
                        <div class="col-sm-3"><label class="form-label small mb-0" for="mk{{ $m->question_id }}">Marks</label>
                            <input class="form-control form-control-sm" type="number" step="0.25" min="0" max="{{ (float) $m->max_marks }}" id="mk{{ $m->question_id }}" name="marks[{{ $m->question_id }}]" value="{{ old('marks.' . $m->question_id, $m->new_marks !== null ? $n($m->new_marks) : '') }}"></div>
                        <div class="col-sm-9"><label class="form-label small mb-0" for="fb{{ $m->question_id }}">Note for the student (optional)</label>
                            <input class="form-control form-control-sm" id="fb{{ $m->question_id }}" name="feedback[{{ $m->question_id }}]" maxlength="2000" value="{{ old('feedback.' . $m->question_id, $m->feedback) }}"></div>
                    </div>
                @elseif($isExaminer && $m->new_marks !== null && !$showOld)
                    <div class="small">Your marks: <strong>{{ $n($m->new_marks) }}</strong></div>
                @endif
            </div>
        @endforeach
        @if($isExaminer && $r->status === 'assigned')
            <div class="d-flex gap-2 mt-2">
                <button class="btn btn-sm btn-outline-secondary" type="submit" name="action" value="draft">Save draft</button>
                <button class="btn btn-sm btn-brand" type="submit" name="action" value="submit" onclick="return confirm('Submit these marks for approval?');">Submit for approval</button>
            </div>
        </form>@endif
    </div>

    @if($actor['manager'] && $r->status === 'submitted')
        <div class="pp-card">
            <h2>Approve</h2>
            @if($isExaminer)
                <p class="small text-muted mb-0">You re-checked these answers, so another manager (the admin or an Exam Controller) has to approve them.</p>
            @else
                <p class="small">Approving replaces the first marks with the second marks above and recalculates the total. The student gets an email.</p>
                <form method="POST" action="{{ route('exam-reeval-review', $r->id) }}" class="d-flex flex-wrap gap-2 align-items-end">
                    @csrf
                    <button class="btn btn-sm btn-success" type="submit" name="decision" value="approve" onclick="return confirm('Approve and replace the marks?');"><i class="bi bi-check2-circle me-1"></i>Approve</button>
                    <div class="ms-md-3"><label class="form-label small mb-0" for="rv-ret">Or return with a note</label>
                        <input class="form-control form-control-sm" id="rv-ret" name="note" maxlength="1000" style="min-width:260px"></div>
                    <button class="btn btn-sm btn-outline-secondary" type="submit" name="decision" value="return">Return</button>
                </form>
            @endif
        </div>
    @endif
</x-panel-page>
