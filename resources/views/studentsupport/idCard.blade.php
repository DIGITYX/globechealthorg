<x-DefaultLayout>
    <section id="student-id-card">
        <div class="container align-item-center justify-content-center d-flex">
            <div class="card border-0 w-50">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <img class="website-logo" src="{{ asset('assets/images/logo.png') }}" alt="website logo">
                        </div>
                        <div>
                            <h5 class="card-title">Globe Allied</h5>
                            <p class="card-text text-uppercase">Healthcare Skill Council</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #student-id-card {
            height: 100vh;
        }

        #student-id-card .container .card {
            background-image: url("{{ asset('assets/images/id-card-bg.png') }}");
            background-size: cover;
            background-repeat: no-repeat;
            height: 90%;
        }

        #student-id-card .website-logo {
            height: 12vh;
        }
    </style>
    @endsection
</x-DefaultLayout>