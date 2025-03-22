<x-DefaultLayout subheading="Why Choose Us">
    <x-Navbar />
    {{--Why Choose Us  Start--}}
    <main id="why-choose-us">
        <div class="container-fluid h-100">
            <div>
                <h1>Why Choose Us</h1>
            </div>
        </div>
    </main>
    {{--Why Choose Us  Start--}}


    @section('extracss')
    <style>
        #why-choose-us{
            height: 100vh;
        }
        #why-choose-us .container-fluid {
            background-image: url('https://img.freepik.com/free-photo/young-woman-wearing-standing-with-folded-arms-looking-with-serious-expression-isolated_231208-204.jpg?t=st=1742624316~exp=1742627916~hmac=bdc0e204abda94398e8045b1ebb04054207f9ff2cea2d858c6d6a6d899f0a36c&w=996');
            background-size: cover;

        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>