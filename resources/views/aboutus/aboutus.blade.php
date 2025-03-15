<x-DefaultLayout>
    <x-Navbar />
    <sectionn id="aboutus">
        <div class="container-fluid px-0" style="height: 100vh;">
            <div class="step-1">
                <h1 class="about">About</h1>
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
                position: relative;
            }
            .about{
                background: rgba(0, 0, 0, 0.5);
                padding: 20px;
                border-radius: 10px;
                font-size: 3rem;
            }
        </style>
        @endsection
        <x-Footer />
</x-DefaultLayout>