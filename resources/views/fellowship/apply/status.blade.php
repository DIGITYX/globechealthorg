<x-DefaultLayout subheading="Fellowship Application Status">
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h4 fw-bold text-center mb-1">Fellowship application status</h1>
                        <p class="small text-muted text-center mb-4">Enter your application number and the mobile number you applied with. <a href="{{ route('fellowship-apply') }}">Apply for Fellowship</a></p>
                        <form method="GET" action="{{ route('fellowship-status-check') }}" class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <label for="fs-no" class="form-label small">Application no.</label>
                                <input id="fs-no" name="application_no" class="form-control" required maxlength="30" value="{{ $no }}" placeholder="FA26…">
                            </div>
                            <div class="col-sm-6">
                                <label for="fs-mob" class="form-label small">Mobile</label>
                                <input id="fs-mob" name="mobile" type="tel" class="form-control" required maxlength="15" inputmode="tel" autocomplete="tel">
                            </div>
                            <div class="col-12"><button class="btn btn-danger w-100" type="submit">Check</button></div>
                        </form>
                        @if($searched && !$fellow)
                            <div class="alert alert-danger" role="alert">No application matches this number and mobile.</div>
                        @elseif($fellow)
                            <div role="status">
                                <p class="mb-1"><strong>{{ $fellow->name }}</strong> — {{ $fellow->fellowship_course }}</p>
                                @switch($fellow->status)
                                    @case('pending')<div class="alert alert-warning mb-0">Under review by the Council.</div>@break
                                    @case('active')<div class="alert alert-success mb-0"><strong>Approved.</strong> Fellowship ID {{ $fellow->fellow_no }}. Your Fellowship Certificate and ID Card will be issued by the Council. <a href="{{ \App\Support\Fellowship::verifyUrl($fellow) }}">Verification page</a></div>@break
                                    @case('rejected')<div class="alert alert-secondary mb-0"><strong>Not approved.</strong> {{ $fellow->reject_reason }}</div>@break
                                    @default<div class="alert alert-danger mb-0">This fellowship is not valid. Please contact the Council.</div>
                                @endswitch
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-DefaultLayout>
