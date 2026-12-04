<x-online-admission pgheading="Online Admission - Payment Details" :paymentSubmitted="!empty($paymentDone)">
    @if(session('success'))
    <div class="alert alert-success fze alert-dismissible fade show" role="alert">
        <strong>{{ session('success') }}</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
        <strong>{{ session('error') }}</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(!$application)
    <div class="alert alert-warning fze text-center py-5">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Please complete personal and academic details first.</strong>
        <br><a href="{{ route('online-application') }}" class="btn btn-outline-success mt-3 fze">Start Application</a>
    </div>
    @elseif(!empty($paymentDone))
    <div class="text-center py-4">
        <div class="card border-0 shadow-sm mx-auto" style="max-width:500px;">
            <div class="card-body p-4">
                <i class="bi bi-check-circle-fill text-success" style="font-size:4rem;"></i>
                <h4 class="main-font fw-bold mt-3">Payment Details Submitted!</h4>
                <p class="fze main-font text-muted">Your payment details have been submitted successfully. Please wait for admin approval.</p>
                <div class="card border-0 shadow-sm mt-3" style="background-color:#f8f9fa;">
                    <div class="card-body text-start">
                        <p class="fze main-font mb-1"><strong>Application No:</strong> {{ $application->online_applicant_applicstion_no }}</p>
                        <p class="fze main-font mb-1"><strong>Payment Mode:</strong> {{ $application->payment_mode === 'online' ? 'Online (Razorpay) — payment confirmed' : ucfirst($application->payment_mode) }}</p>
                        @if($application->payment_transaction_id)
                        <p class="fze main-font mb-1"><strong>Transaction ID:</strong> {{ $application->payment_transaction_id }}</p>
                        @endif
                        @if($application->payment_amount)
                        <p class="fze main-font mb-1"><strong>Amount:</strong> &#8377;{{ number_format($application->payment_amount, 2) }}</p>
                        @endif
                        <p class="fze main-font mb-0"><strong>Status:</strong> <span class="badge bg-warning text-dark">Pending Approval</span></p>
                    </div>
                </div>
                <a href="{{ route('online-application-status-check') }}" class="btn web-btn-2 mt-3 px-4 fze">Check Status</a>
            </div>
        </div>
    </div>
    @else
    <div class="mb-3">
        <div class="alert alert-info fze mb-3">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Application No:</strong> {{ $application->online_applicant_applicstion_no }} |
            <strong>Course:</strong> {{ $application->online_applicant_chcourse }}
        </div>

        {{-- Payment Amount Display --}}
        @if($courseDetails)
        @php
            $admissionFees = (float) ($courseDetails->academic_admission_fees ?? 0);
            $registrationFees = (float) ($courseDetails->academic_registration_fees ?? 0);
            $semyearlyFees = (float) ($courseDetails->academic_semoryearly_fees ?? 0);
            $totalFees = (float) ($courseDetails->academic_total_fees ?? 0);
            $firstDeposit = $admissionFees + $registrationFees;
            $remainingFees = $totalFees - $firstDeposit;
            $isFullPayment = (bool) ($departmentFullPayment ?? false);
        @endphp
        @if($isFullPayment)
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100" style="background-color:#e8f5e9;">
                    <div class="card-body text-center py-3">
                        <p class="fze main-font mb-1" style="color:#2e7d32;"><i class="bi bi-cash-coin me-1"></i>Full Payment (Pay Now)</p>
                        <h4 class="main-font fw-bold" style="color:#2e7d32;">₹{{ number_format($totalFees, 2) }}</h4>
                        <small class="fze main-font text-muted">Full course fee — pay everything now</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100" style="background-color:#e3f2fd;">
                    <div class="card-body text-center py-3">
                        <p class="fze main-font mb-1" style="color:#1565c0;">Payment Breakdown</p>
                        <small class="fze main-font d-block">Admission Fee: ₹{{ number_format($admissionFees, 2) }}</small>
                        <small class="fze main-font d-block">Registration Fee: ₹{{ number_format($registrationFees, 2) }}</small>
                        <small class="fze main-font d-block">Tuition / Semester Fee: ₹{{ number_format($remainingFees > 0 ? $remainingFees : 0, 2) }}</small>
                        <small class="fze main-font d-block fw-bold mt-1">Nothing will be collected after approval.</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="alert alert-warning fze mb-3">
            <i class="bi bi-exclamation-circle me-2"></i>
            <strong>Full Payment Department:</strong> This department requires the <strong>full course fee of ₹{{ number_format($totalFees, 2) }}</strong> to be paid now along with the admission submission. No remaining fees will be collected after admin approval.
        </div>
        @else
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100" style="background-color:#e8f5e9;">
                    <div class="card-body text-center py-3">
                        <p class="fze main-font mb-1" style="color:#2e7d32;">First Time Deposit</p>
                        <h4 class="main-font fw-bold" style="color:#2e7d32;">₹{{ number_format($firstDeposit, 2) }}</h4>
                        <small class="fze main-font text-muted">Admission + Registration</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100" style="background-color:#fff3e0;">
                    <div class="card-body text-center py-3">
                        <p class="fze main-font mb-1" style="color:#e65100;">Remaining Fees</p>
                        <h4 class="main-font fw-bold" style="color:#e65100;">₹{{ number_format($remainingFees > 0 ? $remainingFees : 0, 2) }}</h4>
                        <small class="fze main-font text-muted">Pay after approval</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100" style="background-color:#e3f2fd;">
                    <div class="card-body text-center py-3">
                        <p class="fze main-font mb-1" style="color:#1565c0;">Total Course Fees</p>
                        <h4 class="main-font fw-bold" style="color:#1565c0;">₹{{ number_format($totalFees, 2) }}</h4>
                        <small class="fze main-font text-muted">Full course fees</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="alert alert-info fze mb-3">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Please pay ₹{{ number_format($firstDeposit, 2) }} now</strong> (Admission Fee ₹{{ number_format($admissionFees, 2) }} + Registration Fee ₹{{ number_format($registrationFees, 2) }}). Remaining semester fees of <strong>₹{{ number_format($remainingFees > 0 ? $remainingFees : 0, 2) }}</strong> will be collected after admin approval.
        </div>
        @endif
        @endif

        {{-- Razorpay (only when the admin has connected it): instant, no receipt upload. --}}
        @php $rzpDue = $application ? \App\Http\Controllers\StudentSupportController::amountDue($application) : null; @endphp
        @if($rzpDue && $rzpDue >= 1)
            <x-razorpay-pay purpose="admission" :fee="$rzpDue" />
            @if(\App\Support\Razorpay::enabled())<p class="fze text-muted mb-2">Or pay yourself by QR / bank transfer and upload the receipt:</p>@endif
        @endif

        {{-- Two Payment Options --}}
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 payment-option-card" id="qr-option-card" style="cursor:pointer; border:2px solid transparent; transition:0.3s;" onclick="selectPaymentOption('qr')">
                    <div class="card-body text-center py-4">
                        <i class="bi bi-qr-code-scan" style="font-size:3rem; color:{{ brand('primary', '#7a0202') }};"></i>
                        <h5 class="main-font fw-bold mt-2">Scan QR Code</h5>
                        <p class="fze text-muted mb-0">Pay via UPI / QR Code</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 payment-option-card" id="bank-option-card" style="cursor:pointer; border:2px solid transparent; transition:0.3s;" onclick="selectPaymentOption('bank')">
                    <div class="card-body text-center py-4">
                        <i class="bi bi-bank" style="font-size:3rem; color:{{ brand('primary', '#7a0202') }};"></i>
                        <h5 class="main-font fw-bold mt-2">NEFT / RTGS / Bank Transfer</h5>
                        <p class="fze text-muted mb-0">Pay via bank transfer</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="payment-result"></div>

        <form id="online-payment-form" action="{{ route('submit-online-payment') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="application_no" value="{{ $application->online_applicant_applicstion_no }}">
            <input type="hidden" name="payment_mode" id="payment-mode-hidden" value="">

            {{-- Shown with either option: the printed form's payment row (date and bank). --}}
            <div id="payment-common-fields" class="row g-2 mb-3" style="display:none;">
                <div class="col-md-6">
                    <label for="payment-date" class="form-label fze main-font font-500">Date of Payment <span class="text-danger">*</span></label>
                    <input type="date" class="form-control shadow-none fze main-font" id="payment-date" name="payment_date" value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}">
                </div>
                <div class="col-md-6">
                    <label for="payment-bank" class="form-label fze main-font font-500">Paid from Bank / UPI App</label>
                    <input type="text" maxlength="255" class="form-control shadow-none fze main-font" id="payment-bank" name="payment_bank" placeholder="e.g. SBI, Dumdum / PhonePe">
                </div>
            </div>

            {{-- QR Code Section --}}
            <div id="qr-payment-section" style="display:none;">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header" style="background-color:#ffcbc8;">
                        <h6 class="main-font fw-bold mb-0 fze"><i class="bi bi-qr-code me-2"></i>Scan QR Code to Pay</h6>
                    </div>
                    <div class="card-body text-center">
                        @if($bankDetails && $bankDetails->qr_image)
                        <div class="mb-3 text-center">
                            <img src="{{ asset('storage/' . $bankDetails->qr_image) }}" alt="QR Code" id="online-admission-qr-img" style="max-height:250px; border:2px solid #ddd; padding:10px; border-radius:12px; cursor:zoom-in;" data-bs-toggle="modal" data-bs-target="#onlineAdmissionQrModal">
                            <small class="text-muted fze"><i class="bi bi-zoom-in me-1"></i>Click QR to enlarge</small>
                        </div>
                        @else
                        <div class="alert alert-warning fze">
                            <i class="bi bi-exclamation-triangle me-2"></i>QR code not available. Please use NEFT/RTGS option.
                        </div>
                        @endif

                        {{-- QR Code Enlarge Modal --}}
                        <div class="modal fade" id="onlineAdmissionQrModal" tabindex="-1" aria-hidden="true">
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

                        <div class="mb-3">
                            <label for="qr-screenshot" class="form-label fze main-font font-500">Upload Payment Screenshot <span class="text-danger">*</span></label>
                            <input type="file" class="form-control shadow-none fze main-font" id="qr-screenshot" name="payment_document" accept=".png,.jpg,.jpeg,.pdf">
                            <small class="text-muted fze">PNG, JPG, JPEG, PDF — Max 2 MB</small>
                        </div>
                        <button type="submit" class="btn web-btn-2 px-4 py-2 fze" id="qr-submit-btn"><i class="bi bi-upload me-2"></i>Submit Payment</button>
                    </div>
                </div>
            </div>

            {{-- Bank Transfer Section --}}
            <div id="bank-payment-section" style="display:none;">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header" style="background-color:#ffcbc8;">
                        <h6 class="main-font fw-bold mb-0 fze"><i class="bi bi-bank me-2"></i>Bank Transfer Details</h6>
                    </div>
                    <div class="card-body">
                        @if($bankDetails)
                        <div class="row g-3 mb-3">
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
                        <div class="alert alert-warning fze">
                            <i class="bi bi-exclamation-triangle me-2"></i>Bank details not available. Please use QR Code option.
                        </div>
                        @endif

                        <hr>

                        <div class="mb-3">
                            <label for="bank-transaction-id" class="form-label fze main-font font-500">Transaction ID / UTR Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control shadow-none fze main-font" id="bank-transaction-id" name="payment_transaction_id" placeholder="Enter Transaction ID / UTR Number">
                        </div>

                        <div class="mb-3">
                            <label for="bank-receipt" class="form-label fze main-font font-500">Upload Payment Receipt <span class="text-danger">*</span></label>
                            <input type="file" class="form-control shadow-none fze main-font" id="bank-receipt" name="payment_document_bank" accept=".png,.jpg,.jpeg,.pdf">
                            <small class="text-muted fze">PNG, JPG, JPEG, PDF — Max 2 MB</small>
                        </div>

                        <button type="submit" class="btn web-btn-2 px-4 py-2 fze" id="bank-submit-btn"><i class="bi bi-upload me-2"></i>Submit Payment</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    @endif

    @section('page-js')
    <script>
        var appNo = '{{ $application ? $application->online_applicant_applicstion_no : '' }}';

        function selectPaymentOption(option) {
            $('.payment-option-card').css('border', '2px solid transparent');
            $('#qr-payment-section, #bank-payment-section').hide();
            $('#payment-mode-hidden').val('');
            $('#payment-common-fields').show();

            if (option === 'qr') {
                $('#qr-option-card').css('border', '2px solid {{ brand('primary', '#7a0202') }}');
                $('#qr-payment-section').slideDown(300);
                $('#payment-mode-hidden').val('qr');
            } else if (option === 'bank') {
                $('#bank-option-card').css('border', '2px solid {{ brand('primary', '#7a0202') }}');
                $('#bank-payment-section').slideDown(300);
                $('#payment-mode-hidden').val('bank_transfer');
            }
        }

        $(document).ready(function() {
            $('#online-payment-form').on('submit', function(e) {
                e.preventDefault();

                var mode = $('#payment-mode-hidden').val();
                if (!mode) {
                    $('#payment-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>Please select a payment option first.</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                    return;
                }

                if (mode === 'qr') {
                    var file = $('#qr-screenshot')[0].files[0];
                    if (!file) {
                        $('#payment-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>Please upload payment screenshot.</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        return;
                    }
                    if (file.size > 2 * 1024 * 1024) {
                        $('#payment-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>File size must not exceed 2 MB.</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        return;
                    }
                }

                if (mode === 'bank_transfer') {
                    var txId = $('#bank-transaction-id').val().trim();
                    var receipt = $('#bank-receipt')[0].files[0];
                    if (!txId) {
                        $('#payment-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>Please enter Transaction ID / UTR Number.</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        return;
                    }
                    if (!receipt) {
                        $('#payment-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>Please upload payment receipt.</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        return;
                    }
                    if (receipt.size > 2 * 1024 * 1024) {
                        $('#payment-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>File size must not exceed 2 MB.</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        return;
                    }
                }

                var formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('application_no', '{{ $application->online_applicant_applicstion_no }}');
                formData.append('payment_mode', mode);
                formData.append('payment_date', $('#payment-date').val());
                formData.append('payment_bank', $('#payment-bank').val().trim());
                if (mode === 'qr') {
                    formData.append('payment_document', $('#qr-screenshot')[0].files[0]);
                } else {
                    formData.append('payment_transaction_id', $('#bank-transaction-id').val().trim());
                    formData.append('payment_document', $('#bank-receipt')[0].files[0]);
                }
                var btn = mode === 'qr' ? $('#qr-submit-btn') : $('#bank-submit-btn');
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Submitting...');

                $.ajax({
                    url: '{{ route("submit-online-payment") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        // Hide payment options and form, show success card
                        $('#qr-option-card, #bank-option-card').hide();
                        $('#qr-payment-section, #bank-payment-section').hide();
                        $('#online-payment-form').hide();

                        var modeLabel = mode === 'qr' ? 'QR Code' : 'Bank Transfer';
                        var txHtml = '';
                        if (mode === 'bank_transfer' && $('#bank-transaction-id').val()) {
                            txHtml = '<p class="fze main-font mb-1"><strong>Transaction ID:</strong> ' + $('#bank-transaction-id').val() + '</p>';
                        }

                        $('#payment-result').html(
                            '<div class="text-center py-4">' +
                            '<div class="card border-0 shadow-sm mx-auto" style="max-width:500px;">' +
                            '<div class="card-body p-4">' +
                            '<i class="bi bi-check-circle-fill text-success" style="font-size:4rem;"></i>' +
                            '<h4 class="main-font fw-bold mt-3">Payment Details Submitted!</h4>' +
                            '<p class="fze main-font text-muted">Your payment details have been submitted successfully. Please wait for admin approval.</p>' +
                            '<div class="card border-0 shadow-sm mt-3" style="background-color:#f8f9fa;">' +
                            '<div class="card-body text-start">' +
                            '<p class="fze main-font mb-1"><strong>Application No:</strong> ' + appNo + '</p>' +
                            '<p class="fze main-font mb-1"><strong>Payment Mode:</strong> ' + modeLabel + '</p>' +
                            txHtml +
                            '<p class="fze main-font mb-0"><strong>Status:</strong> <span class="badge bg-warning text-dark">Pending Approval</span></p>' +
                            '</div></div>' +
                            '<a href="{{ route("online-application-status-check") }}" class="btn web-btn-2 mt-3 px-4 fze">Check Status</a>' +
                            '</div></div></div>'
                        );
                    },
                    error: function(xhr) {
                        var msg = 'Something went wrong. Please try again.';
                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.errors) {
                                var errs = [];
                                Object.keys(xhr.responseJSON.errors).forEach(function(k) {
                                    errs.push(xhr.responseJSON.errors[k].join(' '));
                                });
                                msg = errs.join(' ');
                            } else if (xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                        }
                        $('#payment-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong><i class="bi bi-exclamation-triangle me-2"></i>' + msg + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        btn.prop('disabled', false).html('<i class="bi bi-upload me-2"></i>Submit Payment');
                    }
                });
            });
        });
    </script>
    @endsection
</x-online-admission>
