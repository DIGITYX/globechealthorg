<x-DefaultLayout>
    <section id="student-id-card">
        <div class="container align-item-center h-100 justify-content-center d-flex">
            <div class="card border-0 w-50">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center ps-2 pe-3">
                        <div>
                            <img class="website-logo" src="{{ asset('assets/images/logo.png') }}" alt="website logo">
                        </div>
                        <div>
                            <h5 class="card-title text-uppercase fw-bold text-center main-font fze-1">Globe Allied</h5>
                            <p style="background-color: #FFDC83;" class="card-text text-uppercase rounded-pill p-2 fw-bold fze-2 main-font">Healthcare Skill Council</p>
                        </div>                        
                    </div>
                    <div class="rounded-circle">

                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #student-id-card {
            height: 140vh;
        }

        #student-id-card .container .card {
            background-image: url("{{ asset('assets/images/id-card-bg.png') }}");
            background-repeat: no-repeat;
            height: 100%;
            border-radius: 0px;
        }

        #student-id-card .website-logo {
            height: 12vh;
        }
    </style>
    @endsection
</x-DefaultLayout>