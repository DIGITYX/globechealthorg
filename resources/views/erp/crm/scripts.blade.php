<x-panel-page title="Telecalling — call scripts & settings" :back="route('erp-calls')" back-label="Call queue">
    @php($admin = $actor['type'] === 'admin')
    @if($admin)
        <div class="pp-card mb-3">
            <h2>Share new enquiries automatically</h2>
            <p class="small text-muted">When on, every new enquiry without an owner (website form or added by the admin) goes to the active Admission Counsellor with the fewest open enquiries, and they get a notification.
                Active counsellors now: <strong>{{ $counsellors }}</strong>.</p>
            <form method="POST" action="{{ route('erp-call-auto-assign') }}" class="d-flex flex-wrap gap-3 align-items-center">
                @csrf
                @if($autoAssign)
                    <span class="badge text-bg-success">On</span>
                    <input type="hidden" name="on" value="0"><button class="btn btn-sm btn-outline-secondary" type="submit">Turn off</button>
                @else
                    <span class="badge text-bg-secondary">Off</span>
                    <input type="hidden" name="on" value="1">
                    <label class="small"><input type="checkbox" class="form-check-input me-1" name="existing" value="1">Also share the open enquiries that have no owner now</label>
                    <button class="btn btn-sm btn-brand" type="submit" @disabled($counsellors === 0)>Turn on</button>
                    @if($counsellors === 0)<span class="small text-danger">First create staff with the role "Admission Counsellor".</span>@endif
                @endif
            </form>
        </div>
    @endif
    <div class="pp-card mb-3">
        <h2>Call scripts</h2>
        <p class="small text-muted">What to say on the call. A script for a course shows first for enquiries about that course. You can write <code>{name}</code>, <code>{course}</code>, <code>{org}</code> and <code>{me}</code> (the caller's name); they are filled in on the call screen.</p>
        @forelse($scripts as $s)
            <div class="border rounded p-2 mb-2 {{ $s->active ? '' : 'opacity-50' }}">
                @if($admin)
                    <form method="POST" action="{{ route('erp-call-script-update', $s->id) }}" class="row g-2">
                        @csrf
                        <div class="col-md-5"><input class="form-control form-control-sm" name="title" value="{{ $s->title }}" required maxlength="120" aria-label="Title"></div>
                        <div class="col-md-4"><input class="form-control form-control-sm" name="course" value="{{ $s->course }}" list="script-courses" placeholder="All courses" aria-label="Course"></div>
                        <div class="col-md-1"><input type="number" class="form-control form-control-sm" name="sort" value="{{ $s->sort }}" min="0" max="999" aria-label="Order" title="Order"></div>
                        <div class="col-md-2 small d-flex align-items-center"><input type="hidden" name="active" value="0"><label><input type="checkbox" class="form-check-input me-1" name="active" value="1" @checked($s->active)>In use</label></div>
                        <div class="col-12"><textarea class="form-control form-control-sm" name="body" rows="5" required maxlength="5000" aria-label="Script">{{ $s->body }}</textarea></div>
                        <div class="col-12 d-flex gap-2"><button class="btn btn-sm btn-brand" type="submit">Save</button>
                            <button class="btn btn-sm btn-outline-danger" type="submit" formaction="{{ route('erp-call-script-delete', $s->id) }}" formnovalidate onclick="return confirm('Delete this script?');">Delete</button></div>
                    </form>
                @else
                    <strong>{{ $s->title }}</strong>@if($s->course) <span class="badge text-bg-light border">{{ $s->course }}</span>@endif
                    <div class="small" style="white-space:pre-line">{{ $s->body }}</div>
                @endif
            </div>
        @empty
            <p class="small text-muted">No scripts yet.</p>
        @endforelse
    </div>
    @if($admin)
        <div class="pp-card">
            <h2>Add a script</h2>
            <form method="POST" action="{{ route('erp-call-script-store') }}" class="row g-2">
                @csrf
                <div class="col-md-6"><label class="form-label small mb-0" for="st">Title</label><input class="form-control form-control-sm" id="st" name="title" required maxlength="120" placeholder="First call to a new enquiry"></div>
                <div class="col-md-4"><label class="form-label small mb-0" for="sc">Only for course (optional)</label><input class="form-control form-control-sm" id="sc" name="course" list="script-courses" placeholder="All courses"></div>
                <div class="col-md-2"><label class="form-label small mb-0" for="so">Order</label><input type="number" class="form-control form-control-sm" id="so" name="sort" value="0" min="0" max="999"></div>
                <div class="col-12"><label class="form-label small mb-0" for="sb">Script</label><textarea class="form-control form-control-sm" id="sb" name="body" rows="6" required maxlength="5000">Namaskar {name}, I am {me} from {org}. You asked about {course}. Is this a good time to talk for two minutes?

1. Ask: which class did you pass, and when do you want to start?
2. Tell: course length, fees, documents needed, how classes and exams run.
3. Ask: any questions? Shall I send the details on WhatsApp?
4. Close: fix a day to visit or to fill the online form, and say when you will call again.</textarea></div>
                <div class="col-12"><button class="btn btn-sm btn-brand" type="submit">Add script</button></div>
            </form>
        </div>
    @endif
    <datalist id="script-courses">@foreach($courses as $c)<option value="{{ $c }}">@endforeach</datalist>
</x-panel-page>
