<x-DefaultLayout>
    <x-Navbar />
    <sectionn id="aboutus">
        <div class="container-fluid px-0" style="height: 100vh;">
            <div class="step-1 d-flex justify-content-center align-items-center">
                <h1 style="color: #1b6f1b; font-size: 120px;" class="fw-bold">ABOUT</h1>
            </div>
            @foreach($headline as $line)
            <div style="height: 8%; background-color: #1b6f1b; color: white;" class="d-flex justify-content-center align-items-center">
                <h2 class="fw-bold text-capitalize" style="font-size: 40px;">{{ $line->landing_headline }}</h2>
            </div>
            @endforeach
        </div>
           <div class="row">
            <div class="col-md-3">
                <img src="{{ asset('assets/images/about1.jpg') }}" alt="about1">
                <img src="{{ asset('assets/images/about1.jpg') }}" alt="about2">
                <img src="{{ asset('assets/images/about1.jpg') }}" alt="about3">
                <img src="{{ asset('assets/images/about1.jpg') }}" alt="about4">
            </div>
            <div class="col-md-9">
                fdfdhgh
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