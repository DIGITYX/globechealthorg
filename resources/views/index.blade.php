<x-DefaultLayout>
    <x-Navbar />
    @section('extracss')
    <style>
        /* main content */
        #main-content{
            height: 100vh;
            width: 100%;
        }
    </style>
    @endsection
    {{--main content start--}}
    <main id="main-content">

    </main>
    {{--main content end--}}
    <x-Footer />
</x-DefaultLayout>