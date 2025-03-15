<x-DefaultLayout>
    <x-Navbar />
    <sectionn id="aboutus">
        <div class="container-fluid px-0">
            <div class="step-1">
                <h1>About</h1>
            </div>
        </div>
        </section>
        @section('extracss')
        <style>
            #aboutus .step1 {
                background-image: url(" {{ asset('assets/images/step1.jpg') }}")
            }
        </style>
        @endsection
        <x-Footer />
</x-DefaultLayout>