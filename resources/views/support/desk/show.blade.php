<x-panel-page title="Help request {{ \App\Support\Helpdesk::ref($t->id) }}" :back="route('support-desk')" back-label="Help desk">
    @include('support._style')
    <div class="hd row g-3">
        <div class="col-lg-8">
            <div class="pp-card mb-3">
                <div class="d-flex flex-wrap gap-2 align-items-start my-2">
                    <div class="me-auto"><h2 class="mb-1">{{ $t->subject }}</h2>
                        <div class="small text-muted">{{ \App\Support\Helpdesk::ref($t->id) }} · {{ \App\Support\Helpdesk::label($t->category) }} · sent {{ \App\Support\Helpdesk::when($t->created_at) }}</div></div>
                    <span class="hd-st hd-st-{{ $t->status }}">{{ $statuses[$t->status] ?? $t->status }}</span>
                </div>
                @foreach($messages as $m)
                    @php $req = in_array($m->author_type, ['student', 'centre'], true); @endphp
                    <div class="hd-msg {{ $m->internal ? 'note' : ($req ? 'me' : 'office') }}" @if($req) style="margin-left:0" @else style="margin-left:auto" @endif>
                        <div class="who">@if($m->internal)<i class="bi bi-lock me-1"></i>Private note — @endif{{ $req ? ($t->requester_name ?: 'Requester') . ' (' . $t->requester_type . ')' : ($m->author_name ?: 'Office') }} · {{ \App\Support\Helpdesk::when($m->created_at) }}</div>
                        <div class="body">{{ $m->body }}</div>
                        @if($m->file_path)<a class="small d-inline-block mt-2" href="{{ route('support-file', $m->id) }}" target="_blank" rel="noopener"><i class="bi bi-paperclip me-1"></i>{{ $m->file_name ?: 'Attachment' }}</a>@endif
                    </div>
                @endforeach
                @if($t->rating)<p class="small mb-0"><i class="bi bi-star-fill text-warning"></i> Rated {{ $t->rating }} / 5 @if($t->rating_note)— “{{ $t->rating_note }}”@endif</p>@endif
            </div>
            <div class="pp-card">
                <h2>Answer</h2>
                <form method="POST" action="{{ route('support-desk-reply', $t->id) }}" enctype="multipart/form-data">
                    @csrf
                    <label class="visually-hidden" for="a-body">Answer</label>
                    <textarea class="form-control mb-2" id="a-body" name="body" rows="6" required maxlength="8000" placeholder="The {{ $t->requester_type }} gets this by email too (unless it is a private note)."></textarea>
                    <div class="mb-2">@include('ai._draft-button', ['kind' => 'support', 'id' => $t->id, 'target' => 'a-body'])</div>
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <label class="visually-hidden" for="a-file">Photo or PDF</label>
                        <input class="form-control form-control-sm" style="max-width:300px" type="file" id="a-file" name="file" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf">
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="internal" value="1" id="a-int"><label class="form-check-label small" for="a-int">Private note (staff only)</label></div>
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="resolve" value="1" id="a-res"><label class="form-check-label small" for="a-res">Resolved</label></div>
                        <button class="btn btn-brand ms-auto" type="submit"><i class="bi bi-send me-1"></i>Send</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="pp-card mb-3 small">
                <h2>Requester</h2>
                <div><strong>{{ $t->requester_name ?: '—' }}</strong> ({{ $t->requester_type === 'centre' ? 'study centre' : 'student' }})</div>
                @if($t->requester_type === 'student')<div>Enrollment {{ explode('|', $t->requester_key, 2)[1] ?? '' }}</div>@if($t->institute_name)<div>{{ $t->institute_name }}</div>@endif @endif
                <div>{{ $t->requester_email ?: 'No email on record' }}</div>
                @if($others->isNotEmpty())
                    <div class="mt-2 fw-bold">Earlier requests</div>
                    @foreach($others as $o)<div><a href="{{ route('support-desk-show', $o->id) }}">{{ \App\Support\Helpdesk::ref($o->id) }}</a> {{ \Illuminate\Support\Str::limit($o->subject, 40) }} <span class="text-muted">({{ $statuses[$o->status] ?? $o->status }})</span></div>@endforeach
                @endif
            </div>
            <div class="pp-card small">
                <h2>Manage</h2>
                <div class="mb-2">Assigned: <strong>{{ $t->assigned_name ?: 'nobody' }}</strong> · First answer due {{ \App\Support\Helpdesk::when($t->due_at) }}@if($t->first_reply_at) (answered {{ \App\Support\Helpdesk::when($t->first_reply_at) }})@endif</div>
                <form method="POST" action="{{ route('support-desk-update', $t->id) }}">
                    @csrf
                    <label class="form-label mb-0" for="m-assign">Assign</label>
                    <select class="form-select form-select-sm mb-2" id="m-assign" name="assign">
                        <option value="">— keep —</option>
                        <option value="me">Me</option>
                        @if($actor['type'] === 'admin')
                            <option value="none">Nobody</option>
                            @foreach($staff as $s)<option value="{{ $s->id }}">{{ $s->name }} ({{ \App\Models\StaffMember::ROLES[$s->role] ?? $s->role }})</option>@endforeach
                        @endif
                    </select>
                    @if($actor['type'] === 'admin')
                        <label class="form-label mb-0" for="m-cat">Area</label>
                        <select class="form-select form-select-sm mb-2" id="m-cat" name="category">@foreach(\App\Support\Helpdesk::CATEGORIES as $k => $c)<option value="{{ $k }}" @selected($t->category === $k)>{{ $c[0] }}</option>@endforeach</select>
                    @endif
                    <label class="form-label mb-0" for="m-pri">Priority</label>
                    <select class="form-select form-select-sm mb-2" id="m-pri" name="priority">@foreach($priorities as $k => $label)<option value="{{ $k }}" @selected($t->priority === $k)>{{ $label }}</option>@endforeach</select>
                    <label class="form-label mb-0" for="m-st">Status</label>
                    <select class="form-select form-select-sm mb-2" id="m-st" name="status">@foreach($statuses as $k => $label)<option value="{{ $k }}" @selected($t->status === $k)>{{ $label }}</option>@endforeach</select>
                    <button class="btn btn-sm btn-brand" type="submit">Save</button>
                </form>
            </div>
        </div>
    </div>
</x-panel-page>
