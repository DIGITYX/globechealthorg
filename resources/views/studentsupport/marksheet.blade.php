<x-DefaultLayout>
    <section id="student-marksheet">
        <div class="container w-50 h-100">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <img class="website-logo" src="{{ asset('assets/images/logo.png') }}" alt="web-logo">
                        <div>
                            <h5 class="card-title text-uppercase text-center main-font" style="font-size: 23px; font-weight: 800 !important;">GLOBE ALLIED</h5>
                            <p style="background-color: #FFDC83; font-size: 21px; font-weight: 700 !important;" class="card-text text-uppercase rounded-pill py-2 px-3 main-font">HEALTHCARE SKILL COUNCIL</p>
                        </div>
                        <p>Sr No. : 57003</p>
                    </div>
                    <div>
                        <div class="d-flex  align-items-center">
                            <div>
                                <h5>An Autonomous Council Registered by Government of India</h5>
                                <p>STATEMENT OF MARKS</p>
                            </div>
                            <h5>2024</h5>
                        </div>
                        <div>
                            <img src="" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #student-marksheet {
            height: 1225px;
        }

        #student-marksheet .website-logo {
            height: 100px;
        }

        #student-marksheet .container .card {
            height: 297mm;
            width: 210mm;
            border: 0;
            border-radius: 0;
        }

        #student-marksheet .container .card .card-body {
            background-image: url(" {{ asset('assets/images/marksheet.png') }}");
            background-repeat: no-repeat;
            background-size: contain;
        }
    </style>
    @endsection
</x-DefaultLayout>