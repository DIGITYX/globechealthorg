{{-- Public: online Fellowship application (like New Student online admission). --}}
<x-DefaultLayout subheading="Fellowship Application">
    @if(\App\Support\Turnstile::active())
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xl-9">
                <h1 class="main-font fw-bold text-center h3 mb-1">Fellowship Application</h1>
                <p class="main-font fze text-center text-muted mb-4">Apply for the Fellowship of {{ org_name('Globe Allied Healthcare Skill Council') }}. Approved fellows receive a Fellowship Certificate and a Fellowship ID Card.
                    Already applied? <a href="{{ route('fellowship-status-check') }}">Check your status</a>.</p>

                @if($errors->any())
                    <div class="alert alert-danger" role="alert"><strong>Please correct these:</strong><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif

                <form method="POST" action="{{ route('fellowship-apply-submit') }}" enctype="multipart/form-data" class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        @csrf
                        <div style="position:absolute;left:-9999px" aria-hidden="true"><label for="fw-website">Website</label><input id="fw-website" name="website" tabindex="-1" autocomplete="off"></div>
                        @include('fellowship._fields', ['fellow' => null, 'fees' => $fees, 'feeNote' => 'Fellowship fee', 'strict' => true])

                        <h3 class="h6 fw-bold mt-4 mb-3">Payment</h3>
                        <p class="small text-muted">Pay the fellowship fee shown above by UPI / QR or bank transfer, then give the details and upload the screenshot or receipt.</p>
                        <div class="row g-3">
                            @if($bank && $bank->qr_image)
                                <div class="col-md-4 text-center">
                                    <img src="{{ asset('storage/' . $bank->qr_image) }}" alt="Payment QR code" class="img-fluid border rounded p-2" style="max-height:220px">
                                    <div class="small text-muted mt-1">Scan to pay</div>
                                </div>
                            @endif
                            @if($bank)
                                <div class="col-md-8">
                                    <dl class="row small mb-0">
                                        <dt class="col-5">Account name</dt><dd class="col-7">{{ $bank->holder_name ?: '—' }}</dd>
                                        <dt class="col-5">Account number</dt><dd class="col-7">{{ $bank->account_number ?: '—' }}</dd>
                                        <dt class="col-5">IFSC</dt><dd class="col-7">{{ $bank->ifsc_code ?: '—' }}</dd>
                                        <dt class="col-5">Bank / branch</dt><dd class="col-7">{{ trim(($bank->bank_name ?? '') . ' ' . ($bank->branch_name ?? '')) ?: '—' }}</dd>
                                    </dl>
                                </div>
                            @endif
                            <div class="col-md-4">
                                <label for="fw-pm" class="form-label">Paid by <span class="text-danger">*</span></label>
                                <select id="fw-pm" name="payment_mode" class="form-select" required>
                                    <option value="">— Select —</option>
                                    <option value="qr" @selected(old('payment_mode') === 'qr')>QR / UPI</option>
                                    <option value="bank_transfer" @selected(old('payment_mode') === 'bank_transfer')>Bank transfer</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="fw-ref" class="form-label">Transaction ID / UTR</label>
                                <input id="fw-ref" name="payment_ref" class="form-control" maxlength="100" value="{{ old('payment_ref') }}">
                                <div class="form-text">Needed for bank transfer.</div>
                            </div>
                            <div class="col-md-4">
                                <label for="fw-pd" class="form-label">Date of payment <span class="text-danger">*</span></label>
                                <input id="fw-pd" type="date" name="payment_date" class="form-control" required value="{{ old('payment_date') }}" max="{{ now()->format('Y-m-d') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="fw-pb" class="form-label">Paid from bank (optional)</label>
                                <input id="fw-pb" name="payment_bank" class="form-control" maxlength="255" value="{{ old('payment_bank') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="fw-pp" class="form-label">Payment screenshot / receipt <span class="text-danger">*</span></label>
                                <input id="fw-pp" type="file" name="payment_proof" class="form-control" required accept="image/png,image/jpeg,application/pdf">
                                <div class="form-text">PNG/JPG/PDF, up to 2 MB.</div>
                            </div>
                        </div>

                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" value="1" id="fw-decl" name="declaration" required @checked(old('declaration'))>
                            <label class="form-check-label small" for="fw-decl">I declare that the details given are true. I understand the Fellowship can be withdrawn if any detail is found false.</label>
                        </div>
                        @if(\App\Support\Turnstile::active())
                            <div class="mt-3"><div class="cf-turnstile" data-sitekey="{{ \App\Support\Turnstile::siteKey() }}"></div></div>
                        @endif
                        <button type="submit" class="btn btn-danger mt-3 px-4"><i class="bi bi-send me-1" aria-hidden="true"></i>Submit application</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-DefaultLayout>
