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

                                    {{-- ────────── DOWNLOAD CERTIFICATE ────────── --}}
                                    <div id="pledge-download-section">
                                        <h5 class="main-font fw-bold fze mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-patch-check me-2"></i>Download Pledge Certificate</h5>

                                        @if(session('pledge_error'))
                                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                            <strong><i class="bi bi-exclamation-triangle me-2"></i>{{ session('pledge_error') }}</strong>
                                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                        @endif

                                        <div class="card border-0 shadow-sm mb-3" style="background-color: #f9f0c9;">
                                            <div class="card-body">
                                                <p class="fze main-font mb-2"><i class="bi bi-info-circle me-2"></i>Already taken the pledge and it's <strong>approved</strong>? Enter your registered mobile number to check the status and download your certificate.</p>
                                                <div class="row g-2 align-items-end">
                                                    <div class="col-md-6">
                                                        <label class="form-label fze main-font font-500">Mobile Number</label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="pledge-status-mobile" placeholder="Enter your 10 digit mobile number" maxlength="10">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <button type="button" class="btn web-btn-2 w-100 fze" id="pledge-status-check-btn"><i class="bi bi-search me-2"></i>Check Status</button>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <a href="javascript:void(0)" class="btn btn-outline-success w-100 fze" id="pledge-download-btn" style="display:none;"><i class="bi bi-download me-2"></i>Download Certificate</a>
                                                    </div>
                                                </div>
                                                <div id="pledge-status-result" class="mt-3"></div>
                                            </div>
                                        </div>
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
        // Numeric-only mobile
        $(document).on('input', '#pledge-status-mobile', function() { this.value = this.value.replace(/\D/g, '').slice(0, 10); });

        // Status check + download by mobile number
        var pledgeDownloadUrl = '';
        $('#pledge-status-check-btn').on('click', function() {
            var mobile = $('#pledge-status-mobile').val().trim();
            var $result = $('#pledge-status-result');
            var $btn = $(this);
            if (mobile.length !== 10) {
                $result.html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>Please enter your 10 digit mobile number.</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                return;
            }
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Checking...');
            $.ajax({
                url: '{{ route("pledge-status-check") }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', mobile_no: mobile },
                success: function(response) {
                    $btn.prop('disabled', false).html('<i class="bi bi-search me-2"></i>Check Status');
                    if (response.state === 'approved') {
                        pledgeDownloadUrl = response.download_url;
                        $('#pledge-download-btn').attr('href', pledgeDownloadUrl).show();
                        $result.html('<div class="alert alert-success fze alert-dismissible fade show"><strong><i class="bi bi-check-circle me-2"></i>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                    } else if (response.state === 'pending') {
                        $('#pledge-download-btn').hide();
                        $result.html('<div class="alert alert-warning fze alert-dismissible fade show"><strong><i class="bi bi-hourglass-split me-2"></i>' + response.message + ' (Pledge No: ' + response.pledge_no + ')</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                    } else if (response.state === 'rejected') {
                        $('#pledge-download-btn').hide();
                        $result.html('<div class="alert alert-danger fze alert-dismissible fade show"><strong><i class="bi bi-x-circle me-2"></i>' + response.message + '</strong>' + (response.reason ? ' Reason: ' + response.reason : '') + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).html('<i class="bi bi-search me-2"></i>Check Status');
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Something went wrong. Please try again.';
                    $('#pledge-download-btn').hide();
                    $('#pledge-status-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                }
            });
        });
        // Enter key triggers status check
        $('#pledge-status-mobile').on('keypress', function(e) {
            if (e.which === 13) { e.preventDefault(); $('#pledge-status-check-btn').click(); }
        });
    </script>
    @endsection
</x-DefaultLayout>
