<x-DefaultLayout subheading="Our Facilities">
    <x-Navbar />
    {{--Our Facilities Section Start--}}
    <main id="our-facilites">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center h-100">
            <div>
                <h1 style="text-shadow:2px 2px  #7a02028a; font-size: 10vh;" class="fw-bold text-uppercase text-center main-font">Our Facilities</h1>
                <nav aria-label="breadcrumb" class="d-flex justify-content-center align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">Home</a></li>
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">About Us</a></li>
                        <li class="breadcrumb-item active fze fw-bold" aria-current="page">Our Facilites</li>
                    </ol>
                </nav>
            </div>
        </div>
    </main>
    {{--Our Facilities Section End--}}
    <section id="our-facilites-info">
        <div class="container-fluid">
            <div class="row">
                <col-md-5></col-md-5>
                <col-md-7></col-md-5>
            </div>
        </div>
    </section>

    {{--Our Facilities Section Start CSS--}}
    <style>
        #our-facilites {
            height: 100vh;
        }

        #our-facilites .container-fluid {
            background-image: url("https://img.freepik.com/free-photo/creative-illustrator-working-devices_23-2149863287.jpg?t=st=1743245015~exp=1743248615~hmac=21798082558e1ef3fadc2e6a280057f57b1e2e4fa2d4000ab50b9f96927001b0&w=996");
            background-size: cover;
            background-repeat: no-repeat;
        }
    </style>
    {{--Our Facilities Section End CSS--}}


    <x-Footer />

</x-DefaultLayout>