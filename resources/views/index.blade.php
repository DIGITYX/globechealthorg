<x-DefaultLayout>
    <x-Navbar />
    @section('extracss')
    <style>
        #main-content {
            height: 100vh;
            width: 100%;
            position: relative;
        }
    </style>
    @endsection
    {{--main content start--}}
    <main id="main-content">
        <div class="card position-absolute top-0 start-0 w-100 h-100 border-0">
            <div class="card-body p-0">
                <video autoplay muted loop id="main-video" class="w-100 h-100">
                    <source src="{{ asset('assets/images/main-back.mp4') }}" type="video/mp4">
                </video>
            </div>
        </div>
        <div class="container-fluid p-5">

        </div>
    </main>
    {{--main content end--}}
    <x-Footer />
</x-DefaultLayout>