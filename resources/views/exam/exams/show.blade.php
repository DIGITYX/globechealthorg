<x-panel-page :title="$exam->title" :back="route('exam-exams')" back-label="All exams">
    @php
        $fmt = fn ($v) => \Illuminate\Support\Carbon::parse($v, 'UTC')->tz($tz)->format('d M Y, h:i A');
        $types = \App\Http\Controllers\ExamQuestionController::TYPES;
        $draft = $exam->status === 'draft';
        $ready = collect($checks)->every(fn ($c) => $c['ok']);
    @endphp
    <div class="pp-card mb-3">
        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-start">
            <div>
                <div class="small text-muted">{{ $exam->code }}</div>
                <div><strong>{{ $exam->course_name }}</strong>@if($exam->session) · {{ $exam->session }}@endif</div>
                <div class="small">{{ $fmt($exam->start_at) }} to {{ $fmt($exam->end_at) }} (IST) · {{ $exam->duration_min }} min · late entry {{ $exam->late_entry_min }} min · pass {{ (float) $exam->pass_marks }} · negative {{ (float) $exam->negative_marking }}</div>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <span class="badge {{ $exam->status === 'published' ? 'text-bg-success' : ($draft ? 'text-bg-light' : 'text-bg-secondary') }} fs-6">{{ ucfirst($exam->status) }}</span>
                @if($draft)<a href="{{ route('exam-exams-edit', $exam->id) }}" class="btn btn-sm btn-outline-secondary">Edit details</a>@endif
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="pp-card h-100">
                <h2>1. Question rules</h2>
                <p class="small text-muted">Each student gets a different paper picked at random from approved questions that match these rules.</p>
                @if($rules->isNotEmpty())
                <div class="table-responsive"><table class="table table-sm">
                    <thead><tr><th>Type</th><th>Subject / topic</th><th>Level</th><th class="text-end">Pick</th><th class="text-end">Available</th>@if($draft)<th></th>@endif</tr></thead>
                    <tbody>
                    @foreach($rules as $r)
                        <tr>
                            <td><small>{{ $r->type ? $types[$r->type] : 'Any' }}</small></td>
                            <td><small>{{ $r->subject ?: 'Any' }} / {{ $r->topic ?: 'Any' }}</small></td>
                            <td><small>{{ $r->difficulty ? ucfirst($r->difficulty) : 'Any' }}</small></td>
                            <td class="text-end">{{ $r->pick_count }}</td>
                            <td class="text-end">{!! $r->available >= $r->pick_count ? $r->available . ($r->available < $r->pick_count * 2 ? ' <i class="bi bi-exclamation-triangle text-warning" title="Fewer than twice the pick: papers will overlap a lot"></i>' : '') : '<span class="text-danger fw-bold">' . $r->available . '</span>' !!}</td>
                            @if($draft)<td class="text-end"><form method="POST" action="{{ route('exam-exams-rule-remove', [$exam->id, $r->id]) }}">@csrf<button class="btn btn-sm btn-link text-danger p-0" type="submit" aria-label="Remove rule"><i class="bi bi-x-lg"></i></button></form></td>@endif
                        </tr>
                    @endforeach
                    </tbody>
                </table></div>
                @endif
                @if($draft)
                <form method="POST" action="{{ route('exam-exams-rule-add', $exam->id) }}" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-6"><label class="form-label small" for="r-type">Type</label><select class="form-select form-select-sm" id="r-type" name="type"><option value="">Any</option>@foreach($types as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
                    <div class="col-6"><label class="form-label small" for="r-diff">Level</label><select class="form-select form-select-sm" id="r-diff" name="difficulty"><option value="">Any</option>@foreach(\App\Http\Controllers\ExamQuestionController::DIFFICULTY as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
                    <div class="col-6"><label class="form-label small" for="r-subj">Subject</label><select class="form-select form-select-sm" id="r-subj" name="subject"><option value="">Any</option>@foreach($subjects as $s)<option>{{ $s }}</option>@endforeach</select></div>
                    <div class="col-6"><label class="form-label small" for="r-topic">Topic</label><select class="form-select form-select-sm" id="r-topic" name="topic"><option value="">Any</option>@foreach($topics as $t)<option>{{ $t }}</option>@endforeach</select></div>
                    <div class="col-6"><label class="form-label small" for="r-pick">Questions to pick</label><input type="number" class="form-control form-control-sm" id="r-pick" name="pick_count" min="1" max="200" value="10" required></div>
                    <div class="col-6"><button class="btn btn-sm btn-brand w-100" type="submit">Add rule</button></div>
                </form>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <div class="pp-card h-100">
                <h2>2. Students allotted</h2>
                <p class="small text-muted mb-2">Only students who take the <strong>online</strong> exam for {{ $exam->course_name }} can be allotted: {{ $candidates->count() }} such student(s). {{ number_format($offlineCount) }} student(s) of this course were admitted through study centres and take the offline exam.</p>
                @if($allocations->isNotEmpty())
                <ul class="list-group mb-2">
                    @foreach($allocations as $a)
                        <li class="list-group-item d-flex justify-content-between align-items-center small">
                            <span>
                                @if($a->enrollment_no) Student {{ $a->enrollment_no }}
                                @else {{ $a->session ? 'Session ' . $a->session : 'Any session' }} · {{ $a->batch_month ? $a->batch_month . ' batch' : 'any batch' }} · {{ $a->institute_name ?: 'any centre' }}
                                @endif
                            </span>
                            <form method="POST" action="{{ route('exam-exams-alloc-cancel', [$exam->id, $a->id]) }}">@csrf<button class="btn btn-sm btn-link text-danger p-0" type="submit" aria-label="Remove allotment"><i class="bi bi-x-lg"></i></button></form>
                        </li>
                    @endforeach
                </ul>
                @endif
                <p class="mb-2"><strong>{{ count($eligible) }}</strong> student(s) will see this exam.</p>
                @if(in_array($exam->status, ['draft', 'published'], true))
                <form method="POST" action="{{ route('exam-exams-alloc-add', $exam->id) }}" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-6"><label class="form-label small" for="a-sess">Session</label><select class="form-select form-select-sm" id="a-sess" name="session"><option value="">Any</option>@foreach($sessions as $s)<option>{{ $s }}</option>@endforeach</select></div>
                    <div class="col-6"><label class="form-label small" for="a-batch">Batch month</label><select class="form-select form-select-sm" id="a-batch" name="batch_month"><option value="">Any</option>@foreach($batches as $b)<option>{{ $b }}</option>@endforeach</select></div>
                    <div class="col-12"><label class="form-label small" for="a-inst">Study centre chosen on the form</label><select class="form-select form-select-sm" id="a-inst" name="institute_name"><option value="">Any</option>@foreach($institutes as $i)<option>{{ $i }}</option>@endforeach</select></div>
                    <div class="col-12"><label class="form-label small" for="a-stu">Or one student</label><select class="form-select form-select-sm" id="a-stu" name="student"><option value="">—</option>@foreach($candidates as $c)<option value="{{ $c['source'] }}|{{ $c['enrollment_no'] }}">{{ $c['enrollment_no'] }} — {{ $c['name'] }}</option>@endforeach</select></div>
                    <div class="col-12"><button class="btn btn-sm btn-brand w-100" type="submit" {{ $candidates->isEmpty() ? 'disabled' : '' }}>Add allotment</button></div>
                </form>
                @endif
            </div>
        </div>
    </div>

    <div class="pp-card mt-3">
        <h2>3. Publish</h2>
        <ul class="list-unstyled mb-3">
            @foreach($checks as $c)<li class="mb-1"><i class="bi {{ $c['ok'] ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' }} me-2"></i>{{ $c['label'] }}</li>@endforeach
        </ul>
        <div class="d-flex flex-wrap gap-2">
            @if($draft)
                <form method="POST" action="{{ route('exam-exams-publish', $exam->id) }}" onsubmit="return confirm('Publish this exam? Allotted students will see it in their exam portal.');">@csrf<button class="btn btn-brand" type="submit" {{ $ready ? '' : 'disabled' }}><i class="bi bi-megaphone me-1"></i>Publish exam</button></form>
            @endif
            @if(in_array($exam->status, ['draft', 'published'], true))
                <form method="POST" action="{{ route('exam-exams-cancel', $exam->id) }}" class="d-flex gap-2" onsubmit="return confirm('Cancel this exam?');">@csrf<input class="form-control form-control-sm" name="reason" placeholder="Reason to cancel" required minlength="5" aria-label="Reason to cancel"><button class="btn btn-outline-danger btn-sm" type="submit">Cancel exam</button></form>
            @endif
        </div>
        <p class="small text-muted mt-3 mb-0">Publishing emails every allotted student the date, time and how to join. Students allotted later get the same email; a reminder goes out about 24 hours before the start.</p>
    </div>
<div class="row g-3 mt-0">
        <div class="col-lg-4">
            <div class="pp-card h-100">
                <h2>4. Examiners</h2>
                <p class="small text-muted">Examiners mark written answers of this exam without seeing student names. MCQs are marked automatically.</p>
                @if($examiners->isNotEmpty())
                    <ul class="list-group mb-2">
                        @foreach($examiners as $x)
                            <li class="list-group-item d-flex justify-content-between align-items-center small"><span>{{ $x->name }} <span class="text-muted">({{ $x->role === 'exam_controller' ? 'Exam Controller' : 'Examiner' }})</span></span>
                                <form method="POST" action="{{ route('exam-exams-examiner-remove', [$exam->id, $x->id]) }}">@csrf<button class="btn btn-sm btn-link text-danger p-0" type="submit" aria-label="Remove examiner"><i class="bi bi-x-lg"></i></button></form></li>
                        @endforeach
                    </ul>
                @endif
                @if($examinerChoices->isEmpty())
                    <p class="small mb-0">No Examiner account yet. Create one in <strong>Staff &amp; Roles</strong>.</p>
                @else
                    <form method="POST" action="{{ route('exam-exams-examiner-add', $exam->id) }}" class="d-flex gap-2">
                        @csrf
                        <label class="visually-hidden" for="ex-staff">Examiner</label>
                        <select class="form-select form-select-sm" id="ex-staff" name="staff_id">@foreach($examinerChoices as $c)<option value="{{ $c->id }}">{{ $c->name }} ({{ $c->role === 'exam_controller' ? 'Exam Controller' : 'Examiner' }})</option>@endforeach</select>
                        <button class="btn btn-sm btn-brand" type="submit">Assign</button>
                    </form>
                @endif
                <a href="{{ route('exam-eval-exam', $exam->id) }}" class="btn btn-sm btn-outline-secondary mt-3"><i class="bi bi-pencil-square me-1"></i>Open evaluation</a>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="pp-card h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <h2 class="mb-0">5. Results</h2>
                    <div class="d-flex gap-2">
                        @if($results->isNotEmpty())<a href="{{ route('exam-exams-export', $exam->id) }}" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener"><i class="bi bi-download me-1"></i>CSV</a>@endif
                        @if($exam->result_released_at)
                            <span class="badge text-bg-success align-self-center">Released {{ $fmt($exam->result_released_at) }}</span>
                        @else
                            <form method="POST" action="{{ route('exam-exams-release', $exam->id) }}" onsubmit="return confirm('Release results? Students will see their marks.');">@csrf<button class="btn btn-sm btn-brand" type="submit" {{ $releaseBlockers ? 'disabled' : '' }}><i class="bi bi-megaphone me-1"></i>Release results</button></form>
                        @endif
                    </div>
                </div>
                @if(!$exam->result_released_at && $releaseBlockers)
                    <p class="small text-muted mb-2">Release possible when: {{ implode('; ', $releaseBlockers) }} — is resolved.</p>
                @endif
                @if($results->isEmpty())
                    <p class="text-muted mb-0">Nobody has taken this exam yet.</p>
                @else
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead><tr><th>Student</th><th>Status</th><th class="text-end">MCQ</th><th class="text-end">Written</th><th class="text-end">Final</th><th>Result</th><th>Invigilation</th></tr></thead>
                        <tbody>
                        @foreach($results as $r)
                            <tr>
                                <td><small><strong>{{ $r->student_name }}</strong><br>{{ $r->enrollment_no }} · S-{{ $r->id }}</small></td>
                                <td><small>{{ ucfirst(str_replace('_', ' ', $r->status)) }}</small></td>
                                <td class="text-end">{{ $r->mcq_score !== null ? (float) $r->mcq_score : '—' }}</td>
                                <td class="text-end">{{ $r->written_score !== null ? $r->written_score : ($r->desc_pending ? '…' : '—') }}</td>
                                <td class="text-end fw-bold">{{ $r->final_score !== null ? (float) $r->final_score : '—' }}</td>
                                <td><span class="badge {{ $r->result === 'PASS' ? 'text-bg-success' : ($r->result === 'NOT PASSED' ? 'text-bg-danger' : 'text-bg-light') }}">{{ $r->result }}</span></td>
                                <td><a href="{{ route('invigilate-attempt', [$exam->id, $r->id]) }}" class="small">{!! $r->review_status === 'concern' ? '<span class="badge text-bg-danger">Concern</span>' : ($r->review_status === 'cleared' ? '<span class="badge text-bg-success">Cleared</span>' : 'Open') !!}</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
    @php
        $mailTotals = ['sent' => 0, 'queued' => 0, 'failed' => 0, 'no_email' => 0, 'skipped' => 0];
        foreach ($mailStats as $byStatus) { foreach ($byStatus as $st => $n) { $mailTotals[$st] = ($mailTotals[$st] ?? 0) + $n; } }
    @endphp
    <div class="pp-card mt-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <h2 class="mb-0">6. Email notifications</h2>
            <div class="d-flex gap-2">
                @if($mailTotals['queued'])<form method="POST" action="{{ route('exam-exams-mail-send', $exam->id) }}">@csrf<button class="btn btn-sm btn-brand" type="submit"><i class="bi bi-send me-1"></i>Send {{ $mailTotals['queued'] }} waiting now</button></form>@endif
                @if($mailTotals['failed'])<form method="POST" action="{{ route('exam-exams-mail-retry', $exam->id) }}">@csrf<button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-arrow-repeat me-1"></i>Retry {{ $mailTotals['failed'] }} failed</button></form>@endif
            </div>
        </div>
        @if(!$mailStats)
            <p class="small text-muted mb-0">No emails yet. They start when the exam is published.</p>
        @else
            <div class="table-responsive">
                <table class="table table-sm mb-2">
                    <thead><tr><th>Email</th><th class="text-end">Sent</th><th class="text-end">Waiting</th><th class="text-end">Failed</th><th class="text-end">No email address</th></tr></thead>
                    <tbody>
                    @foreach(\App\Support\ExamMailer::KIND_LABELS as $k => $label)
                        @continue(!isset($mailStats[$k]))
                        <tr><td><small>{{ $label }}</small></td><td class="text-end">{{ $mailStats[$k]['sent'] ?? 0 }}</td><td class="text-end">{{ $mailStats[$k]['queued'] ?? 0 }}</td><td class="text-end {{ ($mailStats[$k]['failed'] ?? 0) ? 'text-danger fw-bold' : '' }}">{{ $mailStats[$k]['failed'] ?? 0 }}</td><td class="text-end">{{ $mailStats[$k]['no_email'] ?? 0 }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @if($mailRecent->isNotEmpty())
                <details class="small"><summary>Students without a valid email, and failed emails ({{ $mailRecent->count() }} latest)</summary>
                    <ul class="mt-2 mb-0">
                        @foreach($mailRecent as $m)<li>{{ $m->to_name ?: '—' }} @if($m->enrollment_no)({{ $m->enrollment_no }})@endif · {{ \App\Support\ExamMailer::KIND_LABELS[$m->kind] ?? $m->kind }} · {{ $m->status === 'no_email' ? 'no valid email on record' : 'failed: ' . \Illuminate\Support\Str::limit($m->last_error, 90) }}</li>@endforeach
                    </ul>
                </details>
            @endif
            <p class="small text-muted mt-2 mb-0">Emails go out a few at a time in the background. Students without a valid email still see everything in the Online Exam Portal.
                @if($cron = \App\Support\ExamMailer::cronLastRun()) Background sender last ran {{ $cron }}.@else The background sender (cron job) has not run yet, so emails go out when exam pages are opened.@endif</p>
        @endif
    </div>
</x-panel-page>

