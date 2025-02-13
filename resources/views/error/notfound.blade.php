<x-DefaultLayout>
    @section('extracss')
    <style>
        ._not-found {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #ff0000;
        }
    </style>
    @endsection
    <x-Navbar />
    <section class="_not-found">
        <h2 class="main-font" style="font-size: 8vh;">Address not found!</h2>
    </section>
    <x-Footer />
</x-DefaultLayout>