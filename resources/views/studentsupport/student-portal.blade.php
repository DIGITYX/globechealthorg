<x-DefaultLayout subheading="Online Admission">
    <main id="online-admission-portal">
        <section class="portal-form h-100 p-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row h-100">
                        <div class="col-md-3 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">
                                    <img src="{{ asset('assets/images/logo.png') }}" alt="website-logo" class="website-logo">
                                    <h4 class="text-uppercase fze">online admission</h4>
                                    <div class="stepper">
                                        <div class="step completed">
                                            <div class="circle">&#10003;</div>
                                            <span>Personal Details</span>
                                        </div>
                                        <div class="step">
                                            <div class="circle">2</div>
                                            <span>Account Details</span>
                                        </div>
                                        <div class="step">
                                            <div class="circle">3</div>
                                            <span>Tax Details</span>
                                        </div>
                                        <div class="step">
                                            <div class="circle">4</div>
                                            <span>Summary</span>
                                        </div>
                                        <div class="step">
                                            <div class="circle">5</div>
                                            <span>Receipt</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">
                                    This is some text within a card body.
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
            height: 100vh;
            background-color: #7a020221;
        }

        #online-admission-portal .col-md-3 .card {
            background-color: #F0FAF9;
        }

        #online-admission-portal .col-md-3 .card .website-logo {
            height: 12vh;
        }
    </style>
    @endsection
</x-DefaultLayout>