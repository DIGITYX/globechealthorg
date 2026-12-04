@php $r = $me['type'] === 'centre' ? 'center-support' : 'support'; @endphp
<div class="hd">
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="hd-box">
                <h2><i class="bi bi-life-preserver me-1"></i>Ask the office for help</h2>
                <p class="small text-muted mb-3">For marksheets, certificates, corrections, fees, login, exam or any complaint.
                    @if($me['type'] === 'student') Questions about a lesson or subject go to <a href="{{ route('doubts') }}">Ask a Doubt</a> (teachers answer there).@endif</p>
                <form method="POST" action="{{ route($r . '-store') }}" enctype="multipart/form-data">
                    @csrf
                    <label class="form-label small fw-bold" for="hd-cat">What is it about?</label>
                    <select class="form-select mb-2" id="hd-cat" name="category" required>
                        <option value="">Choose…</option>
                        @foreach($categories as $k => $label)<option value="{{ $k }}" @selected(old('category', $picked) === $k)>{{ $label }}</option>@endforeach
                    </select>
                    <label class="form-label small fw-bold" for="hd-sub">Title</label>
                    <input class="form-control mb-2" id="hd-sub" name="subject" required minlength="5" maxlength="200" value="{{ old('subject') }}" placeholder="e.g. Marksheet not received">
                    <label class="form-label small fw-bold" for="hd-body">Details</label>
                    <textarea class="form-control mb-2" id="hd-body" name="body" rows="5" required minlength="10" maxlength="5000" placeholder="Write what happened, and any numbers (enrollment, receipt, roll no.) that help.">{{ old('body') }}</textarea>
                    <label class="form-label small fw-bold" for="hd-file">Photo or PDF (optional, up to 5 MB)</label>
                    <input class="form-control form-control-sm mb-2" type="file" id="hd-file" name="file" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf">
                    <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="urgent" value="1" id="hd-urgent" @checked(old('urgent'))><label class="form-check-label small" for="hd-urgent">This is urgent (e.g. an exam or a deadline in the next few days)</label></div>
                    <button class="btn btn-brand px-4" type="submit"><i class="bi bi-send me-1"></i>Send to the office</button>
                </form>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="hd-box">
                <h2>My requests</h2>
                @forelse($tickets as $t)
                    <a class="hd-item" href="{{ route($r . '-show', $t->id) }}">
                        <div class="me-auto">
                            <div class="hd-title">{{ $t->subject }}</div>
                            <div class="small text-muted">{{ \App\Support\Helpdesk::ref($t->id) }} · {{ \App\Support\Helpdesk::label($t->category) }} · {{ \App\Support\Helpdesk::when($t->last_activity_at) }}</div>
                        </div>
                        <span class="hd-st hd-st-{{ $t->status }}">{{ $statuses[$t->status] ?? $t->status }}</span>
                    </a>
                @empty
                    <p class="text-muted small mb-0">No requests yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
