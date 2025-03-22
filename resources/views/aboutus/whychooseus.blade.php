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
            background-image: url('https://img.freepik.com/free-photo/stylish-businesswoman-with-clipboard-city_23-2147989618.jpg?t=st=1742623758~exp=1742627358~hmac=d14cc25a6b566702f8608d53cfb1b3d2185894305928d1d7288d1a377acda802&w=900');
            background-size: cover;
            background-position: center;
            height: 100vh;
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>