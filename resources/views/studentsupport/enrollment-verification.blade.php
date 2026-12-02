<x-DefaultLayout subheading="Enrollment Verification">
    <main id="enrollment-verification-portal">
        <section class="portal-form h-100 p-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row h-100">
                        <div class="col-md-3 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">
                                    <center>
                                        <img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="website-logo" class="website-logo">
                                        <h4 class="text-uppercase fze-1 mt-3 fw-bold main-font">enrollment verification</h4>
                                    </center>
                                    <div class="stepper mt-3">
                                        <a href="{{ route('enrollment-verification') }}" class="step rounded-2">
                                            <div class="circle">1</div>
                                            <span class="main-font text-capitalize">Verification Form</span>
                                        </a>
                                        <a href="{{ route('enrollment-verification-status') }}" class="step rounded-2">
                                            <div class="circle">2</div>
                                            <span class="main-font text-capitalize">Check Status</span>
                                        </a>
                                    </div>
                                    <div class="evf-info mt-4 fze main-font">
                                        <p class="fw-bold mb-2" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-info-circle me-1"></i>How it works</p>
                                        <ol class="ps-3 mb-3">
                                            <li class="mb-1">Fill the form below.</li>
                                            <li class="mb-1">Pay the verification fee (Government applicants are exempt).</li>
                                            <li class="mb-1">Submit — you get a unique application number.</li>
                                            <li class="mb-1">Wait for admin approval — a reference number is issued on approval.</li>
                                            <li>Track everything from the Check Status tab.</li>
                                        </ol>
                                        <p class="fw-bold mb-2" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-file-earmark-check me-1"></i>Documents needed</p>
                                        <ul class="ps-3 mb-0">
                                            <li>Verification document (all marksheet and certificate in PDF)</li>
                                            <li>ID proof of applicant (JPG / JPEG / PNG)</li>
                                            <li>Payment screenshot (if applicable)</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">

                                    <div id="enrollment-verification-form-section">
                                        <h5 class="main-font fw-bold fze mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-patch-check me-2"></i>Enrollment Verification Request</h5>

                                        @if(session('verification_success'))
                                        <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                            <strong><i class="bi bi-check-circle me-2"></i>{{ session('verification_success') }}</strong>
                                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                        @endif
                                        @if($errors->any())
                                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                            <strong><i class="bi bi-exclamation-triangle me-2"></i>Please fix the highlighted errors below.</strong>
                                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                        @endif

                                        <form id="enrollment-verification-form" action="{{ route('enrollment-verification-submit') }}" method="POST" enctype="multipart/form-data">
                                            @csrf

                                            <h6 class="main-font fw-bold fze text-uppercase mt-2 mb-2" style="color:{{ brand('primary', '#7a0202') }};">Applicant Details</h6>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label for="evf-applicant-name" class="form-label fze main-font font-500">Applicant Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Applicant Name" id="evf-applicant-name" name="applicant_name" value="{{ old('applicant_name') }}">
                                                    @error('applicant_name')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label for="evf-relationship" class="form-label fze main-font font-500">Relationship with the Candidate <span class="text-danger">*</span></label>
                                                    <select aria-label="Relationship" id="evf-relationship" class="form-select shadow-none fze main-font" name="relationship">
                                                        <option value="">Choose Relationship</option>
                                                        @foreach(\App\Models\EnrollmentVerification::RELATIONSHIPS as $relValue => $relLabel)
                                                        <option value="{{ $relValue }}" {{ old('relationship') == $relValue ? 'selected' : '' }}>{{ $relLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('relationship')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>

                                            {{-- Shown only for a private / government employer. --}}
                                            @php $oldEmployer = \App\Models\EnrollmentVerification::needsEmployerDetails(old('relationship')); @endphp
                                            <div class="row" id="evf-employer-section" style="display:{{ $oldEmployer ? 'flex' : 'none' }};">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label for="evf-organisation-name" class="form-label fze main-font font-500">Organisation Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Organisation Name" id="evf-organisation-name" name="organisation_name" value="{{ old('organisation_name') }}">
                                                    @error('organisation_name')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label for="evf-designation" class="form-label fze main-font font-500">Designation <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Designation" id="evf-designation" name="designation" value="{{ old('designation') }}">
                                                    @error('designation')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label for="evf-email" class="form-label fze main-font font-500">Email <span class="text-danger">*</span></label>
                                                    <input type="email" class="form-control shadow-none fze main-font" placeholder="Email Address" id="evf-email" name="email" value="{{ old('email') }}">
                                                    @error('email')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label for="evf-mobile" class="form-label fze main-font font-500">Mobile <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Mobile Number" id="evf-mobile" name="mobile_no" value="{{ old('mobile_no') }}">
                                                    @error('mobile_no')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 mb-2">
                                                    <label for="evf-address" class="form-label fze main-font font-500">Address <span class="text-danger">*</span></label>
                                                    <textarea class="form-control shadow-none fze main-font" id="evf-address" name="address" rows="2" placeholder="Full address">{{ old('address') }}</textarea>
                                                    @error('address')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>

                                            <h6 class="main-font fw-bold fze text-uppercase mt-3 mb-2" style="color:{{ brand('primary', '#7a0202') }};">Verification Details</h6>
                                            {{-- Enrollment No. comes first: entering it auto-shows the student name. --}}
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label for="evf-enrollment-no" class="form-label fze main-font font-500">Enrollment No. <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Enrollment No." id="evf-enrollment-no" name="enrollment_no" value="{{ old('enrollment_no') }}" autocomplete="off">
                                                    <small id="evf-enrollment-status" class="fze main-font small d-block mt-1"></small>
                                                    @error('enrollment_no')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label for="evf-candidate-name" class="form-label fze main-font font-500">Name of Candidate Whose Verification Is Sought For <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Candidate Name" id="evf-candidate-name" name="candidate_name" value="{{ old('candidate_name') }}">
                                                    <small class="text-muted fze main-font small"><i class="bi bi-magic me-1"></i>Auto-filled from the enrollment number.</small>
                                                    @error('candidate_name')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label for="evf-verification-for" class="form-label fze main-font font-500">Verification Required For <span class="text-danger">*</span></label>
                                                    <select id="evf-verification-for" class="form-select shadow-none fze main-font" name="verification_for">
                                                        <option value="">Choose</option>
                                                        @foreach(['education' => 'Education', 'job' => 'Job'] as $vfValue => $vfLabel)
                                                        <option value="{{ $vfValue }}" {{ old('verification_for') == $vfValue ? 'selected' : '' }}>{{ $vfLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('verification_for')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label for="evf-marksheet-no" class="form-label fze main-font font-500">Final Marksheet / Certificate No. <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Final Marksheet / Certificate" id="evf-marksheet-no" name="marksheet_degree_no" value="{{ old('marksheet_degree_no') }}">
                                                    @error('marksheet_degree_no')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 mb-2">
                                                    <label for="evf-verification-doc" class="form-label fze main-font font-500">Verification Document <span class="text-danger">*</span></label>
                                                    <small class="text-muted fze main-font small d-block">(all marksheet and certificate in PDF)</small>
                                                    <input type="file" class="form-control shadow-none fze main-font" id="evf-verification-doc" name="verification_document" accept=".pdf,application/pdf">
                                                    <small class="text-muted fze main-font small"><i class="bi bi-info-circle me-1"></i>Supported: PDF | Max size: 2 MB</small>
                                                    @error('verification_document')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label for="evf-id-proof" class="form-label fze main-font font-500">ID Proof of Applicant <span class="text-danger">*</span></label>
                                                    <input type="file" class="form-control shadow-none fze main-font" id="evf-id-proof" name="id_proof" accept=".jpg,.jpeg,.png">
                                                    <small class="text-muted fze main-font small"><i class="bi bi-info-circle me-1"></i>Supported: JPG, JPEG, PNG | Max size: 1 MB</small>
                                                    @error('id_proof')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label class="form-label fze main-font font-500">Send Verification <span class="text-danger">*</span></label>
                                                    <div class="form-check">
                                                        <input class="form-check-input shadow-none" type="checkbox" id="evf-send-mail" name="send_via_mail" value="1" {{ old('send_via_mail') ? 'checked' : '' }}>
                                                        <label class="form-check-label fze main-font" for="evf-send-mail">Send by mail (email)</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input shadow-none" type="checkbox" id="evf-send-post" name="send_via_post" value="1" {{ old('send_via_post') ? 'checked' : '' }}>
                                                        <label class="form-check-label fze main-font" for="evf-send-post">Send by post on the above address</label>
                                                    </div>
                                                    @error('send_via_mail')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                    @error('send_via_post')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>

                                            <div id="evf-free-note" class="alert alert-success fze mt-3 mb-0" style="display:none;">
                                                <i class="bi bi-emoji-smile me-2"></i>Government applicants are exempted — no payment is required for this request.
                                            </div>

                                            {{-- Hidden until a paying relationship is chosen: government hides it for good,
                                                 anyone else reveals it. Re-revealed after a validation error when a
                                                 paying relationship was selected. --}}
                                            @php
                                                $oldPayingRelationship = in_array(old('relationship'), \App\Models\EnrollmentVerification::PAYING_RELATIONSHIPS, true);
                                            @endphp
                                            <div id="evf-payment-section" style="display:{{ $oldPayingRelationship ? 'block' : 'none' }};">
                                                <h6 class="main-font fw-bold fze text-uppercase mt-3 mb-2" style="color:{{ brand('primary', '#7a0202') }};">Payment Details</h6>

                                                @if($feeAmount > 0)
                                                <div class="alert fze main-font mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background-color:#f9f0c9; border:1px solid #f1e4b0;">
                                                    <span><i class="bi bi-cash-coin me-2" style="color:{{ brand('primary', '#7a0202') }};"></i>You have to pay the verification amount of</span>
                                                    <span class="fw-bold" style="color:{{ brand('primary', '#7a0202') }}; font-size:1.15rem;">₹{{ number_format($feeAmount, 2) }}</span>
                                                </div>
                                                @else
                                                <div id="evf-fee-not-set" class="alert alert-warning fze mb-3">
                                                    <i class="bi bi-exclamation-triangle me-2"></i>The verification fee is not configured yet, so non-government requests cannot be submitted. Please try again later or contact the office.
                                                </div>
                                                @endif

                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-6">
                                                        <div class="card border-0 shadow-sm h-100 evf-payment-option" id="evf-qr-card" style="cursor:pointer; border:2px solid transparent; transition:0.3s;" onclick="selectVerificationPayment('qr')">
                                                            <div class="card-body text-center py-3">
                                                                <i class="bi bi-qr-code-scan" style="font-size:2.5rem; color:{{ brand('primary', '#7a0202') }};"></i>
                                                                <h6 class="main-font fw-bold mt-2">Scan QR Code</h6>
                                                                <p class="fze text-muted mb-0">Pay via UPI / QR Code</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="card border-0 shadow-sm h-100 evf-payment-option" id="evf-bank-card" style="cursor:pointer; border:2px solid transparent; transition:0.3s;" onclick="selectVerificationPayment('bank')">
                                                            <div class="card-body text-center py-3">
                                                                <i class="bi bi-bank" style="font-size:2.5rem; color:{{ brand('primary', '#7a0202') }};"></i>
                                                                <h6 class="main-font fw-bold mt-2">NEFT / RTGS / Bank Transfer</h6>
                                                                <p class="fze text-muted mb-0">Pay via bank transfer</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="evf-qr-section" style="display:none;">
                                                    <div class="card border-0 shadow-sm mb-3">
                                                        <div class="card-header" style="background-color:#ffcbc8;">
                                                            <h6 class="main-font fw-bold mb-0 fze"><i class="bi bi-qr-code me-2"></i>Scan QR Code to Pay</h6>
                                                        </div>
                                                        <div class="card-body text-center">
                                                            @if($bankDetails && $bankDetails->qr_image)
                                                            <img src="{{ asset('storage/' . $bankDetails->qr_image) }}" alt="QR Code" style="max-height:250px; border:2px solid #ddd; padding:10px; border-radius:12px; cursor:zoom-in;" data-bs-toggle="modal" data-bs-target="#evfQrModal">
                                                            <small class="text-muted fze d-block mt-1"><i class="bi bi-zoom-in me-1"></i>Click QR to enlarge</small>
                                                            @else
                                                            <div class="alert alert-warning fze"><i class="bi bi-exclamation-triangle me-2"></i>QR code not available. Please use NEFT/RTGS option.</div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="evf-bank-section" style="display:none;">
                                                    <div class="card border-0 shadow-sm mb-3">
                                                        <div class="card-header" style="background-color:#ffcbc8;">
                                                            <h6 class="main-font fw-bold mb-0 fze"><i class="bi bi-bank me-2"></i>Bank Transfer Details</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            @if($bankDetails)
                                                            <div class="row g-3 mb-2">
                                                                <div class="col-md-4">
                                                                    <label class="form-label fze main-font font-500 text-muted">Bank Name</label>
                                                                    <p class="fze main-font fw-bold mb-0">{{ $bankDetails->bank_name ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label fze main-font font-500 text-muted">Branch Name</label>
                                                                    <p class="fze main-font fw-bold mb-0">{{ $bankDetails->branch_name ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label fze main-font font-500 text-muted">Account Holder</label>
                                                                    <p class="fze main-font fw-bold mb-0">{{ $bankDetails->holder_name ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label fze main-font font-500 text-muted">Account Number</label>
                                                                    <p class="fze main-font fw-bold mb-0">{{ $bankDetails->account_number ?? 'N/A' }}</p>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label fze main-font font-500 text-muted">IFSC Code</label>
                                                                    <p class="fze main-font fw-bold mb-0">{{ $bankDetails->ifsc_code ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                            @else
                                                            <div class="alert alert-warning fze"><i class="bi bi-exclamation-triangle me-2"></i>Bank details not available. Please use QR Code option.</div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                @if($bankDetails && $bankDetails->qr_image)
                                                <div class="modal fade" id="evfQrModal" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header" style="background-color:#ffcbc8;">
                                                                <h5 class="modal-title main-font fw-bold fze"><i class="bi bi-qr-code me-2"></i>Scan QR Code to Pay</h5>
                                                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body text-center p-4">
                                                                <img src="{{ asset('storage/' . $bankDetails->qr_image) }}" alt="QR Code" style="max-width:100%; max-height:500px; border:2px solid #ddd; padding:15px; border-radius:12px;">
                                                                <p class="fze main-font text-muted mt-3 mb-0"><i class="bi bi-phone me-1"></i>Scan with any UPI app to pay</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif

                                                <div class="row">
                                                    <div class="col-md-6 mb-2">
                                                        <label for="evf-txn-id" class="form-label fze main-font font-500">Transaction ID / UTR Number <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="evf-txn-id" name="payment_transaction_id" placeholder="Enter Transaction ID / UTR Number" value="{{ old('payment_transaction_id') }}">
                                                        @error('payment_transaction_id')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <label for="evf-payment-doc" class="form-label fze main-font font-500">Upload Payment Screenshot / Receipt <span class="text-danger">*</span></label>
                                                        <input type="file" class="form-control shadow-none fze main-font" id="evf-payment-doc" name="payment_document" accept=".png,.jpg,.jpeg,.pdf">
                                                        <small class="text-muted fze main-font small"><i class="bi bi-info-circle me-1"></i>Supported: PNG, JPG, JPEG, PDF | Max size: 1 MB</small>
                                                        @error('payment_document')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                    </div>
                                                </div>
                                                <input type="hidden" name="payment_mode" id="evf-payment-mode" value="{{ old('payment_mode') }}">
                                            </div>

                                            <button type="submit" class="btn btn-outline-success fze shadow-none mt-2 px-4"><i class="bi bi-patch-check me-2"></i>Submit Verification Request</button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    @section('extracss')
    <style>
        #enrollment-verification-portal {
            height: 100%;
            background-color: {{ brand('primary', '#7a0202') }}21;
        }

        #enrollment-verification-portal .col-md-3 .card {
            background-color: #F0FAF9;
        }

        #enrollment-verification-portal .col-md-3 .card .website-logo {
            height: 12vh;
            align-items: center;
        }

        #enrollment-verification-portal .evf-info {
            color: #444;
            line-height: 1.6;
        }

        #enrollment-verification-portal .evf-info li {
            margin-bottom: 4px;
        }

        #enrollment-verification-portal .stepper {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            background-color: transparent;
            padding: 20px;
        }

        #enrollment-verification-portal .step {
            display: flex;
            align-items: start;
            position: relative;
            padding: 20px 0px 20px 10px;
            margin: 0;
            background-color: {{ brand('accent', '#fbd13a') }}2b;
            margin-bottom: 2.5vh;
            width: 100%;
            text-decoration: none;
        }

        #enrollment-verification-portal a.step {
            cursor: pointer;
        }

        #enrollment-verification-portal .circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: {{ brand('primary', '#7a0202') }};
            color: {{ brand('accent', '#FBD13A') }};
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            margin-right: 15px;
        }

        #enrollment-verification-portal .step span {
            font-size: 2vh;
            color: {{ brand('primary', '#7a0202') }};
            font-weight: 600;
        }
    </style>
    @endsection
    @section('extrajs')
    <script>
        var evfFeeAmount = {{ (float) $feeAmount }};
        var evfPayingRelationships = @json(\App\Models\EnrollmentVerification::PAYING_RELATIONSHIPS);
        var evfEmployerRelationships = @json(\App\Models\EnrollmentVerification::EMPLOYER_RELATIONSHIPS);

        function selectVerificationPayment(option) {
            $('.evf-payment-option').css('border', '2px solid transparent');
            if (option === 'qr') {
                $('#evf-qr-card').css('border', '2px solid {{ brand('primary', '#7a0202') }}');
                $('#evf-qr-section').slideDown(200);
                $('#evf-bank-section').slideUp(200);
                $('#evf-payment-mode').val('qr');
            } else if (option === 'bank') {
                $('#evf-bank-card').css('border', '2px solid {{ brand('primary', '#7a0202') }}');
                $('#evf-bank-section').slideDown(200);
                $('#evf-qr-section').slideUp(200);
                $('#evf-payment-mode').val('bank_transfer');
            }
        }

        // The payment block / employer block react to the chosen relationship:
        //  - nothing selected       → both hidden
        //  - government employer    → payment hidden (exempt note), employer shown
        //  - private employer       → payment + employer shown
        //  - anything else          → payment shown, employer hidden
        function toggleVerificationRelationship() {
            var relationship = $('#evf-relationship').val();
            var isGovernment = relationship === 'government_employer';
            var isEmployer = evfEmployerRelationships.indexOf(relationship) !== -1;
            var pays = evfPayingRelationships.indexOf(relationship) !== -1;

            if (isEmployer) {
                $('#evf-employer-section').css('display', 'flex');
            } else {
                $('#evf-employer-section').hide();
            }

            if (pays) {
                $('#evf-free-note').hide();
                $('#evf-payment-section').slideDown(200);
            } else {
                $('#evf-payment-section').slideUp(200);
                $('#evf-payment-mode').val('');
                if (isGovernment && evfFeeAmount > 0) {
                    $('#evf-free-note').slideDown(200);
                } else {
                    $('#evf-free-note').hide();
                }
            }
        }

        $(document).on('change', '#evf-relationship', toggleVerificationRelationship);
        toggleVerificationRelationship();

        // Restore selected payment option after validation errors
        (function() {
            var savedMode = $('#evf-payment-mode').val();
            if (savedMode && $('#evf-payment-section').is(':visible')) {
                selectVerificationPayment(savedMode === 'qr' ? 'qr' : 'bank');
            }
        })();

        // Numeric-only mobile
        $(document).on('input', '#evf-mobile', function() { this.value = this.value.replace(/\D/g, '').slice(0, 10); });

        // ── Enrollment lookup: entering the enrollment number auto-shows the
        //    candidate name (searches old, 22-26 and new students). A wrong
        //    enrollment number leaves the form un-submittable. ──
        var evfLookupTimer = null;
        var evfEnrollmentValid = false;

        function evfLookupEnrollment() {
            var enrollment = $.trim($('#evf-enrollment-no').val());
            var $status = $('#evf-enrollment-status');
            evfEnrollmentValid = false;
            if (!enrollment) {
                $status.html('');
                return;
            }
            $status.html('<span class="text-muted"><span class="spinner-border spinner-border-sm me-1"></span>Searching student...</span>');
            $.get('{{ route("enrollment-verification-student-name") }}', { enrollment_no: enrollment }, function(resp) {
                if (resp.found) {
                    evfEnrollmentValid = true;
                    $('#evf-candidate-name').val(resp.name);
                    $status.html('<span class="text-success"><i class="bi bi-check-circle me-1"></i>' + resp.section + ' — ' + resp.name + '</span>');
                } else {
                    $status.html('<span class="text-danger"><i class="bi bi-exclamation-triangle me-1"></i>No student found with this enrollment number. Please enter a valid enrollment number.</span>');
                }
            }).fail(function(xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No student found with this enrollment number. Please enter a valid enrollment number.';
                $status.html('<span class="text-danger"><i class="bi bi-exclamation-triangle me-1"></i>' + msg + '</span>');
            });
        }

        $(document).on('input', '#evf-enrollment-no', function() {
            evfEnrollmentValid = false;
            clearTimeout(evfLookupTimer);
            evfLookupTimer = setTimeout(evfLookupEnrollment, 500);
        });
        $(document).on('blur', '#evf-enrollment-no', function() {
            clearTimeout(evfLookupTimer);
            evfLookupEnrollment();
        });

        // Validate any enrollment number restored after a validation error.
        if ($.trim($('#evf-enrollment-no').val())) {
            evfLookupEnrollment();
        }

        // Client-side validation before submit
        $('#enrollment-verification-form').on('submit', function(e) {
            // A wrong / unknown enrollment number must not be submittable.
            if (!evfEnrollmentValid) {
                e.preventDefault();
                evfLookupEnrollment();
                alert('Please enter a valid enrollment number. No student was found with the enrollment number you entered.');
                $('#evf-enrollment-no').trigger('focus');
                return false;
            }

            var relationship = $('#evf-relationship').val();
            // ONLY a paying relationship is charged; an unselected relationship
            // is left to the server-side "required" rule.
            var paymentRequired = evfPayingRelationships.indexOf(relationship) !== -1;

            if (paymentRequired && evfFeeAmount <= 0) {
                e.preventDefault();
                alert('The verification fee is not configured yet, so this request cannot be submitted. Please try again later or contact the office.');
                return false;
            }

            if (paymentRequired) {
                var mode = $('#evf-payment-mode').val();
                if (!mode) {
                    e.preventDefault();
                    alert('Please select a payment option (QR Code or Bank Transfer).');
                    return false;
                }
            }

            var mailTicked = $('#evf-send-mail').is(':checked');
            var postTicked = $('#evf-send-post').is(':checked');
            if (!mailTicked && !postTicked) {
                e.preventDefault();
                alert('Please tick how you want the verification — by mail or by post on the above address.');
                return false;
            }
        });
    </script>
    @endsection
</x-DefaultLayout>
