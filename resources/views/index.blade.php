<x-DefaultLayout>
    <x-Navbar />
    @section('extracss')
    <style>
        #main-content {
            height: 100vh;
            width: 100%;
            background-image: url("{{ asset('assets/images/main-back.mp4') }}");
        }
    </style>
    @endsection
    {{--main content start--}}
    <main id="main-content">
        <div class="container-fluid p-5">

        </div>
    </main>
    {{--main content end--}}
    <x-Footer />
</x-DefaultLayout>