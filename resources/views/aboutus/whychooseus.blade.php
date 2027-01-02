<x-DefaultLayout subheading="Why Choose Us">
    @php($wcu = \App\Models\AboutUsContent::page('why-choose-us'))
    <x-Navbar />
    {{--Why Choose Us Start--}}
    <main id="why-choose-us">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center">
            <div>
                <h1 style="text-shadow: 2px 2px {{ brand('primary', '#7a0202') }}8a; font-size: 13vh;" class="main-font fw-bold text-uppercase">Why Choose Us</h1>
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
        <div class="container-fluid pb-5 pt-3">
            <div class="row p-lg-5 p-3 align-items-center">
                <div class="col-md-4">
                    <h1 class="main-font fw-bold fze-5 text-capitalize">Why Choose Us</h1>
                    <p class="main-font my-3 fze">{{ $wcu['intro']['body'] ?? '' }}
                    </p>
                    <div class="d-flex justify-content-start mb-lg-0 mb-3">
                        <button class="btn web-btn-2 no-radius font-500 me-lg-5 me-3 fze">View More<i class="bi bi-box-arrow-in-up-right ms-2"></i></button>
                        <div class="d-flex align-items-center">
                            <div class="me-2">
                                <a href="tel:{{ org_contact('phone', '+919432719713') }}" class="fze-3 main-font fw-bold"><i class="fa-solid fa-phone"></i></a>
                            </div>
                            <div>
                                <p class="second-font fze font-500">Contact With Us</p>
