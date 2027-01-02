<x-DefaultLayout subheading="Career Opportunities">
    @php($co = \App\Models\AboutUsContent::page('carrier-opportunites'))
    <x-Navbar />
    {{--Career Opportunites Start--}}
    <main id="career-opportunites">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center">
            <div style="padding-top: 10vh;">
                <h1 class="main-font fw-bold text-uppercase" style="text-shadow: 2px 2px  {{ brand('primary', '#7a0202') }}8a; font-size: 9vh;">Career Opportunities
                </h1>
                <nav aria-label="breadcrumb" class="d-flex justify-content-center align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">Home</a></li>
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">About Us</a></li>
                        <li class="breadcrumb-item fze fw-bold main-font" aria-current="page">Career Opportunities</li>
                    </ol>
                </nav>
            </div>
        </div>
    </main>
    {{--Career Opportunites info Start--}}
    <section id="career-info">
        <div class="container-fluid">
            <div class="row p-lg-5">
                <div class="col-md-6 p-lg-5 p-4">
                    @foreach(($co['cards']['items'] ?? []) as $coCard)
                    <div class="card {{ !$loop->last ? 'mb-2' : '' }} border border-1 border-top-0 border-start-0 border-end-0" style="border-color: {{ brand('primary', '#7a0202') }} !important;">
                        <div class="card-body">
                            <p class="p-2 main-font fw-bold">{{ $coCard['value'] ?? '' }}</p>
                            <h2 class="main-font py-2" style="font-weight: 500;">{{ $coCard['title'] ?? '' }}</h2>
                            <p class="main-font py-2" style="font-weight: 500;">{{ $coCard['text'] ?? '' }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="col-md-6 plg-5 p-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-0">
                            <img loading="lazy" decoding="async" src="/assets/images/stock/group-six-indian-businessman-suits-posed-outdoor-winter-day--16.jpg" alt="img" class="img-1 rounded-2 shadow-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--Career Opportunites last part --}}
    <section id="career-lastpart" style="background: linear-gradient(321deg,rgba(223, 232, 232, 0.84) 0%, rgba(187, 227, 250, 1) 47%, rgba(225, 230, 230, 1) 72%, rgba(250, 236, 215, 1) 100%);">
        <div class="container-fluid p-5">
            <div class="position-relative d-flex justify-content-center align-items-center group-images">
                <div class="pe-5">
                    <img loading="lazy" decoding="async" src="/assets/images/stock/closeup-young-hispanic-man-casuals-studio_662251-600.jpg" alt="image-1">
                    <img loading="lazy" decoding="async" src="/assets/images/stock/shocked-young-brunette-caucasian-girl-optical-glasses-stands.jpg" alt="image-1">
                    <img loading="lazy" decoding="async" src="/assets/images/stock/woman_53876-71214.jpg" alt="image-1">
                    <img loading="lazy" decoding="async" src="/assets/images/stock/close-up-shot-friendly-looking-elegant-young-african-america.jpg" alt="image-1">
                    <img loading="lazy" decoding="async" src="/assets/images/stock/modern-architect-front-building_23-2147702104.jpg" alt="image-1">
                </div>
                <div class="ps-5">
                    <i class="fa-solid fa-star ps-3" style="color: orangered;"></i>
                    <i class="fa-solid fa-star" style="color: orangered;"></i>
                    <i class="fa-solid fa-star" style="color: orangered;"></i>
                    <i class="fa-solid fa-star" style="color: orangered;"></i>
                    <i class="fa-solid fa-star" style="color: orangered;"></i>
                </div>
            </div>
            <h2 class="main-font fw-bold text-center py-3">{{ $co['cta']['title'] ?? '' }}</h2>
            <p class="main-font text-center" style="font-weight: 500;">{{ $co['cta']['body'] ?? '' }}</p>
            <center class="pt-2"><a href="{{ route('online-application') }}" class="btn web-btn-3 px-4">Apply Now</a></center>
        </div>
    </section>

    @section('extracss')
    <style>
        /*Accreditations and Affiliations Start Css*/
        #career-opportunites {
            height: 100vh;
        }

        #career-opportunites .container-fluid {
            background-image: url("/assets/images/stock/rear-view-businessman-talking-phone-top-building_53876-94582.jpg");
            background-size: cover;
            background-position: top;
            background-repeat: no-repeat;
        }

        #career-info .img-1 {
            height: 65vh;
            width: 100%;
            object-fit: cover;
            object-position: top;
        }

        #career-lastpart .group-images img {
            height: 5vh;
            width: 5vh;
            object-fit: cover;
            object-position: top;
            border-radius: 50%;
        }

        #career-lastpart .group-images img:nth-child(2) {
            position: absolute;
            left: 48%;
            z-index: 2;
        }

        #career-lastpart .group-images img:nth-child(3) {
            position: absolute;
            left: 44.2%;
        }

        #career-lastpart .group-images img:nth-child(4) {
            position: absolute;
            left: 46.5%;
            z-index: 1;
        }

        #career-lastpart .group-images img:nth-child(5) {
            position: absolute;
            left: 45.5%;
            z-index: 0;
        }



        @media(max-width: 600px) {
            #career-opportunites h1 {
                font-size: 3vh !important;
                text-align: center;
                padding-top: 18vh;
            }

            .img-2 {
                margin-left: 35px !important;
            }

            .img-3 {
                left: 24.5% !important;
            }

            .img-4 {
                left: 48% !important;
                z-index: 2 !important;
            }

            .img-5 {
                left: 33% !important;
            }

            .img-6 {
                left: 40% !important;
            }

            .z-2 {
                z-index: 1 !important;
            }

            #career-lastpart .group-images img:nth-child(4) {
                left: 11.5% !important;
                z-index: 1 !important;
            }

            #career-lastpart .group-images img:nth-child(5) {
                left: 19.5% !important;
                z-index: 1 !important;
            }

            #career-lastpart .group-images img:nth-child(3) {
                left: 29.2% !important;
                z-index: 2;
            }

            #career-lastpart .group-images img:nth-child(2) {
                left: 39% !important;
                z-index: 3 !important;
            }

        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>