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
                                        <img src="{{ asset('assets/images/logo.png') }}" alt="website-logo" class="website-logo">
                                        <h4 class="text-uppercase fze-1 mt-3 fw-bold main-font">enrollment verification</h4>
                                    </center>
                                    <div class="evf-info mt-4 fze main-font">
                                        <p class="fw-bold mb-2" style="color:#7a0202;"><i class="bi bi-info-circle me-1"></i>How it works</p>
                                        <ol class="ps-3 mb-3">
                                            <li class="mb-1">Fill the form below.</li>
                                            <li class="mb-1">Pay the verification fee (Government applicants are exempt).</li>
                                            <li class="mb-1">Submit — you get a unique reference number.</li>
                                            <li>Wait for admin approval.</li>
                                        </ol>
                                        <p class="fw-bold mb-2" style="color:#7a0202;"><i class="bi bi-file-earmark-check me-1"></i>Documents needed</p>
                                        <ul class="ps-3 mb-0">
                                            <li>Verification document (JPG / JPEG / PNG)</li>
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
                                        <h5 class="main-font fw-bold fze mb-3" style="color:#7a0202;"><i class="bi bi-patch-check me-2"></i>Enrollment Verification Request</h5>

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

                                            <h6 class="main-font fw-bold fze text-uppercase mt-2 mb-2" style="color:#7a0202;">Applicant Details</h6>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label class="form-label fze main-font font-500">Applicant Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Applicant Name" id="evf-applicant-name" name="applicant_name" value="{{ old('applicant_name') }}">
                                                    @error('applicant_name')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label class="form-label fze main-font font-500">Relationship with the Candidate <span class="text-danger">*</span></label>
                                                    <select id="evf-relationship" class="form-select shadow-none fze main-font" name="relationship">
                                                        <option value="">Choose Relationship</option>
                                                        @foreach([
                                                            'self' => 'Self',
                                                            'father_mother' => 'Father / Mother',
                                                            'private_employer' => 'Private Employer',
                                                            'government_employer' => 'Government Employer',
                                                        ] as $relValue => $relLabel)
                                                        <option value="{{ $relValue }}" {{ old('relationship') == $relValue ? 'selected' : '' }}>{{ $relLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('relationship')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label class="form-label fze main-font font-500">Email <span class="text-danger">*</span></label>
                                                    <input type="email" class="form-control shadow-none fze main-font" placeholder="Email Address" id="evf-email" name="email" value="{{ old('email') }}">
                                                    @error('email')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label class="form-label fze main-font font-500">Mobile <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Mobile Number" id="evf-mobile" name="mobile_no" value="{{ old('mobile_no') }}">
                                                    @error('mobile_no')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 mb-2">
                                                    <label class="form-label fze main-font font-500">Address <span class="text-danger">*</span></label>
                                                    <textarea class="form-control shadow-none fze main-font" id="evf-address" name="address" rows="2" placeholder="Full address">{{ old('address') }}</textarea>
                                                    @error('address')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>

                                            <h6 class="main-font fw-bold fze text-uppercase mt-3 mb-2" style="color:#7a0202;">Verification Details</h6>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label class="form-label fze main-font font-500">Name of Candidate Whose Verification Is Sought For <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Candidate Name" id="evf-candidate-name" name="candidate_name" value="{{ old('candidate_name') }}">
                                                    @error('candidate_name')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label class="form-label fze main-font font-500">Verification Required For <span class="text-danger">*</span></label>
                                                    <select id="evf-verification-for" class="form-select shadow-none fze main-font" name="verification_for">
                                                        <option value="">Choose</option>
                                                        @foreach(['education' => 'Education', 'job' => 'Job'] as $vfValue => $vfLabel)
                                                        <option value="{{ $vfValue }}" {{ old('verification_for') == $vfValue ? 'selected' : '' }}>{{ $vfLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('verification_for')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4 pe-1 mb-2">
                                                    <label class="form-label fze main-font font-500">Enrollment No. <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Enrollment No." id="evf-enrollment-no" name="enrollment_no" value="{{ old('enrollment_no') }}">
                                                    @error('enrollment_no')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-4 px-1 mb-2">
                                                    <label class="form-label fze main-font font-500">Marksheet / Degree No. <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Marksheet / Degree No." id="evf-marksheet-no" name="marksheet_degree_no" value="{{ old('marksheet_degree_no') }}">
                                                    @error('marksheet_degree_no')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-4 ps-1 mb-2">
                                                    <label class="form-label fze main-font font-500">Verification Document <span class="text-danger">*</span></label>
                                                    <input type="file" class="form-control shadow-none fze main-font" id="evf-verification-doc" name="verification_document" accept=".jpg,.jpeg,.png">
                                                    <small class="text-muted fze main-font small"><i class="bi bi-info-circle me-1"></i>Supported: JPG, JPEG, PNG | Max size: 1 MB</small>
                                                    @error('verification_document')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label class="form-label fze main-font font-500">ID Proof of Applicant <span class="text-danger">*</span></label>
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

                                            {{-- Hidden until a relationship is chosen: government hides it for good,
                                                 self / father-mother / private-employer reveal it. Re-revealed
                                                 after a validation error when a paying relationship was selected. --}}
                                            @php
                                                $oldPayingRelationship = in_array(old('relationship'), ['self', 'father_mother', 'private_employer'], true);
                                            @endphp
                                            <div id="evf-payment-section" style="display:{{ $oldPayingRelationship ? 'block' : 'none' }};">
                                                <h6 class="main-font fw-bold fze text-uppercase mt-3 mb-2" style="color:#7a0202;">Payment Details</h6>

                                                @if($feeAmount > 0)
                                                <div class="alert fze main-font mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background-color:#f9f0c9; border:1px solid #f1e4b0;">
                                                    <span><i class="bi bi-cash-coin me-2" style="color:#7a0202;"></i>You have to pay the verification amount of</span>
                                                    <span class="fw-bold" style="color:#7a0202; font-size:1.15rem;">₹{{ number_format($feeAmount, 2) }}</span>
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
                                                                <i class="bi bi-qr-code-scan" style="font-size:2.5rem; color:#7a0202;"></i>
                                                                <h6 class="main-font fw-bold mt-2">Scan QR Code</h6>
                                                                <p class="fze text-muted mb-0">Pay via UPI / QR Code</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="card border-0 shadow-sm h-100 evf-payment-option" id="evf-bank-card" style="cursor:pointer; border:2px solid transparent; transition:0.3s;" onclick="selectVerificationPayment('bank')">
                                                            <div class="card-body text-center py-3">
                                                                <i class="bi bi-bank" style="font-size:2.5rem; color:#7a0202;"></i>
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
                                                        <label class="form-label fze main-font font-500">Transaction ID / UTR Number <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="evf-txn-id" name="payment_transaction_id" placeholder="Enter Transaction ID / UTR Number" value="{{ old('payment_transaction_id') }}">
                                                        @error('payment_transaction_id')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <label class="form-label fze main-font font-500">Upload Payment Screenshot / Receipt <span class="text-danger">*</span></label>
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
            background-color: #7a020221;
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
    </style>
    @endsection
    @section('extrajs')
    <script>
        var evfFeeAmount = {{ (float) $feeAmount }};

        function selectVerificationPayment(option) {
            $('.evf-payment-option').css('border', '2px solid transparent');
            if (option === 'qr') {
                $('#evf-qr-card').css('border', '2px solid #7a0202');
                $('#evf-qr-section').slideDown(200);
                $('#evf-bank-section').slideUp(200);
                $('#evf-payment-mode').val('qr');
            } else if (option === 'bank') {
                $('#evf-bank-card').css('border', '2px solid #7a0202');
                $('#evf-bank-section').slideDown(200);
                $('#evf-qr-section').slideUp(200);
                $('#evf-payment-mode').val('bank_transfer');
            }
        }

        // The payment block appears only once a relationship is chosen:
        //  - nothing selected      → hidden
        //  - government employer   → hidden, with the "exempt" note
        //  - anything else         → shown (and payment is mandatory)
        function toggleVerificationPayment() {
            var relationship = $('#evf-relationship').val();
            var isGovernment = relationship === 'government_employer';
            var pays = ['self', 'father_mother', 'private_employer'].indexOf(relationship) !== -1;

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

        $(document).on('change', '#evf-relationship', toggleVerificationPayment);
        toggleVerificationPayment();

        // Restore selected payment option after validation errors
        (function() {
            var savedMode = $('#evf-payment-mode').val();
            if (savedMode && $('#evf-payment-section').is(':visible')) {
                selectVerificationPayment(savedMode === 'qr' ? 'qr' : 'bank');
            }
        })();

        // Numeric-only mobile
        $(document).on('input', '#evf-mobile', function() { this.value = this.value.replace(/\D/g, '').slice(0, 10); });

        // Client-side validation before submit
        $('#enrollment-verification-form').on('submit', function(e) {
            var relationship = $('#evf-relationship').val();
            // ONLY a paying relationship is charged; an unselected relationship
            // is left to the server-side "required" rule.
            var paymentRequired = ['self', 'father_mother', 'private_employer'].indexOf(relationship) !== -1;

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
