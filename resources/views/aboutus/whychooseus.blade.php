<x-DefaultLayout subheading="Why Choose Us">
    <x-Navbar />
    {{--Why Choose Us Start--}}
    <main id="why-choose-us">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center">
            <div>
                <h1 style="text-shadow: 2px 2px #7a02028a; font-size: 13vh;" class="main-font fw-bold text-uppercase">Why Choose Us</h1>
                <nav aria-label="breadcrumb" class="d-flex justify-content-center align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">Home</a></li>
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">About Us</a></li>
                        <li class="breadcrumb-item active fze fw-bold" aria-current="page">Why Choose Us</li>
                    </ol>
                </nav>
            </div>
        </div>
    </main>
    {{--Why Choose Us End--}}
    {{--Why Choose Us Info Start--}}
    <section id="why-choose-us-info">
        <div class="container-fluid">
            <div class="row">
                <div>
                    <h1>Why Choose Us</h1>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aspernatur voluptas totam nesciunt sapiente, doloribus culpa nulla adipisci porro ducimus iure dolorum, perferendis debitis! Tenetur excepturi iste ex quaerat illo fugiat.
                    </p>
                    <button>View More</button>
                    <button>Contact With Us</button>
                </div>
                <div></div>
            </div>
        </div>
    </section>
    {{--Why Choose Us Info End--}}


    @section('extracss')
    <style>
        #why-choose-us {
            height: 100vh;
        }

        #why-choose-us .container-fluid {
            background-image: url('https://img.freepik.com/free-photo/young-handsome-business-man-choosing-car-car-showroom_1303-17902.jpg?t=st=1742625402~exp=1742629002~hmac=f94d4c00ed675cd1fbebc818dabc2b2e2f4fe88109d0bbd46f5bac48a480b37d&w=996');
            background-size: cover;
            background-repeat: no-repeat;

        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>