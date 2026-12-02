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
                @if(session('failed'))<div class="alert alert-danger" role="alert">{{ session('failed') }}</div>@endif
                @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

                <div class="row g-3">
                    <div class="col-lg-5">
                        <div class="dc-box">
                            <h2><i class="bi bi-question-circle me-1"></i>New doubt</h2>
                            <p class="small text-muted">Stuck on a topic? Ask our teachers. You can add a photo of your notes or a PDF. You get an email when a teacher answers.</p>
                            <form method="POST" action="{{ route('doubt-store') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold" for="d-subject">Subject or topic <span class="text-muted fw-normal">(optional)</span></label>
                                    <input class="form-control" id="d-subject" name="subject" maxlength="150" value="{{ old('subject') }}" list="d-subjects" placeholder="e.g. Anatomy — the heart">
                                    <datalist id="d-subjects">@foreach($subjects as $s)<option value="{{ $s }}">@endforeach</datalist>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold" for="d-title">Short title</label>
                                    <input class="form-control" id="d-title" name="title" required minlength="5" maxlength="200" value="{{ old('title') }}" placeholder="What is your question about?">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold" for="d-body">Your question</label>
                                    <textarea class="form-control" id="d-body" name="body" rows="5" required minlength="10" maxlength="5000" placeholder="Explain what you did not understand.">{{ old('body') }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold" for="d-file">Photo or PDF <span class="text-muted fw-normal">(optional, up to 5 MB)</span></label>
                                    <input class="form-control" type="file" id="d-file" name="file" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf">
                                </div>
                                <button class="btn btn-dc px-4 w-100" type="submit"><i class="bi bi-send me-1"></i>Send to teachers</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="dc-box">
                            <h2><i class="bi bi-chat-left-text me-1"></i>My doubts</h2>
                            @forelse($doubts as $d)
                                <a class="dc-item" href="{{ route('doubt', $d->id) }}">
                                    <div class="flex-grow-1">
                                        <div class="dc-title">{{ $d->title }}</div>
                                        <div class="small text-muted">@if($d->subject){{ $d->subject }} · @endif{{ \App\Http\Controllers\DoubtController::when($d->last_activity_at) }}</div>
                                    </div>
                                    <span class="dc-st dc-st-{{ $d->status }}">{{ $statuses[$d->status] ?? $d->status }}</span>
                                </a>
                            @empty
                                <p class="small text-muted mb-0">You have not asked any doubt yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div></div>
        </section>
    </main>
    @include('doubts.student._style')
</x-DefaultLayout>
