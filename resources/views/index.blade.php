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
        <video autoplay muted loop id="main-video" class="position-absolute top-0 left-0 z-0" style="min-width: 100%; min-height: 100%;">
            <source src="{{ asset('assets/images/main-back.mp4') }}" type="video/mp4">
        </video>
        <div class="container-fluid p-5">

        </div>
    </main>
    {{--main content end--}}
    <x-Footer />
</x-DefaultLayout>