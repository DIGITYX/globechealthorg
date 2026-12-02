<x-DefaultLayout subheading="Ask a Doubt">
    <main id="doubts">
        <section class="dc-wrap">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="dc-head">
                    <img src="{{ brand_asset('assets/images/admission-form-header.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}" class="dc-head-img" width="1800" height="360">
                    <div class="dc-head-title">ASK A DOUBT</div>
                </div>
                <x-student-bar />
                @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
                @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
                <a href="{{ route('doubts') }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>All my doubts</a>

                <div class="dc-box mt-2">
                    <div class="d-flex flex-wrap gap-2 align-items-start mb-3">
                        <div class="me-auto">
                            <h2 class="mb-1">{{ $doubt->title }}</h2>
                            <div class="small text-muted">@if($doubt->subject){{ $doubt->subject }} · @endif Asked {{ \App\Http\Controllers\DoubtController::when($doubt->created_at) }}</div>
                        </div>
                        <span class="dc-st dc-st-{{ $doubt->status }}">{{ $statuses[$doubt->status] ?? $doubt->status }}</span>
                    </div>
                    @foreach($messages as $m)
                        <div class="dc-msg {{ $m->author_type === 'student' ? 'me' : 'teacher' }}">
                            <div class="who">@if($m->author_type === 'student')You @else<i class="bi bi-mortarboard me-1"></i>{{ $m->author_name ?: 'Teacher' }} (teacher) @endif · {{ \App\Http\Controllers\DoubtController::when($m->created_at) }}</div>
                            <div class="body">{{ $m->body }}</div>
                            @if($m->file_path)<a class="small d-inline-block mt-2" href="{{ route('doubt-file', $m->id) }}" target="_blank" rel="noopener"><i class="bi bi-paperclip me-1"></i>{{ $m->file_name ?: 'Attachment' }}</a>@endif
                        </div>
                    @endforeach
                </div>

                <div class="dc-box">
                    <h2 class="h6">{{ $doubt->status === 'solved' ? 'Still not clear? Ask again' : 'Reply' }}</h2>
                    <form method="POST" action="{{ route('doubt-reply', $doubt->id) }}" enctype="multipart/form-data">
                        @csrf
                        <label class="visually-hidden" for="r-body">Your reply</label>
                        <textarea class="form-control mb-2" id="r-body" name="body" rows="3" required maxlength="5000" placeholder="Write your reply or follow-up question"></textarea>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <label class="visually-hidden" for="r-file">Photo or PDF</label>
                            <input class="form-control form-control-sm" style="max-width:320px" type="file" id="r-file" name="file" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf">
                            <button class="btn btn-dc px-4 ms-auto" type="submit"><i class="bi bi-send me-1"></i>Send</button>
                        </div>
                    </form>
                    @if($doubt->status === 'answered')
                        <form method="POST" action="{{ route('doubt-solve', $doubt->id) }}" class="mt-3 pt-3 border-top">
                            @csrf
                            <button class="btn btn-outline-success btn-sm" type="submit"><i class="bi bi-check2-circle me-1"></i>My doubt is clear — mark as solved</button>
                        </form>
                    @endif
                </div>
            </div></div>
        </section>
    </main>
    @include('doubts.student._style')
</x-DefaultLayout>
