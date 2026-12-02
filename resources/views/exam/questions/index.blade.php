<x-panel-page title="Online Exam — Question Bank" :back="\App\Support\ExamActor::homeUrl($actor)" back-label="{{ $actor['type'] === 'staff' ? 'Staff portal' : 'Admin panel' }}">
    @php
        $types = \App\Http\Controllers\ExamQuestionController::TYPES;
        $statusLabels = \App\Http\Controllers\ExamQuestionController::STATUS;
        $badge = ['draft' => 'text-bg-light', 'pending' => 'text-bg-warning', 'approved' => 'text-bg-success', 'rejected' => 'text-bg-danger', 'retired' => 'text-bg-secondary'];
    @endphp
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <a href="{{ route('exam-questions-create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>New question</a>
        <a href="{{ route('exam-exams') }}" class="btn btn-outline-secondary"><i class="bi bi-calendar-check me-1"></i>Exams</a>
        @if($awaitingMe)
            <a href="{{ route('exam-questions', ['status' => 'pending']) }}" class="btn btn-warning"><i class="bi bi-hourglass-split me-1"></i>{{ $awaitingMe }} waiting for your approval</a>
        @endif
        <span class="ms-auto small text-muted">Signed in as <strong>{{ $actor['name'] }}</strong></span>
    </div>

    <div class="row g-2 mb-3">
        @foreach($statusLabels as $key => $label)
            <div class="col-6 col-md">
                <a href="{{ route('exam-questions', ['status' => $key]) }}" class="pp-card d-block text-decoration-none py-2 px-3 {{ ($filters['status'] ?? '') === $key ? 'border border-2 border-danger' : '' }}">
                    <div class="h4 mb-0" style="color:{{ brand('primary', '#7A0202') }}">{{ $counts[$key] ?? 0 }}</div><div class="small text-muted">{{ $label }}</div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="pp-card mb-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label small" for="f-course">Course</label><select class="form-select form-select-sm" id="f-course" name="course_name"><option value="">All courses</option>@foreach($courses as $c)<option value="{{ $c }}" {{ ($filters['course_name'] ?? '') === $c ? 'selected' : '' }}>{{ $c }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label small" for="f-type">Type</label><select class="form-select form-select-sm" id="f-type" name="type"><option value="">All types</option>@foreach($types as $k => $l)<option value="{{ $k }}" {{ ($filters['type'] ?? '') === $k ? 'selected' : '' }}>{{ $l }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label small" for="f-diff">Difficulty</label><select class="form-select form-select-sm" id="f-diff" name="difficulty"><option value="">Any</option>@foreach(\App\Http\Controllers\ExamQuestionController::DIFFICULTY as $k => $l)<option value="{{ $k }}" {{ ($filters['difficulty'] ?? '') === $k ? 'selected' : '' }}>{{ $l }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label small" for="f-search">Search</label><input class="form-control form-control-sm" id="f-search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Words in question, topic or subject"></div>
            <input type="hidden" name="status" value="{{ $filters['status'] ?? '' }}">
            <div class="col-md-2 d-flex gap-1"><button class="btn btn-sm btn-brand flex-grow-1" type="submit">Filter</button><a class="btn btn-sm btn-outline-secondary" href="{{ route('exam-questions') }}">Clear</a></div>
        </form>
    </div>

    <div class="pp-card">
        @if($questions->isEmpty())
            <p class="text-muted mb-0">No questions here yet. Start with <a href="{{ route('exam-questions-create') }}">New question</a>.</p>
        @else
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>#</th><th>Question</th><th>Course / topic</th><th>Type</th><th class="text-end">Marks</th><th>Status</th><th>Author</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                @foreach($questions as $q)
                    @php($mine = \App\Support\ExamActor::same($actor, $q->created_by_type, $q->created_by))
                    <tr>
                        <td class="text-muted small">{{ $q->id }}@if($q->version > 1)<br>v{{ $q->version }}@endif</td>
                        <td style="max-width:360px">{{ \Illuminate\Support\Str::limit($q->body, 140) }}@if($q->status === 'rejected' && $q->review_note)<br><small class="text-danger"><i class="bi bi-chat-left-text me-1"></i>{{ $q->review_note }}</small>@endif</td>
                        <td><small>{{ $q->course_name ?: 'Any course' }}@if($q->topic)<br><span class="text-muted">{{ $q->topic }}</span>@endif</small></td>
                        <td><small>{{ $types[$q->type] ?? $q->type }}<br><span class="text-muted">{{ ucfirst($q->difficulty) }}</span></small></td>
                        <td class="text-end">{{ rtrim(rtrim(number_format($q->marks, 2), '0'), '.') }}</td>
                        <td><span class="badge {{ $badge[$q->status] ?? 'text-bg-light' }}">{{ $statusLabels[$q->status] ?? $q->status }}</span></td>
                        <td><small>{{ $mine ? 'You' : \App\Support\ExamActor::label($q->created_by_type, $q->created_by) }}</small></td>
                        <td class="text-end" style="min-width:190px">
                            @if($q->status === 'pending' && !$mine)
                                <form method="POST" action="{{ route('exam-questions-review', $q->id) }}" class="d-flex flex-column gap-1">
                                    @csrf
                                    <button class="btn btn-sm btn-success" name="decision" value="approve" type="submit"><i class="bi bi-check2 me-1"></i>Approve</button>
                                    <div class="input-group input-group-sm"><input class="form-control" name="note" placeholder="Reason to reject" aria-label="Reason to reject"><button class="btn btn-outline-danger" name="decision" value="reject" type="submit">Reject</button></div>
                                </form>
                                <a class="small" data-bs-toggle="collapse" href="#q-{{ $q->id }}" role="button" aria-expanded="false" aria-controls="q-{{ $q->id }}">See answers</a>
                            @elseif($q->status === 'pending')
                                <small class="text-muted">Waiting for someone else to approve</small>
                            @elseif(in_array($q->status, ['draft', 'rejected'], true) && $mine)
                                <a href="{{ route('exam-questions-edit', $q->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @elseif($q->status === 'approved')
                                <form method="POST" action="{{ route('exam-questions-revise', $q->id) }}" class="d-inline">@csrf<button class="btn btn-sm btn-outline-secondary" type="submit">Revise</button></form>
                                <form method="POST" action="{{ route('exam-questions-retire', $q->id) }}" class="d-inline" onsubmit="return confirm('Retire this question? It will not be used in new papers.');">@csrf<button class="btn btn-sm btn-outline-danger" type="submit">Retire</button></form>
                            @endif
                        </td>
                    </tr>
                    @if($q->status === 'pending' && !$mine)
                    <tr class="collapse" id="q-{{ $q->id }}"><td></td><td colspan="7" class="bg-light small">
                        <p class="mb-1" style="white-space:pre-line">{{ $q->body }}</p>
                        <ol class="mb-1" type="A">@foreach(\Illuminate\Support\Facades\DB::table('exam_question_options')->where('question_id', $q->id)->orderBy('position')->get() as $o)<li>{{ $o->label }}@if($o->is_correct) <span class="badge text-bg-success">correct</span>@endif</li>@endforeach</ol>
                        @if($q->explanation)<p class="mb-0 text-muted"><strong>Explanation:</strong> {{ $q->explanation }}</p>@endif
                    </td></tr>
                    @endif
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $questions->links('pagination::bootstrap-5') }}
        @endif
    </div>
</x-panel-page>
