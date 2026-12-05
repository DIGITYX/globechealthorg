{{-- Public: checks a Fellowship Certificate / ID Card (QR code or certificate number). Shows no contact details or date of birth. --}}
<x-DefaultLayout subheading="Fellowship Verification">
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="main-font fw-bold text-center h3 mb-1">Fellowship Verification</h1>
                        <p class="main-font fze text-center text-muted mb-4">Check a Fellowship Certificate or Fellowship ID Card issued by {{ org_name('Globe Allied Healthcare Skill Council') }}.</p>

                        <form method="GET" action="{{ route('fellowship-verify') }}" class="d-flex gap-2 mb-4" role="search">
                            <label for="fv-no" class="visually-hidden">Certificate number or Fellowship ID</label>
                            <input id="fv-no" name="no" class="form-control" required maxlength="40" value="{{ $no }}" placeholder="Certificate No. or Fellowship ID">
                            <button class="btn btn-danger text-nowrap" type="submit"><i class="bi bi-search me-1" aria-hidden="true"></i>Verify</button>
                        </form>

                        @if($searched && !$fellow)
                            <div class="alert alert-danger" role="alert"><i class="bi bi-x-octagon me-1" aria-hidden="true"></i><strong>Not found.</strong> No fellowship matches this number. Check the number, or contact the Council.</div>
                        @elseif($fellow)
                            @php $active = $fellow->status === 'active'; @endphp
                            <div class="alert {{ $active ? 'alert-success' : 'alert-danger' }} d-flex align-items-center gap-2" role="status">
                                <i class="bi {{ $active ? 'bi-patch-check-fill' : 'bi-x-octagon-fill' }} fs-4" aria-hidden="true"></i>
                                <div>@if($active)<strong>Genuine.</strong> This fellowship is valid.@else<strong>Revoked.</strong> This fellowship is no longer valid.@endif</div>
                            </div>
                            <div class="d-flex gap-3 align-items-start">
                                @if($fellow->photo)<img src="{{ asset('storage/' . $fellow->photo) }}" alt="Photograph of {{ $fellow->name }}" width="96" height="118" class="rounded border" style="object-fit:cover">@endif
                                <dl class="row mb-0 small flex-grow-1">
                                    <dt class="col-sm-5">Name</dt><dd class="col-sm-7 fw-semibold">{{ $fellow->name }}</dd>
                                    <dt class="col-sm-5">Fellowship type</dt><dd class="col-sm-7">{{ $fellow->fellowship_type }}</dd>
                                    <dt class="col-sm-5">Field</dt><dd class="col-sm-7">{{ $fellow->field }}</dd>
                                    <dt class="col-sm-5">Fellowship ID</dt><dd class="col-sm-7">{{ $fellow->fellow_no }}</dd>
                                    <dt class="col-sm-5">Certificate No.</dt><dd class="col-sm-7">{{ $fellow->certificate_no }}</dd>
                                    <dt class="col-sm-5">Date of conferment</dt><dd class="col-sm-7">{{ \Illuminate\Support\Carbon::parse($fellow->conferred_on)->format('d M Y') }}</dd>
                                    <dt class="col-sm-5">Place of issue</dt><dd class="col-sm-7">{{ $fellow->place_of_issue }}</dd>
                                    <dt class="col-sm-5">Certificate valid upto</dt><dd class="col-sm-7">{{ $fellow->certificate_valid }}</dd>
                                    @if($fellow->card_valid_until)<dt class="col-sm-5">ID card valid upto</dt><dd class="col-sm-7">{{ \Illuminate\Support\Carbon::parse($fellow->card_valid_until)->format('d M Y') }}@if(\Illuminate\Support\Carbon::parse($fellow->card_valid_until)->isPast()) <span class="badge text-bg-warning">expired</span>@endif</dd>@endif
                                </dl>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-DefaultLayout>
