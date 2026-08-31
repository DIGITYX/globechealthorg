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
                                        <img src="{{ asset('assets/images/logo.png') }}" alt="website-logo" class="website-logo">
                                        <h4 class="text-uppercase fze-1 mt-3 fw-bold main-font">online admission</h4>
                                    </center>
                                    <div class="stepper mt-3">
                                        <a href="{{ route('online-application') }}" class="step rounded-2">
                                            <div class="circle">1</div>
                                            <span class="main-font text-capitalize">Personal Details</span>
                                        </a>
                                        <a href="{{ route('online-application-academic-details') }}" class="step rounded-2">
                                            <div class="circle">2</div>
                                            <span class="main-font text-capitalize">Aceademic Details</span>
                                        </a>
                                        <a href="{{ route('online-payment-page') }}" class="step rounded-2">
                                            <div class="circle">3</div>
                                            <span class="main-font text-capitalize">Payment Details</span>
                                        </a>
                                        @if($paymentSubmitted)
                                        <a href="{{ route('online-application-status-check') }}" class="step rounded-2">
                                            <div class="circle">4</div>
                                            <span class="main-font text-capitalize">status check</span>
                                        </a>
                                        @else
                                        <div class="step rounded-2" style="opacity:0.5; cursor:not-allowed;" title="Submit payment details first to unlock status check">
                                            <div class="circle" style="background-color:#999;">4</div>
                                            <span class="main-font text-capitalize" style="color:#999;">status check</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">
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
            background-color: #7a020221;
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
            background-color: #fbd13a2b;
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
            background-color: #7a0202;
            color: #FBD13A;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            margin-right: 15px;
        }

        #online-admission-portal .step span {
            font-size: 2vh;
            color: #7a0202;
            font-weight: 600;
        }
    </style>
    @endsection
    @section('extrajs')
    @yield('page-js')
    @endsection
</x-DefaultLayout>