<x-DefaultLayout>
    @section('extracss')
    <style>
        ._not-found {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
    @endsection
    <x-Navbar />
    <section class="_not-found">
        <h2 class="web-font-2" style="font-size: 8vh;">Address not found!</h2>
    </section>
    <x-Footer />
</x-DefaultLayout>