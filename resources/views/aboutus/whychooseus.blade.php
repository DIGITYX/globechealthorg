<x-DefaultLayout subheading="Why Choose Us">
    <x-Navbar />
    {{--Why Choose Us  Start--}}
    <main id="why-choose-us">
        <div class="container-fluid">
            <div>
                <h1>Why Choose Us</h1>
            </div>
        </div>
    </main>
    {{--Why Choose Us  Start--}}


    @section('extracss')
    <style>
        #why-choose-us {
            background-image: url('https://img.freepik.com/free-photo/people-working-elegant-cozy-office-space_23-2149548667.jpg?t=st=1742624171~exp=1742627771~hmac=a8ff647d500531c126e9175b38a8e78a263ca8306d311d22e8c84186eb37c790&w=740');
            background-size: cover;
            background-position: center;
            height: 100vh;
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>