@php($useInfo = (isset($adminInfo) && $adminInfo && $adminInfo->is_active) ? $adminInfo : null)
                                @php($wcuPhone = $useInfo && $useInfo->phone ? $useInfo->phone : org_contact('phone', '+91 9432 719 713'))
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $wcuPhone) }}" class="main-font fze">{{ $wcuPhone }}</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 position-relative ps-lg-5 d-lg-flex justify-content-center align-items-center">
                    <div>
                        <img loading="lazy" decoding="async" src="/assets/images/stock/workgroup-three-reporting-serious-young-team-leader_1262-166.jpg" alt="Why Choose Us" class="img1 rounded-2 mb-lg-4 mb-3">
                    </div>
                    <div class="position-absolute z-1">
                        <img loading="lazy" decoding="async" src="/assets/images/stock/boss-with-employees_1098-767.jpg" alt="Why Choose Us" class="img2 rounded-2 mb-lg-4 mb-3">
                    </div>
                        <div class="card position-absolute z-2 border-0 shadow">
                        <div class="card-body">
                            <h1 class="text-center second-font fze-3">{{ $wcu['stats']['items'][0]['value'] ?? '+20' }}</h1>
                            <p class="text-center main-font fze">{{ $wcu['stats']['items'][0]['title'] ?? 'Years of Experience' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
    {{--Why Choose Us Info End--}}
    {{--Why Choose Us Info Content Start--}}
    <section id="why-choose-us-info-content">
        <div class="container-fluid">
            <div class="row p-lg-5 m-lg-5">
                <div class="col-md-4 px-2 mb-lg-0 mb-3">
                    @php($wcuFeature = $wcu['features']['items'][$loop->index ?? 0] ?? null)
                    <div class="card border-0 shadow p-4">
                        <img loading="lazy" decoding="async" src="/assets/images/stock/serious-business-team-gathering-office-hall_1262-1085.jpg" class="card-img-top rounded-circle" alt="...">
                        <div class="card-body">
                            <h3 class="main-font">{{ $wcuFeature['title'] ?? 'Experience & Expertise' }}</h3>
                            <p class="main-font">{{ $wcuFeature['text'] ?? '' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 px-2 mb-lg-0 mb-3">
                    @php($wcuFeature = $wcu['features']['items'][1] ?? null)
                    <div class="card border-0 shadow p-4">
                        <img loading="lazy" decoding="async" src="/assets/images/stock/portrait-smiling-male-female-businesspeople_23-2147826615.jpg" class="card-img-top rounded-circle" alt="...">
                        <div class="card-body">
                            <h3 class="main-font">{{ $wcuFeature['title'] ?? 'Experience & Expertise' }}</h3>
                            <p class="main-font">{{ $wcuFeature['text'] ?? '' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 px-2">
                    @php($wcuFeature = $wcu['features']['items'][2] ?? null)
                    <div class="card border-0 shadow p-4 mb-lg-0 mb-3">
                        <img loading="lazy" decoding="async" src="/assets/images/stock/portrait-young-business-people-looking-big-blank-placard-sta.jpg" class="card-img-top rounded-circle" alt="...">
                        <div class="card-body">
                            <h3 class="main-font">{{ $wcuFeature['title'] ?? 'Experience & Expertise' }}</h3>
                            <p class="main-font">{{ $wcuFeature['text'] ?? '' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--Why Choose Us Info content End--}}
    {{--Why Choose Us Product Start--}}
    <section id="why-choose-us-product">
        <div class="container-fluid">
            <div class="row py-5 align-items-center">
                <div class="col-md-6 pe-lg-5">
                    <img loading="lazy" decoding="async" src="/assets/images/stock/people-with-laptops-office_23-2147656717.jpg" alt="" class="float-end rounded-4 product-img">
                </div>
                <div class="col-md-6 mt-lg-0 mt-3">
                    <h2 class="main-font fw-bold fze-6 mb-3">{{ $wcu['product']['title'] ?? org_name('Globe Allied Healthcare Skill Council') }}</h2>
                    <p class="text-center fze-3 fw-bold" style="color: {{ brand('accent', '#FBD13A') }};">{{ $wcu['product']['subtitle'] ?? 'Why Choose Us' }}</p>
                    <p class="main-font mb-3 px-lg-0 px-3 fze">{{ $wcu['product']['body'] ?? 'Our industry-aligned courses, led by experienced healthcare professionals, combine practical training, career guidance, and affordable education. With hands-on learning, clinical internships, and diverse healthcare programs, we prepare students for successful careers in the medical field.' }}
                    </p>
                    <div class="row mb-4 ps-lg-0 ps-3">
                        <div class="col-md-6 main-font">
                            <p class="fze text-capitalize"><i class="fa-solid fa-circle me-2"></i>Industry-Oriented Courses</p>
                            <p class="fze text-capitalize"><i class="fa-solid fa-circle me-2"></i>Experienced Faculty</p>
                            <p class="fze text-capitalize"><i class="fa-solid fa-circle me-2"></i>Practical Training</p>
                            <p class="fze text-capitalize"><i class="fa-solid fa-circle me-2"></i>Placement Assistance</p>                            
                        </div>
                        <div class="col-md-6 main-font mb-4">
                            <p class="fze text-capitalize"><i class="fa-solid fa-circle me-2"></i>Affordable Fees</p>
                            <p class="fze text-capitalize"><i class="fa-solid fa-circle me-2"></i>Courses Offered</p>
                            <p class="fze text-capitalize"><i class="fa-solid fa-circle me-2"></i>Certifications & Accreditation</p>
                            <p class="fze text-capitalize"><i class="fa-solid fa-circle me-2"></i>Flexible Learning Options</p>
                        </div>
                        <div class="col-md-12">
                        <button class="web-btn-3 shadow-sm font-500 fze py-2 px-4 rounded-pill">View More</button>
                        </div>
                    </div>
                </div>
            </div>
    </section>
    {{--Why Choose Us product End--}}


    @section('extracss')
    <style>
        #why-choose-us {
            height: 100vh;
            padding-top: 10vh;
        }

        #why-choose-us .container-fluid {
            background-image: url('/assets/images/stock/young-handsome-business-man-choosing-car-car-showroom_1303-1.jpg');
            background-size: cover;
            background-repeat: no-repeat;
        }

        /* why-choose-us-info */
        #why-choose-us-info .img1 {
            width: 65vh;
            height: 40vh;

        }

        #why-choose-us-info .img2 {
            width: 40vh;
            height: 30vh;
            object-fit: cover;
        }

        #why-choose-us-info .z-1 {
            top: 60%;
            left: 65%;
        }

        #why-choose-us-info .z-2 {
            top: 85%;
            left: 55%;
        }

        /* why-choose-us-info */

        /* why-choose-us-info-content start */
        #why-choose-us-info-content .card-img-top {
            height: 20vh;
            width: 20vh;
        }

        /* why-choose-us-info-content end */
        /* Why Choose Us Product Start Css */
        #why-choose-us-product .product-img {
            height: 45vh;
            width: 75vh;
        }

        /* Why Choose Us Product End Css */
        /* Media Query start*/
        @media(max-width: 600px) {
            #why-choose-us h1 {
                font-size: 4vh !important;
            }

            #why-choose-us-info h1 {
                font-size: 4vh !important;
            }

            #why-choose-us-info .img1 {
                width: 100% !important;
                height: 70%;
            }

            #why-choose-us-info .z-1 {
                position: relative !important;
                top: 0 !important;
                left: 0 !important;
            }

            #why-choose-us-info .z-2 {
                position: relative !important;
                top: 0%;
                left: 0%;
            }
            #why-choose-us-product h2{
                font-size: 3vh;
                text-align: center;
            }
            #why-choose-us-product .product-img{
                width: 100% !important;
                height: 30vh !important;
        }
    }

        /* Media Query End*/
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>