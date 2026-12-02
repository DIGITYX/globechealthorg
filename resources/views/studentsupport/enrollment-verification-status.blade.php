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
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">

                                    <div id="enrollment-verification-status-section">
                                        <h5 class="main-font fw-bold fze mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-search me-2"></i>Check Verification Status</h5>

                                        <div class="card border-0 shadow-sm mb-3" style="background-color: #f9f0c9;">
                                            <div class="card-body">
                                                <p class="fze main-font mb-2"><i class="bi bi-info-circle me-2"></i>Already submitted your enrollment verification request? Enter the <strong>application number</strong> you received to see whether it is pending, approved or rejected.</p>
                                                <div class="row g-2 align-items-end">
                                                    <div class="col-md-6">
                                                        <label class="form-label fze main-font font-500">Application Number</label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="evf-status-application-no" placeholder="Enter your application number" autocomplete="off">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <button type="button" class="btn web-btn-2 w-100 fze" id="evf-status-check-btn"><i class="bi bi-search me-2"></i>Check Status</button>
                                                    </div>
                                                </div>
                                                <div id="evf-status-result" class="mt-3"></div>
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
        function evfAlert(type, html) {
            return '<div class="alert alert-' + type + ' fze alert-dismissible fade show"><strong>' + html + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }

        $('#evf-status-check-btn').on('click', function() {
            var applicationNo = $.trim($('#evf-status-application-no').val());
            var $result = $('#evf-status-result');
            var $btn = $(this);
            if (!applicationNo) {
                $result.html(evfAlert('danger', 'Please enter your application number.'));
                return;
            }
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Checking...');
            $.ajax({
                url: '{{ route("enrollment-verification-status-check") }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', application_no: applicationNo },
                success: function(response) {
                    $btn.prop('disabled', false).html('<i class="bi bi-search me-2"></i>Check Status');
                    if (response.state === 'approved') {
                        var html = evfAlert('success', '<i class="bi bi-check-circle me-2"></i>' + response.message);
                        html += '<div class="card border-0 shadow-sm"><div class="card-body fze main-font">';
                        html += '<p class="mb-1"><strong>Application No:</strong> ' + response.application_no + '</p>';
                        if (response.ref_no) { html += '<p class="mb-1"><strong>Reference No:</strong> ' + response.ref_no + '</p>'; }
                        if (response.candidate_name) { html += '<p class="mb-1"><strong>Candidate:</strong> ' + response.candidate_name + '</p>'; }
                        if (response.delivery_notes && response.delivery_notes.length) {
                            html += '<hr class="my-2">';
                            response.delivery_notes.forEach(function(note) { html += '<p class="mb-1"><i class="bi bi-clock-history me-1"></i>' + note + '</p>'; });
                        }
                        html += '</div></div>';
                        $result.html(html);
                    } else if (response.state === 'pending') {
                        $result.html(evfAlert('warning', '<i class="bi bi-hourglass-split me-2"></i>' + response.message + ' (Application No: ' + response.application_no + ')'));
                    } else if (response.state === 'rejected') {
                        $result.html(evfAlert('danger', '<i class="bi bi-x-circle me-2"></i>' + response.message + (response.reason ? ' Reason: ' + response.reason : '')));
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).html('<i class="bi bi-search me-2"></i>Check Status');
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Something went wrong. Please try again.';
                    $result.html(evfAlert('danger', msg));
                }
            });
        });

        // Enter key triggers status check
        $('#evf-status-application-no').on('keypress', function(e) {
            if (e.which === 13) { e.preventDefault(); $('#evf-status-check-btn').click(); }
        });
    </script>
    @endsection
</x-DefaultLayout>
