@php $r = $me['type'] === 'centre' ? 'center-support' : 'support'; @endphp
<div class="hd">
    <a href="{{ route($r) }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>All my requests</a>
    <div class="hd-box mt-2">
        <div class="d-flex flex-wrap gap-2 align-items-start mb-3">
            <div class="me-auto">
                <h2 class="mb-1">{{ $t->subject }}</h2>
                <div class="small text-muted">{{ \App\Support\Helpdesk::ref($t->id) }} · {{ \App\Support\Helpdesk::label($t->category) }} · sent {{ \App\Support\Helpdesk::when($t->created_at) }}</div>
            </div>
            <span class="hd-st hd-st-{{ $t->status }}">{{ $statuses[$t->status] ?? $t->status }}</span>
        </div>
        @foreach($messages as $m)
            @php $mine = in_array($m->author_type, ['student', 'centre'], true); @endphp
            <div class="hd-msg {{ $mine ? 'me' : 'office' }}">
                <div class="who">@if($mine)You @else<i class="bi bi-building me-1"></i>{{ $m->author_name ?: 'Office' }} (office) @endif · {{ \App\Support\Helpdesk::when($m->created_at) }}</div>
                <div class="body">{{ $m->body }}</div>
                @if($m->file_path)<a class="small d-inline-block mt-2" href="{{ route('support-file', $m->id) }}" target="_blank" rel="noopener"><i class="bi bi-paperclip me-1"></i>{{ $m->file_name ?: 'Attachment' }}</a>@endif
            </div>
        @endforeach
        @if($t->status === 'open')<p class="small text-muted mb-0"><i class="bi bi-hourglass-split me-1"></i>The office usually answers by {{ \App\Support\Helpdesk::when($t->due_at) }}.</p>@endif
    </div>
    <div class="hd-box">
        <h2>{{ $t->status === 'resolved' ? 'Still a problem? Write again' : 'Reply' }}</h2>
        <form method="POST" action="{{ route($r . '-reply', $t->id) }}" enctype="multipart/form-data">
            @csrf
            <label class="visually-hidden" for="r-body">Your reply</label>
            <textarea class="form-control mb-2" id="r-body" name="body" rows="3" required maxlength="5000" placeholder="Write your reply"></textarea>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <label class="visually-hidden" for="r-file">Photo or PDF</label>
                <input class="form-control form-control-sm" style="max-width:320px" type="file" id="r-file" name="file" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf">
                <button class="btn btn-brand px-4 ms-auto" type="submit"><i class="bi bi-send me-1"></i>Send</button>
            </div>
        </form>
        @if($t->status !== 'resolved')
            <form method="POST" action="{{ route($r . '-resolve', $t->id) }}" class="mt-3 pt-3 border-top">
                @csrf
                <div class="small fw-bold mb-1">Problem solved? Rate the help (optional)</div>
                <div class="hd-stars" role="radiogroup" aria-label="Rating">
                    @for($i = 5; $i >= 1; $i--)<input type="radio" name="rating" value="{{ $i }}" id="st{{ $i }}"><label for="st{{ $i }}" title="{{ $i }} of 5">★<span class="visually-hidden">{{ $i }} of 5</span></label>@endfor
                </div>
                <label class="visually-hidden" for="rate-note">Comment</label>
                <input class="form-control form-control-sm my-2" id="rate-note" name="rating_note" maxlength="300" placeholder="Comment (optional)">
                <button class="btn btn-outline-success btn-sm" type="submit"><i class="bi bi-check2-circle me-1"></i>Mark as resolved</button>
            </form>
        @elseif($t->rating)
            <p class="small text-muted mt-3 mb-0">You rated this {{ $t->rating }} / 5. Thank you!</p>
        @endif
    </div>
</div>
