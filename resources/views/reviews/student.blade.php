<x-DefaultLayout subheading="Write a Review">
    <main id="review">
        <section class="rv-wrap">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="rv-head">
                    <img src="{{ brand_asset('assets/images/admission-form-header.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}" class="rv-head-img" width="1800" height="360">
                    <div class="rv-head-title">WRITE A REVIEW</div>
                </div>
                <x-student-bar />

                @if(session('success'))<div class="alert alert-success fze" role="alert">{{ session('success') }}</div>@endif
                @if(session('failed'))<div class="alert alert-warning fze" role="alert">{{ session('failed') }}</div>@endif
                @if($errors->any())
                    <div class="alert alert-danger fze" role="alert"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif

                <div class="row g-3">
                    <div class="col-lg-7">
                        <div class="rv-box">
                            <h2 class="h6 fw-bold mb-2"><i class="bi bi-chat-quote me-1"></i>Tell us about your course</h2>
                            <p class="fze text-muted mb-3">Your review goes to the Council first. Once it is approved it appears on the website with your name and course &mdash; nothing is published before that, and nothing is changed or written for you.</p>
                            @if($mine->whereIn('status', ['pending', 'approved'])->isNotEmpty())
                                <p class="fze mb-0"><i class="bi bi-check2-circle me-1 text-success"></i>You have already sent a review. Thank you.</p>
                            @else
                                <form method="POST" action="{{ route('student-review-store') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label fze" for="rv-rating">How would you rate the course? <span class="text-danger">*</span></label>
                                        <select class="form-select" id="rv-rating" name="rating" required>
                                            @foreach([5 => '5 — Excellent', 4 => '4 — Very good', 3 => '3 — Good', 2 => '2 — Fair', 1 => '1 — Poor'] as $v => $l)
                                                <option value="{{ $v }}" @selected(old('rating', 5) == $v)>{{ $l }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fze" for="rv-review">Your review <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="rv-review" name="review" rows="5" minlength="30" maxlength="600" required placeholder="What did you learn, how were the classes and the centre, and how has it helped you?">{{ old('review') }}</textarea>
                                        <div class="form-text">Between 30 and 600 characters, in your own words.</div>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" value="1" id="rv-consent" name="consent" required @checked(old('consent'))>
                                        <label class="form-check-label fze" for="rv-consent">I agree that the Council may show this review on its website with my name and course.</label>
                                    </div>
                                    <button type="submit" class="btn web-btn-2 px-4 py-2 fze"><i class="bi bi-send me-1"></i>Send my review</button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="rv-box">
                            <h2 class="h6 fw-bold mb-2"><i class="bi bi-person-badge me-1"></i>Your details</h2>
                            <dl class="row fze mb-0">
                                <dt class="col-5">Name</dt><dd class="col-7">{{ $student['name'] ?: '—' }}</dd>
                                <dt class="col-5">Enrollment no.</dt><dd class="col-7">{{ $student['enrollment_no'] }}</dd>
                                <dt class="col-5">Course</dt><dd class="col-7">{{ $student['course'] ?: '—' }}</dd>
                            </dl>
                        </div>
                        @if($mine->isNotEmpty())
                            <div class="rv-box mt-3">
                                <h2 class="h6 fw-bold mb-2"><i class="bi bi-clock-history me-1"></i>What you have sent</h2>
                                @foreach($mine as $r)
                                    <div class="border rounded p-2 mb-2">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fze">@for($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $r->rating ? '-fill' : '' }}"></i>@endfor</span>
                                            <span class="badge {{ $r->status === 'approved' ? 'bg-success' : ($r->status === 'rejected' ? 'bg-secondary' : 'bg-warning text-dark') }}">{{ $statuses[$r->status] ?? $r->status }}</span>
                                        </div>
                                        <p class="fze mb-1">{{ $r->review }}</p>
                                        <div class="text-muted" style="font-size:.75rem">Sent {{ $r->created_at?->format('d M Y') }}@if($r->reject_reason) · {{ $r->reject_reason }}@endif</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div></div>
        </section>
    </main>
    <style>
        #review .rv-wrap { max-width: 1100px; margin: 0 auto; padding: 1rem; }
        #review .rv-head { position: relative; margin-bottom: 1rem; }
        #review .rv-head-img { width: 100%; height: auto; display: block; }
        #review .rv-head-title { text-align: center; font-weight: 700; letter-spacing: .08em; color: {{ brand('primary', '#7A0202') }}; margin-top: .5rem; }
        #review .rv-box { background: #fff; border: 1px solid #eee; border-radius: 12px; padding: 1rem; height: 100%; }
        #review .bi-star-fill { color: {{ brand('accent', '#FBD13A') }}; }
        #review .form-control, #review .form-select, #review .btn { min-height: 44px; }
    </style>
</x-DefaultLayout>
