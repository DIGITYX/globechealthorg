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
            #aboutus .step-1 {
                background-image: url(" {{ asset('assets/images/step1.jpg') }}");
               height: 80px; 
               width: 100%;
            }
        </style>
        @endsection
        <x-Footer />
</x-DefaultLayout> 