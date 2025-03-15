<x-DefaultLayout>
    <x-Navbar />
    <sectionn id="aboutus">
        <div class="container-fluid px-0" style="height: 100vh;">
            <div class="step-1">
                <div>
                    <h1>About</h1>
                </div>
                <div>
                    <h2>Welcome To Globe Allied Healthcare Skill Counsil</h2>
                </div>
            </div>
        </div>
        </section>
        @section('extracss')
        <style>
            #aboutus .step-1 {
                background-image: url(" {{ asset('assets/images/step1.jpg') }}");
                background-repeat: no-repeat;
                background-size: cover;
                height: 92%;
            }
        </style>
        @endsection
        <x-Footer />
</x-DefaultLayout>