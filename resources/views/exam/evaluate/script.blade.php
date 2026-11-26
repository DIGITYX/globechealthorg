<x-panel-page :title="'Script S-' . $attempt->id . ' — ' . $exam->title" :back="route('exam-eval-exam', $exam->id)" back-label="All scripts">
    @php
        $badge = ['draft' => 'text-bg-light', 'submitted' => 'text-bg-info', 'approved' => 'text-bg-success', 'returned' => 'text-bg-danger'];
    @endphp
    <p class="small text-muted">MCQ score (marked by the server): <strong>{{ rtrim(rtrim(number_format((float) $attempt->mcq_score, 2), '0'), '.') ?: '0' }}</strong>. Written answers below.</p>
    @forelse($items as $it)
        @php
            $answer = $it->answer ? (json_decode($it->answer, true)['text'] ?? '') : '';
            $mine = $it->eval_id && \App\Support\ExamActor::same($actor, $it->examiner_type, $it->examiner_id);
            $canMark = !$it->eval_id || $it->status === 'draft' && $mine || $it->status === 'returned' || ($it->status === 'submitted' && $mine);
            $canReview = $actor['manager'] && $it->status === 'submitted' && !$mine;
        @endphp
        <div class="pp-card mb-3">
            <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                <h2 class="mb-0">Question {{ $it->position + 1 }} <small class="text-muted fw-normal">({{ (float) $it->max_marks }} marks)</small></h2>
                @if($it->status)<span class="badge {{ $badge[$it->status] ?? 'text-bg-light' }}">{{ ucfirst($it->status) }}{{ $it->status !== 'draft' && $it->marks !== null ? ': ' . (float) $it->marks . ' / ' . (float) $it->max_marks : '' }}</span>@else<span class="badge text-bg-warning">Not marked</span>@endif
            </div>
            <p style="white-space:pre-line">{{ $it->body }}</p>
            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="small fw-semibold mb-1">Student's answer</div>
                    <div class="border rounded p-3 bg-light" style="white-space:pre-line;min-height:120px">{{ $answer !== '' ? $answer : '— no answer written —' }}</div>
                    <div class="small text-muted mt-1">{{ str_word_count($answer) }} words</div>
                </div>
                <div class="col-lg-5">
                    @if($it->explanation)
                        <div class="small fw-semibold mb-1">Model answer / marking notes</div>
                        <div class="border rounded p-2 small mb-3" style="white-space:pre-line;background:#fffdf6">{{ $it->explanation }}</div>
                    @endif
                    @if($it->status === 'returned' && $it->review_note)<div class="alert alert-danger small py-2"><strong>Returned:</strong> {{ $it->review_note }}</div>@endif
                    @if($canMark)
                        <form method="POST" action="{{ route('exam-eval-mark', [$exam->id, $attempt->id]) }}">
                            @csrf
                            <input type="hidden" name="question_id" value="{{ $it->question_id }}">
                            <div class="row g-2 mb-2">
                                <div class="col-5"><label class="form-label small fw-semibold" for="m-{{ $it->question_id }}">Marks</label><input type="number" step="0.25" min="0" max="{{ (float) $it->max_marks }}" class="form-control" id="m-{{ $it->question_id }}" name="marks" value="{{ $it->marks !== null ? (float) $it->marks : '' }}" required></div>
                                <div class="col-7 d-flex align-items-end"><span class="small text-muted">out of {{ (float) $it->max_marks }}</span></div>
                            </div>
                            <label class="form-label small fw-semibold" for="f-{{ $it->question_id }}">Feedback (optional)</label>
                            <textarea class="form-control mb-2" id="f-{{ $it->question_id }}" name="feedback" rows="2" maxlength="2000">{{ $it->feedback }}</textarea>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-secondary" name="action" value="draft" type="submit">Save draft</button>
                                <button class="btn btn-sm btn-brand" name="action" value="submit" type="submit">Submit mark</button>
                            </div>
                        </form>
                    @elseif($canReview)
                        <p class="mb-2"><strong>{{ (float) $it->marks }} / {{ (float) $it->max_marks }}</strong> given by {{ \App\Support\ExamActor::label($it->examiner_type, $it->examiner_id) }}@if($it->feedback)<br><small class="text-muted">{{ $it->feedback }}</small>@endif</p>
                        <form method="POST" action="{{ route('exam-eval-review', [$exam->id, $attempt->id]) }}" class="d-flex flex-column gap-2">
                            @csrf
                            <input type="hidden" name="evaluation_id" value="{{ $it->eval_id }}">
                            <button class="btn btn-sm btn-success" name="decision" value="approve" type="submit"><i class="bi bi-check2 me-1"></i>Approve mark</button>
                            <div class="input-group input-group-sm"><input class="form-control" name="note" placeholder="Reason to return" aria-label="Reason to return"><button class="btn btn-outline-danger" name="decision" value="return" type="submit">Return</button></div>
                        </form>
                    @elseif($it->status === 'submitted')
                        <p class="small text-muted mb-0">Submitted. Waiting for the admin or an Exam Controller to approve.</p>
                    @elseif($it->status === 'approved')
                        <p class="small mb-0">Approved: <strong>{{ (float) $it->marks }} / {{ (float) $it->max_marks }}</strong>@if($it->feedback)<br><span class="text-muted">{{ $it->feedback }}</span>@endif</p>
                    @endif
                    @if(isset($history[$it->question_id]))
                        <details class="mt-2 small"><summary>History</summary>
                            <ul class="mb-0 ps-3">@foreach($history[$it->question_id] as $h)<li>{{ \Illuminate\Support\Carbon::parse($h->created_at, 'UTC')->tz('Asia/Kolkata')->format('d M, h:i A') }} — {{ $h->action }} {{ $h->new_marks !== null ? '(' . (float) $h->new_marks . ')' : '' }} by {{ \App\Support\ExamActor::label($h->actor_type, $h->actor_id) }}@if($h->note): {{ $h->note }}@endif</li>@endforeach</ul>
                        </details>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="pp-card"><p class="mb-0 text-muted">This script has no written questions.</p></div>
    @endforelse
</x-panel-page>
