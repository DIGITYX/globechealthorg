<x-panel-page title="WhatsApp — ready messages" :back="route('admindashboard')" back-label="Admin panel">
    <div class="pp-card mb-3 small">
        These messages appear on the <strong>WhatsApp</strong> buttons: on an enquiry (CRM, call queue), on Student 360, and on <a href="{{ route('wa-bulk') }}">send to a class</a>.
        The blanks in curly brackets are filled in for each person:
        <div class="mt-1"><strong>Students:</strong> @foreach(\App\Support\WhatsApp::PLACEHOLDERS['student'] as $p)<code>{{ $p }}</code> @endforeach</div>
        <div><strong>Enquiries:</strong> @foreach(\App\Support\WhatsApp::PLACEHOLDERS['lead'] as $p)<code>{{ $p }}</code> @endforeach <span class="text-muted">({course_in} = " (course name)" or nothing)</span></div>
        <div class="text-muted mt-1">WhatsApp itself is free this way: the message opens on your own WhatsApp and you press Send. Nothing is sent automatically.</div>
    </div>
    @foreach(\App\Support\WhatsApp::AUDIENCES as $aud => $audLabel)
        <div class="pp-card mb-3">
            <h2>{{ $audLabel }}</h2>
            @forelse($templates->where('audience', $aud) as $t)
                <form method="POST" action="{{ route('wa-template-update', $t->id) }}" class="border rounded p-2 mb-2 row g-2 {{ $t->active ? '' : 'opacity-50' }}">
                    @csrf<input type="hidden" name="audience" value="{{ $aud }}">
                    <div class="col-md-6"><input class="form-control form-control-sm" name="title" value="{{ $t->title }}" required maxlength="120" aria-label="Title"></div>
                    <div class="col-md-2"><input type="number" class="form-control form-control-sm" name="sort" value="{{ $t->sort }}" min="0" max="999" aria-label="Order" title="Order"></div>
                    <div class="col-md-4 small d-flex align-items-center gap-3"><input type="hidden" name="active" value="0"><label><input type="checkbox" class="form-check-input me-1" name="active" value="1" @checked($t->active)>In use</label>
                        <span class="text-muted">{{ (int) ($counts[$t->id] ?? 0) }} sent in 30 days</span></div>
                    <div class="col-12"><textarea class="form-control form-control-sm" name="body" rows="4" required maxlength="1500" aria-label="Message">{{ $t->body }}</textarea></div>
                    <div class="col-12 d-flex gap-2"><button class="btn btn-sm btn-brand" type="submit">Save</button>
                        <button class="btn btn-sm btn-outline-danger" type="submit" formaction="{{ route('wa-template-delete', $t->id) }}" formnovalidate onclick="return confirm('Delete this message?');">Delete</button></div>
                </form>
            @empty
                <p class="small text-muted">No messages yet.</p>
            @endforelse
        </div>
    @endforeach
    <div class="pp-card">
        <h2>Add a message</h2>
        <form method="POST" action="{{ route('wa-template-store') }}" class="row g-2">
            @csrf
            <div class="col-md-5"><label class="form-label small mb-0" for="nt">Title</label><input class="form-control form-control-sm" id="nt" name="title" required maxlength="120"></div>
            <div class="col-md-4"><label class="form-label small mb-0" for="na">For</label><select class="form-select form-select-sm" id="na" name="audience">@foreach(\App\Support\WhatsApp::AUDIENCES as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label small mb-0" for="ns">Order</label><input type="number" class="form-control form-control-sm" id="ns" name="sort" value="0" min="0" max="999"></div>
            <div class="col-12"><label class="form-label small mb-0" for="nb">Message</label><textarea class="form-control form-control-sm" id="nb" name="body" rows="4" required maxlength="1500" placeholder="Namaskar {name}, …"></textarea></div>
            <div class="col-12"><button class="btn btn-sm btn-brand" type="submit">Add</button></div>
        </form>
    </div>
</x-panel-page>
