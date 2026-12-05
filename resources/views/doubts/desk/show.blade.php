<x-panel-page title="Doubt clearance" :back="route('doubt-desk')" back-label="All doubts">
    <style>
        .dd-msg { border-radius: 12px; padding: 12px 14px; margin-bottom: 10px; max-width: 92%; overflow-wrap: anywhere; }
        .dd-msg.stu { background: #fffdf6; border: 1px solid #f0dfc0; }
        .dd-msg.tch { background: #eef7ef; border: 1px solid #cfe7d3; margin-left: auto; }
        .dd-msg .who { font-size: 12px; color: #6b6b6b; margin-bottom: 4px; }
        .dd-msg .body { white-space: pre-line; }
        @media (max-width: 767.98px) { .dd-msg { max-width: 100%; } }
    </style>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="pp-card mb-3">
                <div class="d-flex flex-wrap gap-2 align-items-start mb-3">
                    <div class="me-auto"><h2 class="mb-1">{{ $doubt->title }}</h2><div class="small text-muted">@if($doubt->subject){{ $doubt->subject }} · @endif{{ $statuses[$doubt->status] ?? $doubt->status }}</div></div>
                    @if($actor['type'] === 'staff' && (int) $doubt->assigned_staff_id !== $actor['id'])
                        <form method="POST" action="{{ route('doubt-assign', $doubt->id) }}">@csrf<button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-person-check me-1"></i>Assign to me</button></form>
                    @endif
                </div>
                @foreach($messages as $m)
                    <div class="dd-msg {{ $m->author_type === 'student' ? 'stu' : 'tch' }}">
                        <div class="who">{{ $m->author_type === 'student' ? ($doubt->student_name ?: 'Student') . ' (student)' : ($m->author_name ?: 'Teacher') }} · {{ \App\Http\Controllers\DoubtController::when($m->created_at) }}</div>
                        <div class="body">{{ $m->body }}</div>
                        @if($m->file_path)<a class="small d-inline-block mt-2" href="{{ route('doubt-file', $m->id) }}" target="_blank" rel="noopener"><i class="bi bi-paperclip me-1"></i>{{ $m->file_name ?: 'Attachment' }}</a>@endif
                    </div>
                @endforeach
            </div>
            <div class="pp-card">
                <h2>Your answer</h2>
                <form method="POST" action="{{ route('doubt-answer', $doubt->id) }}" enctype="multipart/form-data">
                    @csrf
                    <label class="visually-hidden" for="a-body">Answer</label>
                    <textarea class="form-control mb-2" id="a-body" name="body" rows="6" required maxlength="8000" placeholder="Explain step by step. The student gets this by email too."></textarea>
                    @unless(\App\Support\LocalAi::touchesNios((string) $doubt->course_name))<div class="mb-2">@include('ai._draft-button', ['kind' => 'doubt', 'id' => $doubt->id, 'target' => 'a-body'])</div>@endunless
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <label class="visually-hidden" for="a-file">Photo or PDF</label>
                        <input class="form-control form-control-sm" style="max-width:300px" type="file" id="a-file" name="file" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf">
                        <div class="form-check ms-md-2"><input class="form-check-input" type="checkbox" name="close" value="1" id="a-close"><label class="form-check-label small" for="a-close">Mark as solved</label></div>
                        <button class="btn btn-brand ms-auto" type="submit"><i class="bi bi-send me-1"></i>Send answer</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="pp-card small">
                <h2>Student</h2>
                <div><strong>{{ $doubt->student_name ?: '—' }}</strong></div>
                <div>{{ $doubt->enrollment_no }}</div>
                <div class="text-muted">{{ $doubt->course_name }}</div>
                @if($doubt->centre_name)<div class="text-muted">{{ $doubt->centre_name }}</div>@endif
                <div class="mt-2">Teacher: {{ $doubt->staff_name ?: 'not assigned' }}</div>
                @if($others->isNotEmpty())
                    <h2 class="mt-3">Other doubts</h2>
                    @foreach($others as $o)<div class="mb-1"><a href="{{ route('doubt-desk-show', $o->id) }}">{{ $o->title }}</a> <span class="text-muted">· {{ $statuses[$o->status] ?? $o->status }}</span></div>@endforeach
                @endif
            </div>
        </div>
    </div>
</x-panel-page>
