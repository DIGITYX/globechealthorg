<x-DefaultLayout subheading="Pledge">
    <main id="pledge-portal">
        <section class="portal-form h-100 p-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row h-100">
                        <div class="col-md-3 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">
                                    <center>
                                        <img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="website-logo" class="website-logo">
                                        <h4 class="text-uppercase fze-1 mt-3 fw-bold main-font">pledge</h4>
                                    </center>
                                    <div class="stepper mt-3">
                                        <a href="{{ route('pledge') }}" class="step rounded-2">
                                            <div class="circle">1</div>
                                            <span class="main-font text-capitalize">Pledge Form</span>
                                        </a>
                                        <a href="{{ route('pledge-download-page') }}" class="step rounded-2">
                                            <div class="circle">2</div>
                                            <span class="main-font text-capitalize">Download Certificate</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">

                                    {{-- ────────── SECTION 1: PLEDGE FORM ────────── --}}
                                    <div id="pledge-form-section">
                                        <h5 class="main-font fw-bold fze mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-hand-thumbs-up me-2"></i>Take a Pledge</h5>

                                        @if(session('pledge_success'))
                                        <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                            <strong><i class="bi bi-check-circle me-2"></i>{{ session('pledge_success') }}</strong>
                                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                        @endif
                                        @if(session('pledge_error'))
                                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                            <strong><i class="bi bi-exclamation-triangle me-2"></i>{{ session('pledge_error') }}</strong>
                                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                        @endif
                                        @if($errors->any())
                                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                            <strong><i class="bi bi-exclamation-triangle me-2"></i>Please fix the highlighted errors below.</strong>
                                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                        @endif

                                        <form id="pledge-form" action="{{ route('pledge-submit') }}" method="POST" enctype="multipart/form-data">
                                            @csrf

                                            <h6 class="main-font fw-bold fze text-uppercase mt-2 mb-2" style="color:{{ brand('primary', '#7a0202') }};">Personal Details</h6>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label for="pledge-name" class="form-label fze main-font font-500">Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Name" id="pledge-name" name="name" value="{{ old('name') }}">
                                                    @error('name')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label for="pledge-profile" class="form-label fze main-font font-500">Profile Picture <span class="text-danger">*</span></label>
                                                    <input type="file" class="form-control shadow-none fze main-font" id="pledge-profile" name="profile_picture" accept=".jpg,.jpeg,.png">
                                                    <small class="text-muted fze main-font small"><i class="bi bi-info-circle me-1"></i>Supported: JPG, JPEG, PNG | Max size: 100 KB</small>
                                                    @error('profile_picture')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label for="pledge-father-name" class="form-label fze main-font font-500">Father's Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Father's Name" id="pledge-father-name" name="father_name" value="{{ old('father_name') }}">
                                                    @error('father_name')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label for="pledge-mother-name" class="form-label fze main-font font-500">Mother's Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Mother's Name" id="pledge-mother-name" name="mother_name" value="{{ old('mother_name') }}">
                                                    @error('mother_name')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label for="pledge-mobile" class="form-label fze main-font font-500">Mobile Number <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Mobile Number" id="pledge-mobile" name="mobile_no" value="{{ old('mobile_no') }}">
                                                    <small class="text-muted fze main-font small"><i class="bi bi-info-circle me-1"></i>Your certificate will be downloaded with this number.</small>
                                                    @error('mobile_no')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label for="pledge-email" class="form-label fze main-font font-500">Email Address</label>
                                                    <input type="email" class="form-control shadow-none fze main-font" placeholder="Email Address" id="pledge-email" name="email" value="{{ old('email') }}">
                                                    @error('email')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label for="pledge-nationality" class="form-label fze main-font font-500">Nationality <span class="text-danger">*</span></label>
                                                    <select aria-label="Nationality" id="pledge-nationality" class="form-select shadow-none fze main-font" name="nationality">
                                                        <option value="">Choose Nationality</option>
                                                        @foreach(['India', 'Bangladesh', 'Nepal', 'Others'] as $nat)
                                                        <option value="{{ $nat }}" {{ old('nationality') == $nat ? 'selected' : '' }}>{{ $nat }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('nationality')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label for="pledge-dob" class="form-label fze main-font font-500">DOB <span class="text-danger">*</span></label>
                                                    <input type="date" class="form-control shadow-none fze main-font" id="pledge-dob" name="dob" value="{{ old('dob') }}">
                                                    @error('dob')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label for="pledge-village" class="form-label fze main-font font-500">Village <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Village" id="pledge-village" name="village" value="{{ old('village') }}">
                                                    @error('village')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label for="pledge-post" class="form-label fze main-font font-500">Post <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Post" id="pledge-post" name="post" value="{{ old('post') }}">
                                                    @error('post')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-3 pe-1 mb-2">
                                                    <label for="pledge-city" class="form-label fze main-font font-500">City <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="City" id="pledge-city" name="city" value="{{ old('city') }}">
                                                    @error('city')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-3 px-1 mb-2">
                                                    <label for="pledge-district" class="form-label fze main-font font-500">District <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="District" id="pledge-district" name="district" value="{{ old('district') }}">
                                                    @error('district')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-3 px-1 mb-2">
                                                    <label for="pledge-pin" class="form-label fze main-font font-500">Pin <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Pin" id="pledge-pin" name="pin" value="{{ old('pin') }}">
                                                    @error('pin')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-3 ps-1 mb-2">
                                                    <label for="pledge-state" class="form-label fze main-font font-500">State <span class="text-danger">*</span></label>
                                                    <select aria-label="State" class="form-select shadow-none fze main-font" id="pledge-state" name="state">
                                                        <option value="">Choose State</option>
                                                        @foreach(['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal'] as $st)
                                                        <option value="{{ $st }}" {{ old('state') == $st ? 'selected' : '' }}>{{ $st }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('state')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label for="pledge-qualification" class="form-label fze main-font font-500">Professional Qualification <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Professional Qualification" id="pledge-qualification" name="professional_qualification" value="{{ old('professional_qualification') }}">
                                                    @error('professional_qualification')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label for="pledge-field" class="form-label fze main-font font-500">Pledge Field <span class="text-danger">*</span></label>
                                                    <select aria-label="Field" id="pledge-field" class="form-select shadow-none fze main-font" name="pledge_field">
                                                        <option value="">Choose Field</option>
                                                        @foreach(['Healthcare', 'Nursing', 'Paramedical', 'Allied Health Sciences', 'Community Health', 'Others'] as $field)
                                                        <option value="{{ $field }}" {{ old('pledge_field') == $field ? 'selected' : '' }}>{{ $field }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('pledge_field')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-2">
                                                    <label for="pledge-gender" class="form-label fze main-font font-500">Gender <span class="text-danger">*</span></label>
                                                    <select aria-label="Gender" id="pledge-gender" class="form-select shadow-none fze main-font" name="gender">
                                                        <option value="">Choose Gender</option>
                                                        @foreach(['Male', 'Female', 'Others'] as $g)
                                                        <option value="{{ $g }}" {{ old('gender') == $g ? 'selected' : '' }}>{{ $g }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('gender')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-2">
                                                    <label for="pledge-religion" class="form-label fze main-font font-500">Religion <span class="text-danger">*</span></label>
                                                    <select aria-label="Religion" id="pledge-religion" class="form-select shadow-none fze main-font" name="religion">
                                                        <option value="">Choose Religion</option>
                                                        @foreach(['Hindu', 'Muslim', 'Christan', 'Sikh', 'Jain', 'Buddhist', 'Parsi', 'Jews', 'Others'] as $rel)
                                                        <option value="{{ $rel }}" {{ old('religion') == $rel ? 'selected' : '' }}>{{ $rel }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('religion')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>

                                            <h6 class="main-font fw-bold fze text-uppercase mt-3 mb-2" style="color:{{ brand('primary', '#7a0202') }};">Payment Details</h6>
                                            @if($pledgeAmount > 0)
                                            <div class="alert fze main-font mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background-color:#f9f0c9; border:1px solid #f1e4b0;">
                                                <span><i class="bi bi-cash-coin me-2" style="color:{{ brand('primary', '#7a0202') }};"></i>You have to pay the pledge amount of</span>
                                                <span class="fw-bold" style="color:{{ brand('primary', '#7a0202') }}; font-size:1.15rem;">₹{{ number_format($pledgeAmount, 2) }}</span>
                                            </div>
                                            @endif
                                            <div class="row g-3 mb-3">
                                                <div class="col-md-6">
                                                    <div class="card border-0 shadow-sm h-100 pledge-payment-option" id="pledge-qr-card" style="cursor:pointer; border:2px solid transparent; transition:0.3s;" onclick="selectPledgePayment('qr')">
                                                        <div class="card-body text-center py-3">
                                                            <i class="bi bi-qr-code-scan" style="font-size:2.5rem; color:{{ brand('primary', '#7a0202') }};"></i>
                                                            <h6 class="main-font fw-bold mt-2">Scan QR Code</h6>
                                                            <p class="fze text-muted mb-0">Pay via UPI / QR Code</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="card border-0 shadow-sm h-100 pledge-payment-option" id="pledge-bank-card" style="cursor:pointer; border:2px solid transparent; transition:0.3s;" onclick="selectPledgePayment('bank')">
                                                        <div class="card-body text-center py-3">
                                                            <i class="bi bi-bank" style="font-size:2.5rem; color:{{ brand('primary', '#7a0202') }};"></i>
                                                            <h6 class="main-font fw-bold mt-2">NEFT / RTGS / Bank Transfer</h6>
                                                            <p class="fze text-muted mb-0">Pay via bank transfer</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="pledge-qr-section" style="display:none;">
                                                <div class="card border-0 shadow-sm mb-3">
                                                    <div class="card-header" style="background-color:#ffcbc8;">
                                                        <h6 class="main-font fw-bold mb-0 fze"><i class="bi bi-qr-code me-2"></i>Scan QR Code to Pay</h6>
                                                    </div>
                                                    <div class="card-body text-center">
                                                        @if($bankDetails && $bankDetails->qr_image)
                                                        <img src="{{ asset('storage/' . $bankDetails->qr_image) }}" alt="QR Code" style="max-height:250px; border:2px solid #ddd; padding:10px; border-radius:12px; cursor:zoom-in;" data-bs-toggle="modal" data-bs-target="#pledgeQrModal">
                                                        <small class="text-muted fze d-block mt-1"><i class="bi bi-zoom-in me-1"></i>Click QR to enlarge</small>
                                                        @else
                                                        <div class="alert alert-warning fze"><i class="bi bi-exclamation-triangle me-2"></i>QR code not available. Please use NEFT/RTGS option.</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="pledge-bank-section" style="display:none;">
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

                                            {{-- QR enlarge modal --}}
                                            @if($bankDetails && $bankDetails->qr_image)
                                            <div class="modal fade" id="pledgeQrModal" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header" style="background-color:#ffcbc8;">
                                                            <h5 class="modal-title main-font fw-bold fze"><i class="bi bi-qr-code me-2"></i>Scan QR Code to Pay</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                                                    <label for="pledge-txn-id" class="form-label fze main-font font-500">Transaction ID / UTR Number <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" id="pledge-txn-id" name="payment_transaction_id" placeholder="Enter Transaction ID / UTR Number" value="{{ old('payment_transaction_id') }}">
                                                    @error('payment_transaction_id')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label for="pledge-payment-doc" class="form-label fze main-font font-500">Upload Payment Screenshot / Receipt <span class="text-danger">*</span></label>
                                                    <input type="file" class="form-control shadow-none fze main-font" id="pledge-payment-doc" name="payment_document" accept=".png,.jpg,.jpeg,.pdf">
                                                    <small class="text-muted fze main-font small"><i class="bi bi-info-circle me-1"></i>Supported: PNG, JPG, JPEG, PDF | Max size: 100 KB</small>
                                                    @error('payment_document')<p class="text-danger fst-italic fze">{{ $message }}</p>@enderror
                                                </div>
                                            </div>
                                            <input type="hidden" name="payment_mode" id="pledge-payment-mode" value="{{ old('payment_mode') }}">

                                            <button type="submit" class="btn btn-outline-success fze shadow-none mt-2 px-4"><i class="bi bi-hand-thumbs-up me-2"></i>Submit Pledge</button>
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
        #pledge-portal {
            height: 100%;
            background-color: {{ brand('primary', '#7a0202') }}21;
        }

        #pledge-portal .col-md-3 .card {
            background-color: #F0FAF9;
        }

        #pledge-portal .col-md-3 .card .website-logo {
            height: 12vh;
            align-items: center;
        }

        #pledge-portal .stepper {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            background-color: transparent;
            padding: 20px;
        }

        #pledge-portal .step {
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

        #pledge-portal a.step {
            cursor: pointer;
        }

        #pledge-portal .circle {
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

        #pledge-portal .step span {
            font-size: 2vh;
            color: {{ brand('primary', '#7a0202') }};
            font-weight: 600;
        }
    </style>
    @endsection
    @section('extrajs')
    <script>
        function selectPledgePayment(option) {
            $('.pledge-payment-option').css('border', '2px solid transparent');
            if (option === 'qr') {
                $('#pledge-qr-card').css('border', '2px solid {{ brand('primary', '#7a0202') }}');
                $('#pledge-qr-section').slideDown(200);
                $('#pledge-bank-section').slideUp(200);
                $('#pledge-payment-mode').val('qr');
            } else if (option === 'bank') {
                $('#pledge-bank-card').css('border', '2px solid {{ brand('primary', '#7a0202') }}');
                $('#pledge-bank-section').slideDown(200);
                $('#pledge-qr-section').slideUp(200);
                $('#pledge-payment-mode').val('bank_transfer');
            }
        }

        // Restore selected payment option after validation errors
        (function() {
            var savedMode = $('#pledge-payment-mode').val();
            if (savedMode) selectPledgePayment(savedMode === 'qr' ? 'qr' : 'bank');
        })();

        // Numeric-only mobile & pin
        $(document).on('input', '#pledge-mobile', function() { this.value = this.value.replace(/\D/g, '').slice(0, 10); });
        $(document).on('input', '#pledge-pin', function() { this.value = this.value.replace(/\D/g, '').slice(0, 6); });

        // Client-side payment validation before submit
        $('#pledge-form').on('submit', function(e) {
            var mode = $('#pledge-payment-mode').val();
            if (!mode) {
                e.preventDefault();
                alert('Please select a payment option (QR Code or Bank Transfer).');
                return false;
            }
        });
    </script>
    @endsection
</x-DefaultLayout>
