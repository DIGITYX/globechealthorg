@props(['pgheading' => '', 'paymentSubmitted' => false])
<x-DefaultLayout :subheading="$pgheading ?: null">
    <main id="online-admission-portal">
        <section class="portal-form h-100 p-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row h-100">
                        <div class="col-md-3 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">
                                    <center>
                                        <img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="website-logo" class="website-logo">
                                        <h4 class="text-uppercase fze-1 mt-3 fw-bold main-font">online admission</h4>
                                    </center>
                                    @php
                                        $admissionSteps = [
                                            ['online-application', 'Application Form', 'Course & personal details'],
                                            ['online-application-academic-details', 'Academic Qualification', 'Marks & declaration'],
                                            ['online-payment-page', 'Payment Details', 'Fee & receipt'],
                                            ['online-application-status-check', 'Status Check', 'Download your form'],
                                        ];
                                    @endphp
                                    <nav class="stepper mt-3" aria-label="Online admission steps">
                                        @foreach($admissionSteps as $i => [$routeName, $title, $sub])
                                        <a href="{{ route($routeName) }}" class="step rounded-2 {{ request()->routeIs($routeName) ? 'is-current' : '' }}" @if(request()->routeIs($routeName)) aria-current="step" @endif>
                                            <div class="circle">{{ $i + 1 }}</div>
                                            <span class="main-font"><span class="step-title">{{ $title }}</span><small class="step-sub">{{ $sub }}</small></span>
                                        </a>
                                        @endforeach
                                    </nav>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">
                                    <div class="paper-head">
                                        <img src="{{ brand_asset('assets/images/admission-form-header.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}" class="paper-head-img" width="1800" height="360">
                                        <p class="paper-head-sub">{{ org_tagline('An Autonomous Council Registered by Government of India') }}</p>
                                        <div class="paper-head-title">APPLICATION FOR ADMISSION</div>
                                    </div>
                                    <div id="show-onlineapplicationfromresult"></div>
                                    {{ $slot }}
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
        #online-admission-portal {
            height: 100%;
            background-color: {{ brand('primary', '#7a0202') }}21;
        }

        #online-admission-portal .col-md-3 .card {
            background-color: #F0FAF9;
        }

        #online-admission-portal .col-md-3 .card .website-logo {
            height: 12vh;
            align-items: center;
        }

        #online-admission-portal .stepper {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            background-color: transparent;
            padding: 20px;
        }

        #online-admission-portal .step {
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

        #online-admission-portal a.step {
            cursor: pointer;
        }

        #online-admission-portal .circle {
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

        #online-admission-portal .step span { color: {{ brand('primary', '#7a0202') }}; font-weight: 600; }
        #online-admission-portal .step .step-title { display: block; font-size: 15px; line-height: 1.25; }
        #online-admission-portal .step .step-sub { display: block; font-size: 12px; font-weight: 500; color: #8a5a00; margin-top: 2px; }
        #online-admission-portal .step.is-current { background-color: {{ brand('primary', '#7a0202') }}; }
        #online-admission-portal .step.is-current .circle { background-color: {{ brand('accent', '#FBD13A') }}; color: {{ brand('primary', '#7a0202') }}; }
        #online-admission-portal .step.is-current span, #online-admission-portal .step.is-current .step-sub { color: #fff; }
        #online-admission-portal .step:hover:not(.is-current) { background-color: {{ brand('accent', '#fbd13a') }}66; }

        /* Printed-form look */
        #online-admission-portal .paper-head { text-align: center; margin-bottom: 14px; }
        #online-admission-portal .paper-head-img { width: 100%; max-width: 560px; height: auto; }
        #online-admission-portal .paper-head-sub { color: {{ brand('primary', '#7a0202') }}; font-weight: 700; font-size: 13px; margin: 4px 0 8px; }
        #online-admission-portal .paper-head-title { display: inline-block; background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-weight: 800; font-size: 18px; letter-spacing: .5px; padding: 6px 18px; }
        #online-admission-portal .paper-note { background: #fff7e6; border-left: 4px solid {{ brand('orange', '#F39A2B') }}; padding: 8px 12px; margin-bottom: 12px; font-size: 13px; }
        #online-admission-portal .paper-bar { background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-weight: 700; font-size: 14px; letter-spacing: .3px; text-transform: uppercase; text-align: center; padding: 7px 10px; margin: 18px 0 10px; border-radius: 3px; }
        #online-admission-portal .paper-form .form-label { font-size: 13px; font-weight: 600; color: #3d1a1a; margin-bottom: 3px; }
        #online-admission-portal .paper-form .form-control, #online-admission-portal .paper-form .form-select { font-size: 14px; border-color: #b9a6a6; }
        #online-admission-portal .paper-form .caps { text-transform: uppercase; }
        #online-admission-portal .paper-form .req { color: #c00; }
        #online-admission-portal .paper-form .field-error { color: #b00020; font-size: 12.5px; font-style: italic; margin: 3px 0 0; }
        #online-admission-portal :is(.paper-form, #upload-academic-details-form) .row { --bs-gutter-x: 1rem; margin-left: -.5rem; margin-right: -.5rem; }
        #online-admission-portal :is(.paper-form, #upload-academic-details-form) .row > * { padding-left: .5rem !important; padding-right: .5rem !important; }
        #online-admission-portal .paper-form .course-info { background: #fffdf5; border: 1px dashed #e0c48a; border-radius: 6px; padding: 10px; }

        /* Phones / tablets: the four steps become one compact row */
        @media screen and (max-width: 991.98px) {
            #online-admission-portal .col-md-3 .card .website-logo, #online-admission-portal .col-md-3 h4 { display: none; }
            #online-admission-portal .col-md-3 .card-body { padding: 8px; }
            #online-admission-portal .stepper { display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; padding: 0; margin-top: 0 !important; }
            #online-admission-portal .step { flex-direction: column; align-items: center; text-align: center; padding: 8px 4px; margin-bottom: 0; }
            #online-admission-portal .circle { margin: 0 0 4px; width: 26px; height: 26px; }
            #online-admission-portal .step .step-title { font-size: 11.5px; }
            #online-admission-portal .step .step-sub { display: none; }
            #online-admission-portal .paper-head-title { font-size: 15px; }
            #online-admission-portal .paper-bar { font-size: 13px; }
        }
    </style>
    @endsection
    @section('extrajs')
    @yield('page-js')
    @endsection
</x-DefaultLayout>