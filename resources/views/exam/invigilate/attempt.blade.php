<x-panel-page :title="$a->student_name . ' — ' . $exam->title" :back="route('invigilate-exam', $exam->id)" back-label="Live list">
    @php
        $fmt = fn ($v) => \Illuminate\Support\Carbon::parse($v, 'UTC')->tz($tz)->format('h:i:s A');
        $reasons = ['start' => 'Start photo', 'no_face' => 'No face', 'multi_face' => 'More than one face', 'after_tab' => 'After leaving the tab', 'camera_back' => 'Camera back on'];
        $live = $a->status === 'in_progress';
    @endphp
    <div class="pp-card mb-3">
        <div class="d-flex flex-wrap gap-2 justify-content-between">
            <div class="small">
                <strong>{{ $a->enrollment_no }}</strong> · Script S-{{ $a->id }} ·
                Started {{ \Illuminate\Support\Carbon::parse($a->started_at, 'UTC')->tz($tz)->format('d M, h:i A') }}
                @if($a->submitted_at) · Finished {{ \Illuminate\Support\Carbon::parse($a->submitted_at, 'UTC')->tz($tz)->format('h:i A') }} ({{ $a->status === 'expired' ? 'time over' : 'submitted' }})@endif
            </div>
            <div>
                <span class="badge {{ $live ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $live ? 'Writing now' : 'Finished' }}</span>
                @if($a->cam_state)<span class="badge text-bg-light border">Camera: {{ $a->cam_state }}{{ $a->last_faces !== null ? ' · ' . $a->last_faces . ' face(s)' : '' }}</span>@endif
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="pp-card h-100">
                <h2>Timeline</h2>
                @if($photosGone)<p class="small text-muted">Photos of this exam were deleted {{ \App\Http\Controllers\InvigilationController::RETENTION_DAYS }} days after results were released.</p>@endif
                @if($timeline->isEmpty())
                    <p class="text-muted mb-0">Nothing recorded yet.</p>
                @else
                <ol class="list-unstyled mb-0">
                    @foreach($timeline as $t)
                        <li class="d-flex gap-2 py-2 border-bottom">
                            <span class="small text-muted" style="min-width:86px">{{ $fmt($t['at']) }}</span>
                            <div class="small">
                                @if($t['kind'] === 'event')
                                    <span class="badge {{ $t['severity'] === 'high' ? 'text-bg-danger' : ($t['severity'] === 'med' ? 'text-bg-warning' : 'text-bg-light border') }}">{{ $signals[$t['type']] ?? ucfirst(str_replace('_', ' ', $t['type'])) }}</span>
                                    @if(!empty($t['meta']['seconds'])) away {{ $t['meta']['seconds'] }} s @endif
                                    @if(isset($t['meta']['faces'])) · {{ $t['meta']['faces'] }} face(s) @endif
                                @elseif($t['kind'] === 'photo')
                                    <div>{{ $reasons[$t['reason']] ?? $t['reason'] }}@if($t['faces'] !== null) · {{ $t['faces'] }} face(s)@endif</div>
                                    @unless($photosGone)
                                        <a href="{{ route('invigilate-photo', [$exam->id, $t['id']]) }}" target="_blank" rel="noopener"><img src="{{ route('invigilate-photo', [$exam->id, $t['id']]) }}" alt="Photo: {{ $reasons[$t['reason']] ?? $t['reason'] }}" width="200" height="150" style="object-fit:cover;border-radius:8px;margin-top:4px" loading="lazy"></a>
                                    @endunless
                                @elseif($t['kind'] === 'warning')
                                    <span class="badge text-bg-danger">Warning sent</span> by {{ $t['by'] }}: “{{ $t['body'] }}” {{ $t['seen_at'] ? '(shown on screen)' : '(not shown yet)' }}
                                @else
                                    <span class="badge text-bg-info">Note</span> by {{ $t['by'] }}: {{ $t['body'] }}
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
                @endif
            </div>
        </div>
        <div class="col-lg-5">
            @if($live)
            <div class="pp-card mb-3">
                <h2>Warn the student</h2>
                <form method="POST" action="{{ route('invigilate-warn', [$exam->id, $a->id]) }}">
                    @csrf
                    <label class="form-label small" for="w-msg">Message shown on their exam screen</label>
                    <textarea class="form-control form-control-sm mb-2" id="w-msg" name="message" rows="2" maxlength="300" required>Please keep your face in front of the camera and stay on the exam page.</textarea>
                    <button class="btn btn-sm btn-brand" type="submit"><i class="bi bi-exclamation-triangle me-1"></i>Send warning</button>
                </form>
            </div>
            @endif
            <div class="pp-card mb-3">
                <h2>Add a note</h2>
                <form method="POST" action="{{ route('invigilate-note', [$exam->id, $a->id]) }}">
                    @csrf
                    <label class="visually-hidden" for="n-body">Note</label>
                    <textarea class="form-control form-control-sm mb-2" id="n-body" name="note" rows="2" maxlength="500" required placeholder="What you saw, and when"></textarea>
                    <button class="btn btn-sm btn-outline-secondary" type="submit">Save note</button>
                </form>
            </div>
            <div class="pp-card">
                <h2>Review</h2>
                @if($a->review_status)
                    <p class="small mb-2"><span class="badge {{ $a->review_status === 'cleared' ? 'text-bg-success' : 'text-bg-danger' }}">{{ $a->review_status === 'cleared' ? 'Cleared' : 'Concern' }}</span> by {{ $reviewer }} · {{ \Illuminate\Support\Carbon::parse($a->reviewed_at, 'UTC')->tz($tz)->format('d M, h:i A') }}@if($a->review_note)<br>{{ $a->review_note }}@endif</p>
                @endif
                @if($actor['manager'] && !$live)
                    <form method="POST" action="{{ route('invigilate-review', [$exam->id, $a->id]) }}">
                        @csrf
                        <div class="d-flex gap-3 mb-2">
                            <div class="form-check"><input class="form-check-input" type="radio" name="review_status" id="rv-c" value="cleared" {{ $a->review_status !== 'concern' ? 'checked' : '' }}><label class="form-check-label small" for="rv-c">Cleared</label></div>
                            <div class="form-check"><input class="form-check-input" type="radio" name="review_status" id="rv-x" value="concern" {{ $a->review_status === 'concern' ? 'checked' : '' }}><label class="form-check-label small" for="rv-x">Concern</label></div>
                        </div>
                        <label class="form-label small" for="rv-note">Reason (needed for a concern)</label>
                        <textarea class="form-control form-control-sm mb-2" id="rv-note" name="review_note" rows="2" maxlength="1000">{{ $a->review_note }}</textarea>
                        <button class="btn btn-sm btn-brand" type="submit">Save review</button>
                    </form>
                    <p class="small text-muted mt-2 mb-0">The review is recorded for the exam office; it does not change marks. Decide any action separately.</p>
                @elseif($live)
                    <p class="small text-muted mb-0">Review after the student finishes.</p>
                @else
                    <p class="small text-muted mb-0">The admin or an Exam Controller records the review.</p>
                @endif
            </div>
        </div>
    </div>
</x-panel-page>
