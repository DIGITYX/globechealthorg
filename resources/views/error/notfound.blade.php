<x-DefaultLayout>
    @section('extracss')
    <style>
        ._not-found {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #ff000038;
        }
    </style>
    @endsection
    <x-Navbar />
    <section class="_not-found">
        <div>
            <h2 class="main-font mb-2 text-center" style="font-size: 10vh;">404</h2>
            <h2 class="main-font mb-3 text-center" style="font-size: 8vh;">Page not found!</h2>
            <h3 class="main-font mb-4 text-center" style="font-size: 3.5vh;">Hey! Looks like you're searching a wrong page.</h3>
            <center>
                <div class="btn-group">
                    <a href="" class="btn btn-primary active fze-1" aria-current="page">404</a>
                    <a href="{{ url('/') }}" class="btn btn-primary fze-1">Home</a>
                    <a href="#" class="btn btn-primary fze-1">Login</a>
                </div>
            </center>
        </div>
    </section>
    <x-Footer />
</x-DefaultLayout>