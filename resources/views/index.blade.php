<x-DefaultLayout>
    <x-Navbar />
    @section('extracsscdns')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css" integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" integrity="sha512-yHknP1/AwR+yx26cB1y0cjvQUMvEa2PFzt1c9LlS4pRQ5NOTZFWbhBig+X9G9eYW/8m0/4OXNx8pxJ6z57x0dw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    @endsection
    @section('extracss')
    <style>
        /* main-content */
        #main-content {
            height: 100vh;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        /* main-content */

        /* welcome start */
        #welcome {
            background-color: #F9EFC8;
        }

        /* welcome end */

        /* welcome-class start */
        .welcome {
            background-color: #1B6F1B;
        }

        /* welcome-class end */

        /* social start */
        #social {
            background-color: #F9EFC8;
        }

        #social .gallery {
            height: 50vh !important;
        }

        #social .gallery .col {
            height: 50vh !important;
        }

        #social .gallery .col .gallery-img {
            height: 15vh;
            width: 100%;
        }

        /* social end */

        /* tranding-courses start */

        #trending-courses {
            background-color: #F9EFC8;
        }

        #trending-courses .slick-next {
            top: -9.5vh;
            right: 3vh;
            height: 35px;
            width: 35px;
            background-color: #7a0202;
            border: 1px solid #fbd13a;
        }

        #trending-courses .slick-prev {
            top: -9.5vh;
            left: 88vw;
            height: 35px;
            width: 35px;
            background-color: #7a0202;
            border: 1px solid #fbd13a;
        }

        #trending-courses .trending-courses {
            height: 50vh;
            width: 100%;
        }

        #trending-courses .courses-img {
            height: 50vh;
            width: 100%;
            object-fit: cover;
        }

        /* tranding-courses end */

        /* videos start */

        #videos {
            height: 19.5vh;
        }

        #videos .videos .card {
            height: 19.5vh;
            overflow: hidden;
        }

        #videos .videos .card img {
            height: 19.5vh;
            width: 100%;
        }

        /* videos end */

        /* training-placement start */
        #training-placement {
            background-color: #F9EFC8;
        }

        #training-placement #carouselExampleFade .carousel-item img {
            height: 15vh;
            width: 100%;
        }


        /* training-placement end */

        /* recognition-membership start */
        #recognition-membership {
            background-color: #F9EFC8;
        }

        #recognition-membership .recognition .card img {
            height: 19.5vh;
            width: 100%;
        }

        #recognition-membership .recognition .card {
            height: 19.5vh;
            overflow: hidden;
        }

        /* recognition-membership end */

        /* testimonials start */
        #testimonials {
            background-color: #F9EFC8;
        }

        #testimonials .swiper {
            width: 100%;
            padding-top: 50px;
            padding-bottom: 50px;
        }

        #testimonials .swiper-slide {
            background-position: center;
            background-size: cover;
            width: 30rem;
        }

        #testimonials .swiper-slide img {
            display: block;
            width: 100%;
            height: 20rem;
        }

        .testimonials .swiper-slide-shadow-left,
        .testimonials .swiper-slide-shadow-right {
            display: none;
        }


        #testimonials .swiper-button-next {
            color: #fbd13a;
            background-color: #7a0202;
            padding: 30px 28px 30px 34px;
            border-radius: 50%;
            border: 1px solid #fbd13a;
        }

        #testimonials .swiper-button-prev {
            color: #fbd13a;
            background-color: #7a0202;
            padding: 30px 31px 30px 30px;
            border-radius: 50%;
            border: 1px solid #fbd13a;
        }

        #testimonials .testimonials .review-person-image {
            height: 10vh;
            width: 10vh;
            border-radius: 50%;
        }

        #testimonials .testimonials .swiper-slide .card {
            background-color: #fff3e3bd;
        }

        /* testimonials end */
        /* getintouch start */
        #getintouch {
            background-color: #F9EFC8;
        }

        /* getintouch end */

        /* latest-blogs start */
        #latest-blogs {
            background-color: #F9EFC8;
        }

        #latest-blogs .blogs-img {
            height: 30vh;
            width: 100%;
            object-fit: cover;
        }

        /* latest-blogs end */
    </style>
    @endsection
    {{--main content start--}}
    <main id="main-content">
        <div class="card position-absolute top-0 start-0 w-100 h-100 border-0">
            <div class="card-body p-0">
                <video autoplay muted loop id="main-video" class="w-100">
                    <source src="{{ url('storage/app/public'). '/' . $landingComponent->landing_videofile }}" type="video/mp4" title="{{ $landingComponent->landing_videotagline }}">
                </video>
            </div>
        </div>
    </main>
    {{--main content end--}}

    {{--welcome section--}}
    <section class="welcome">
        <div class="container-fluid py-3">
            <h2 class="text-center second-font fw-bold fze-4 text-uppercase">{{ $landingComponent->landing_headline }}</h2>
        </div>
    </section>
    {{--welcome section--}}

    {{--details section--}}
    <section id="welcome">
        <div class="container-fluid p-5">
            <div class="card border-0 bg-transparent">
                <div class="card-body px-0">
                    <div class="row">
                        <div class="col me-4">
                            <div class="card border-0 d-flex justify-content-center rounded-2 align-items-center shadow-sm" style="background-color: #fbd13a;">
                                <div class="card-body">
                                    <p class="text-center"><i class="fa-solid p-3 rounded-circle shadow fze-1 main-font fa-book-open-reader" style="border: 1px solid #7a020236;"></i></p>
                                    <h2 class="text-center fze-3 main-font mt-3 fw-bold">306</h2>
                                    <h3 class="text-center fze-1 text-capitalize my-2 main-font fw-bold">courses</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col me-4">
                            <div class="card border-0 d-flex justify-content-center rounded-2 align-items-center shadow-sm" style="background-color: #fbd13a;">
                                <div class="card-body">
                                    <p class="text-center"><i class="fa-solid p-3 rounded-circle shadow fze-1 main-font fa-user-doctor" style="border: 1px solid #7a020236;"></i></p>
                                    <h2 class="text-center fze-3 main-font mt-3 fw-bold">306</h2>
                                    <h3 class="text-center fze-1 text-capitalize my-2 main-font fw-bold">students</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col me-4">
                            <div class="card border-0 d-flex justify-content-center rounded-2 align-items-center shadow-sm" style="background-color: #fbd13a;">
                                <div class="card-body">
                                    <p class="text-center"><i class="fa-solid p-3 rounded-circle shadow fze-1 main-font fa-graduation-cap" style="border: 1px solid #7a020236;"></i></p>
                                    <h2 class="text-center fze-3 main-font mt-3 fw-bold">306</h2>
                                    <h3 class="text-center fze-1 text-capitalize my-2 main-font fw-bold">placements</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col me-4">
                            <div class="card border-0 d-flex justify-content-center rounded-2 align-items-center shadow-sm" style="background-color: #fbd13a;">
                                <div class="card-body">
                                    <p class="text-center"><i class="fa-solid p-3 rounded-circle shadow fze-1 main-font fa-user-group" style="border: 1px solid #7a020236;"></i></p>
                                    <h2 class="text-center fze-3 main-font mt-3 fw-bold">306</h2>
                                    <h3 class="text-center fze-1 text-capitalize my-2 main-font fw-bold">members</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 d-flex justify-content-center rounded-2 align-items-center shadow-sm" style="background-color: #fbd13a;">
                                <div class="card-body">
                                    <p class="text-center"><i class="fa-solid p-3 rounded-circle shadow fze-1 main-font fa-school-circle-check" style="border: 1px solid #7a020236;"></i></p>
                                    <h2 class="text-center fze-3 main-font mt-3 fw-bold">306</h2>
                                    <h3 class="text-center fze-1 text-capitalize my-2 main-font fw-bold">study centers</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--details section--}}

    {{--social section--}}
    <section id="social">
        <div class="container-fluid p-5 pt-0">
            <div class="row">
                <div class="col-md-6 pe-3">
                    <div class="card border-0 py-2 mb-5 no-radius" style="background-color: #fbd13a; clip-path: polygon(0% 0%, 95% 0%, 100% 55%, 0% 985%);">
                        <div class="card-body">
                            <h2 class="fw-bold fze-4 main-font text-capitalize">take a campus tour<i class="fa-solid fa-angles-right ms-2"></i></h2>
                        </div>
                    </div>
                    <div class="row gallery">
                        <div class="col">
                            <div class="card h-100 bg-transaprent border-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="card border-0 bg-transparent rounded-2 shadow-sm">
                                                <div class="card-body">
                                                    <img src="{{ asset('assets/images/logo.png') }}" alt="logo" class="gallery-img">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card border-0 bg-transparent rounded-2 shadow-sm">
                                                <div class="card-body">
                                                    <img src="{{ asset('assets/images/logo.png') }}" alt="logo" class="gallery-img">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card border-0 bg-transparent rounded-2 shadow-sm">
                                                <div class="card-body">
                                                    <img src="{{ asset('assets/images/logo.png') }}" alt="logo" class="gallery-img">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card border-0 bg-transparent rounded-2 shadow-sm">
                                                <div class="card-body">
                                                    <img src="{{ asset('assets/images/logo.png') }}" alt="logo" class="gallery-img">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card border-0 bg-transparent rounded-2 shadow-sm">
                                                <div class="card-body">
                                                    <img src="{{ asset('assets/images/logo.png') }}" alt="logo" class="gallery-img">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card border-0 bg-transparent rounded-2 shadow-sm">
                                                <div class="card-body">
                                                    <img src="{{ asset('assets/images/logo.png') }}" alt="logo" class="gallery-img">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card border-0 bg-transparent rounded-2 shadow-sm">
                                                <div class="card-body">
                                                    <img src="{{ asset('assets/images/logo.png') }}" alt="logo" class="gallery-img">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card border-0 bg-transparent rounded-2 shadow-sm">
                                                <div class="card-body">
                                                    <img src="{{ asset('assets/images/logo.png') }}" alt="logo" class="gallery-img">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card border-0 bg-transparent rounded-2 shadow-sm">
                                                <div class="card-body">
                                                    <img src="{{ asset('assets/images/logo.png') }}" alt="logo" class="gallery-img">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 ps-2">
                    <div class="card border-0 py-2 mb-5 no-radius" style="background-color: #fbd13a; clip-path: polygon(0% 0%, 95% 0%, 100% 55%, 0% 985%);">
                        <div class="card-body">
                            <h2 class="fw-bold fze-4 main-font text-capitalize">important notices<i class="fa-solid fa-angles-right ms-2"></i></h2>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm rounded-2" style="height: 50vh !important; background-color: #fbd13a;">
                        <div class="card-body">
                            <marquee behavior="scroll" direction="up" class="h-100 w-100" onmouseenter="this.stop();" onmouseleave="this.start();">
                                <p class="py-2 px-2 rounded-2" style="background-color: #7a0202;"><a href="javascript:void(0)" class="text-capitalize second-font fze-1 text-truncate">example-notice</a></p>
                            </marquee>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--social section--}}

    {{--trending courses--}}
    <section id="trending-courses">
        <div class="container-fluid p-5 py-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-0 py-2 shadow-sm" style="background-color: #7a0202; margin-bottom: 4vh;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="fw-bold fze-4 second-font text-capitalize">trending courses</h2>
                            </div>
                        </div>
                    </div>
                    <div class="row our-courses">
                        <div class="col p-2 pb-4">
                            <div class="card rounded-2 overflow-hidden shadow p-2" style="height: 55vh; background-color: #7a020224; border: 1px solid #7a020254;">
                                <img src="{{ asset('assets/images/566.jpg') }}" class="courses-img mb-2 shadow-sm overflow-hidden rounded-2" alt="courses-1">
                                <div class="card-body d-flex align-items-center rounded-2 w-100" style="background-color: #7a0202;">
                                    <a href="javascript:void(0)" class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 me-1">Explore</a>
                                    <a href="javascript:void(0)" class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 ms-1">Apply Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="col p-2 pb-4">
                            <div class="card rounded-2 overflow-hidden shadow p-2" style="height: 55vh; background-color: #7a020224; border: 1px solid #7a020254;">
                                <img src="{{ asset('assets/images/566.jpg') }}" class="courses-img mb-2 shadow-sm overflow-hidden rounded-2" alt="courses-1">
                                <div class="card-body d-flex align-items-center rounded-2 w-100" style="background-color: #7a0202;">
                                    <a href="javascript:void(0)" class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 me-1">Explore</a>
                                    <a href="javascript:void(0)" class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 ms-1">Apply Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="col p-2 pb-4">
                            <div class="card rounded-2 overflow-hidden shadow p-2" style="height: 55vh; background-color: #7a020224; border: 1px solid #7a020254;">
                                <img src="{{ asset('assets/images/566.jpg') }}" class="courses-img mb-2 shadow-sm overflow-hidden rounded-2" alt="courses-1">
                                <div class="card-body d-flex align-items-center rounded-2 w-100" style="background-color: #7a0202;">
                                    <a href="javascript:void(0)" class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 me-1">Explore</a>
                                    <a href="javascript:void(0)" class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 ms-1">Apply Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="col p-2 pb-4">
                            <div class="card rounded-2 overflow-hidden shadow p-2" style="height: 55vh; background-color: #7a020224; border: 1px solid #7a020254;">
                                <img src="{{ asset('assets/images/566.jpg') }}" class="courses-img mb-2 shadow-sm overflow-hidden rounded-2" alt="courses-1">
                                <div class="card-body d-flex align-items-center rounded-2 w-100" style="background-color: #7a0202;">
                                    <a href="javascript:void(0)" class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 me-1">Explore</a>
                                    <a href="javascript:void(0)" class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 ms-1">Apply Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="col p-2 pb-4">
                            <div class="card rounded-2 overflow-hidden shadow p-2" style="height: 55vh; background-color: #7a020224; border: 1px solid #7a020254;">
                                <img src="{{ asset('assets/images/566.jpg') }}" class="courses-img mb-2 shadow-sm overflow-hidden rounded-2" alt="courses-1">
                                <div class="card-body d-flex align-items-center rounded-2 w-100" style="background-color: #7a0202;">
                                    <a href="javascript:void(0)" class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 me-1">Explore</a>
                                    <a href="javascript:void(0)" class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 ms-1">Apply Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--trending courses--}}

    {{--videos start--}}
    <section id="videos">
        <div class="container-fluid px-0">
            <div class="card no-radius border-0" style="background-color: #F9EFC8;">
                <div class="row g-0 align-items-center px-5">
                    <div class="col-md-2 py-5 d-flex justify-content-center align-items-center shadow-sm-end" style="background-color: #fbd13a;  clip-path: polygon(0% 0%, 80% 0%, 100% 50%, -135% 847%);">
                        <h2 class="fw-bold fze-4 main-font text-capitalize"><span class="font-s-2 fze-4">popular</span> <br>stories</h2>
                    </div>
                    <div class="col-md-10">
                        <div class="card-body p-0">
                            <div class="row videos">
                                <div class="col px-2" style="padding-top: .6vh;">
                                    <div class="card border-0 bg-transparent shadow-sm no-radius">
                                        <div class="card-body p-0">
                                            <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="youtube-images">
                                        </div>
                                    </div>
                                </div>
                                <div class="col px-2" style="padding-top: .6vh;">
                                    <div class="card border-0 bg-transparent shadow-sm no-radius">
                                        <div class="card-body p-0">
                                            <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="youtube-images">
                                        </div>
                                    </div>
                                </div>
                                <div class="col px-2" style="padding-top: .6vh;">
                                    <div class="card border-0 bg-transparent shadow-sm no-radius">
                                        <div class="card-body p-0">
                                            <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="youtube-images">
                                        </div>
                                    </div>
                                </div>
                                <div class="col px-2" style="padding-top: .6vh;">
                                    <div class="card border-0 bg-transparent shadow-sm no-radius">
                                        <div class="card-body p-0">
                                            <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="youtube-images">
                                        </div>
                                    </div>
                                </div>
                                <div class="col px-2" style="padding-top: .6vh;">
                                    <div class="card border-0 bg-transparent shadow-sm no-radius">
                                        <div class="card-body p-0">
                                            <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="youtube-images">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--videos end--}}

    {{--training and placement partners--}}
    <section id="training-placement">
        <div class="container-fluid p-5">
            <div class="card border-0 py-2 shadow-sm" style="background-color: #7a0202; margin-bottom: 4vh;">
                <div class="card-body">
                    <div class="d-flex justify-content-center align-items-center">
                        <h2 class="fw-bold fze-4 second-font text-capitalize">our training and placement partners</h2>
                    </div>
                </div>
            </div>
            <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row">
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row">
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row">
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pe-5 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 py-3">
                                <div class="card border-0 bg-transparent">
                                    <div class="card-body">
                                        <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="placement-partner" class="rounded-2 shadow-sm">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-center align-items-center mt-5">
                <a href="javascrpt:void(0)" class="btn shadow-none border-0 web-btn-2 px-4 py-2 fze font-500">View all partner's<i class="fa-solid fa-plus ms-2"></i></a>
            </div>
        </div>
    </section>
    {{--training and placement partners--}}

    {{--recognitionmembership start--}}
    <section id="recognition-membership">
        <div class="container-fluid pt-3 p-5 position-relative">
            <div class="card border-0 position-absolute z-1 no-radius w-25" style="background-color: #fbd13a; top: 11%; left: 2.5%; clip-path: polygon(0% 0%, 80% 0%, 100% 0%, -135% 847%); height: 20vh;">
                <div class="card-body d-flex justify-content-center align-items-center">
                    <h2 class="font-500 fze-4 main-font font-s-2 text-capitalize"><span class="fw-bold">recognition</span>, <span class="fw-bold">membership</span> & <span class="fw-bold">approvals</span></h2>
                </div>
            </div>
            <div class="row recognition">
                <div class="col p-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="recognition-images">
                        </div>
                    </div>
                </div>
                <div class="col p-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="recognition-images">
                        </div>
                    </div>
                </div>
                <div class="col p-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="recognition-images">
                        </div>
                    </div>
                </div>
                <div class="col p-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="recognition-images">
                        </div>
                    </div>
                </div>
                <div class="col p-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="recognition-images">
                        </div>
                    </div>
                </div>
                <div class="col p-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <img src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="recognition-images">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--recognitionmembership end--}}

    {{--testimonials start--}}
    <section id="testimonials">
        <div class="container-fluid p-5 pt-3">
            <h2 class="fw-bold fze-4 main-font text-capitalize text-center mb-2">testimonials</h2>
            <div class="d-flex justify-content-center align-items-center">
                <p class="font-500 fze-3 main-font w-50 text-center">Our lovely students feedback</p>
            </div>
            <div class="swiper testimonials mt-4">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="card border-0 shadow-sm p-3 pt-4">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img src="https://img.freepik.com/free-photo/closeup-young-hispanic-man-casuals-studio_662251-600.jpg" alt="person-img" class="review-person-image p-2 border shadow-sm me-2" style="border-color: #7a020236 !important;">
                                <div>
                                    <h4 class="text-capitalize fze font-500 main-font mb-1">john doe</h4>
                                    <h5 class="text-capitalize fze font-500 main-font">web developer</h5>
                                </div>
                            </div>
                            <div class="card-body py-0 px-2">
                                <i class="fa-solid fa-quote-left fze-3 third-font opacity-25"></i>
                                <p class="card-text text-center fze main-font">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                <div class="d-flex justify-content-center align-items-center my-2">
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1"></i>
                                </div>
                                <i class="fa-solid fa-quote-right fze-3 third-font float-end opacity-25"></i>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0 shadow-sm p-3 pt-4">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img src="https://img.freepik.com/free-photo/closeup-young-hispanic-man-casuals-studio_662251-600.jpg" alt="person-img" class="review-person-image p-2 border shadow-sm me-2" style="border-color: #7a020236 !important;">
                                <div>
                                    <h4 class="text-capitalize fze font-500 main-font mb-1">john doe</h4>
                                    <h5 class="text-capitalize fze font-500 main-font">web developer</h5>
                                </div>
                            </div>
                            <div class="card-body py-0 px-2">
                                <i class="fa-solid fa-quote-left fze-3 third-font opacity-25"></i>
                                <p class="card-text text-center fze main-font">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                <div class="d-flex justify-content-center align-items-center my-2">
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1"></i>
                                </div>
                                <i class="fa-solid fa-quote-right fze-3 third-font float-end opacity-25"></i>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0 shadow-sm p-3 pt-4">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img src="https://img.freepik.com/free-photo/closeup-young-hispanic-man-casuals-studio_662251-600.jpg" alt="person-img" class="review-person-image p-2 border shadow-sm me-2" style="border-color: #7a020236 !important;">
                                <div>
                                    <h4 class="text-capitalize fze font-500 main-font mb-1">john doe</h4>
                                    <h5 class="text-capitalize fze font-500 main-font">web developer</h5>
                                </div>
                            </div>
                            <div class="card-body py-0 px-2">
                                <i class="fa-solid fa-quote-left fze-3 third-font opacity-25"></i>
                                <p class="card-text text-center fze main-font">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                <div class="d-flex justify-content-center align-items-center my-2">
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1"></i>
                                </div>
                                <i class="fa-solid fa-quote-right fze-3 third-font float-end opacity-25"></i>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0 shadow-sm p-3 pt-4">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img src="https://img.freepik.com/free-photo/closeup-young-hispanic-man-casuals-studio_662251-600.jpg" alt="person-img" class="review-person-image p-2 border shadow-sm me-2" style="border-color: #7a020236 !important;">
                                <div>
                                    <h4 class="text-capitalize fze font-500 main-font mb-1">john doe</h4>
                                    <h5 class="text-capitalize fze font-500 main-font">web developer</h5>
                                </div>
                            </div>
                            <div class="card-body py-0 px-2">
                                <i class="fa-solid fa-quote-left fze-3 third-font opacity-25"></i>
                                <p class="card-text text-center fze main-font">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                <div class="d-flex justify-content-center align-items-center my-2">
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1"></i>
                                </div>
                                <i class="fa-solid fa-quote-right fze-3 third-font float-end opacity-25"></i>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0 shadow-sm p-3 pt-4">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img src="https://img.freepik.com/free-photo/closeup-young-hispanic-man-casuals-studio_662251-600.jpg" alt="person-img" class="review-person-image p-2 border shadow-sm me-2" style="border-color: #7a020236 !important;">
                                <div>
                                    <h4 class="text-capitalize fze font-500 main-font mb-1">john doe</h4>
                                    <h5 class="text-capitalize fze font-500 main-font">web developer</h5>
                                </div>
                            </div>
                            <div class="card-body py-0 px-2">
                                <i class="fa-solid fa-quote-left fze-3 third-font opacity-25"></i>
                                <p class="card-text text-center fze main-font">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                <div class="d-flex justify-content-center align-items-center my-2">
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1"></i>
                                </div>
                                <i class="fa-solid fa-quote-right fze-3 third-font float-end opacity-25"></i>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0 shadow-sm p-3 pt-4">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img src="https://img.freepik.com/free-photo/closeup-young-hispanic-man-casuals-studio_662251-600.jpg" alt="person-img" class="review-person-image p-2 border shadow-sm me-2" style="border-color: #7a020236 !important;">
                                <div>
                                    <h4 class="text-capitalize fze font-500 main-font mb-1">john doe</h4>
                                    <h5 class="text-capitalize fze font-500 main-font">web developer</h5>
                                </div>
                            </div>
                            <div class="card-body py-0 px-2">
                                <i class="fa-solid fa-quote-left fze-3 third-font opacity-25"></i>
                                <p class="card-text text-center fze main-font">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                <div class="d-flex justify-content-center align-items-center my-2">
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1"></i>
                                </div>
                                <i class="fa-solid fa-quote-right fze-3 third-font float-end opacity-25"></i>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0 shadow-sm p-3 pt-4">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img src="https://img.freepik.com/free-photo/closeup-young-hispanic-man-casuals-studio_662251-600.jpg" alt="person-img" class="review-person-image p-2 border shadow-sm me-2" style="border-color: #7a020236 !important;">
                                <div>
                                    <h4 class="text-capitalize fze font-500 main-font mb-1">john doe</h4>
                                    <h5 class="text-capitalize fze font-500 main-font">web developer</h5>
                                </div>
                            </div>
                            <div class="card-body py-0 px-2">
                                <i class="fa-solid fa-quote-left fze-3 third-font opacity-25"></i>
                                <p class="card-text text-center fze main-font">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                <div class="d-flex justify-content-center align-items-center my-2">
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1"></i>
                                </div>
                                <i class="fa-solid fa-quote-right fze-3 third-font float-end opacity-25"></i>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0 shadow-sm p-3 pt-4">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img src="https://img.freepik.com/free-photo/closeup-young-hispanic-man-casuals-studio_662251-600.jpg" alt="person-img" class="review-person-image p-2 border shadow-sm me-2" style="border-color: #7a020236 !important;">
                                <div>
                                    <h4 class="text-capitalize fze font-500 main-font mb-1">john doe</h4>
                                    <h5 class="text-capitalize fze font-500 main-font">web developer</h5>
                                </div>
                            </div>
                            <div class="card-body py-0 px-2">
                                <i class="fa-solid fa-quote-left fze-3 third-font opacity-25"></i>
                                <p class="card-text text-center fze main-font">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                <div class="d-flex justify-content-center align-items-center my-2">
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1"></i>
                                </div>
                                <i class="fa-solid fa-quote-right fze-3 third-font float-end opacity-25"></i>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0 shadow-sm p-3 pt-4">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img src="https://img.freepik.com/free-photo/closeup-young-hispanic-man-casuals-studio_662251-600.jpg" alt="person-img" class="review-person-image p-2 border shadow-sm me-2" style="border-color: #7a020236 !important;">
                                <div>
                                    <h4 class="text-capitalize fze font-500 main-font mb-1">john doe</h4>
                                    <h5 class="text-capitalize fze font-500 main-font">web developer</h5>
                                </div>
                            </div>
                            <div class="card-body py-0 px-2">
                                <i class="fa-solid fa-quote-left fze-3 third-font opacity-25"></i>
                                <p class="card-text text-center fze main-font">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                <div class="d-flex justify-content-center align-items-center my-2">
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1 me-2"></i>
                                    <i class="fa-solid fa-star second-font fze-1"></i>
                                </div>
                                <i class="fa-solid fa-quote-right fze-3 third-font float-end opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>
    {{--testimonials end--}}

    {{--get in touch--}}
    <section id="getintouch">
        <div class="container-fluid p-5 pt-2">
            <h2 class="fw-bold fze-4 main-font text-center text-capitalize mb-3">register now</h2>
            <div class="d-flex justify-content-center align-items-center">
                <p class="font-500 fze main-font w-50 text-center">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ut cumque dignissimos maiores iure aspernatur fugit nihil. consectetur adipisicing elit. Ut cumque dignissimos maiores iure aspernatur fugit nihil.</p>
            </div>
            <div class="card border-0 shadow-sm mt-5 mx-5" style="background-color: #7a02021c;">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 h-100 pe-2">
                            <div class="card border-0 shadow-sm h-100" style="background-color: #fbd13aa1;">
                                <div class="card-body h-100 py-3">
                                    <h5 class="text-capitalize fze-1 mb-4 third-font font-500 mt-3">let's get started!</h5>
                                    <h3 class="text-capitalize fze-3 mb-4 main-font fw-bold font-s-2">globe allied healthcare skill council</h3>
                                    <p class="text-capitalize fze mb-4 main-font font-500">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Tenetur laborum earum voluptatum veritatis eveniet facilis maxime harum. Eligendi esse eaque voluptatibus facere distinctio? Mollitia natus tenetur ducimus, at impedit nostrum.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 ps-1">
                            <div class="card border-0">
                                <div class="card-body">
                                    <form>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control shadow-none" id="register-user-name" name="register-user-name" placeholder="John Doe">
                                            <label for="register-user-name">Full Name</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="email" class="form-control shadow-none" id="register-user-email" name="register-user-email" placeholder="John@gmail.com">
                                            <label for="register-user-email">Email Address</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="number" class="form-control shadow-none" id="register-user-contact-number" name="register-user-contact-number" placeholder="+919163715179">
                                            <label for="register-user-contact-number">Contact Number</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <select class="form-select pt-0 shadow-none" id="register-user-department">
                                                <option selected>Choose Your Interested Department</option>
                                                <option value="1">One</option>
                                                <option value="2">Two</option>
                                                <option value="3">Three</option>
                                            </select>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <select class="form-select pt-0 shadow-none" id="register-user-course">
                                                <option selected>Choose Your Interested Course</option>
                                                <option value="1">One</option>
                                                <option value="2">Two</option>
                                                <option value="3">Three</option>
                                            </select>
                                        </div>
                                        <div class="form-floating mb-4">
                                            <textarea class="form-control shadow-none" id="register-user-message" style="height: 100px" placeholder="Leave some comments here."></textarea>
                                            <label for="register-user-message">Message</label>
                                        </div>
                                        <button type="submit" class="btn shadow-none web-btn-2 px-4 py-2 fze font-500">Submit<i class="bi bi-send-plus ms-2"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--get in touch--}}

    {{--latest-blogs--}}
    <section id="latest-blogs">
        <div class="container-fluid p-5 pt-3">
            <h2 class="fw-bold fze-4 main-font text-center text-capitalize">latest blogs</h2>
            <div class="card-group mt-5 px-5">
                <div class="card border-0 shadow-sm mx-2 rounded-2 overflow-hidden" style="background-color: #fff3e3;">
                    <img src="https://cdn-front.freepik.com/images/ai/image-generator/gallery/magnific-cat.webp" class="card-img-top blogs-img" alt="">
                    <div class="card-body">
                        <h5 class="card-title font-500 main-font">Card title</h5>
                        <p class="card-text main-font">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                    </div>
                    <div class="card-footer">
                        <small class="opacity-50 main-font">Last updated 3 mins ago</small>
                    </div>
                </div>
                <div class="card border-0 shadow-sm mx-2 rounded-2 overflow-hidden" style="background-color: #fff3e3;">
                    <img src="https://cdn-front.freepik.com/images/ai/image-generator/gallery/magnific-cat.webp" class="card-img-top blogs-img" alt="">
                    <div class="card-body">
                        <h5 class="card-title font-500 main-font">Card title</h5>
                        <p class="card-text main-font">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                    </div>
                    <div class="card-footer">
                        <small class="opacity-50 main-font">Last updated 3 mins ago</small>
                    </div>
                </div>
                <div class="card border-0 shadow-sm mx-2 rounded-2 overflow-hidden" style="background-color: #fff3e3;">
                    <img src="https://cdn-front.freepik.com/images/ai/image-generator/gallery/magnific-cat.webp" class="card-img-top blogs-img" alt="">
                    <div class="card-body">
                        <h5 class="card-title font-500 main-font">Card title</h5>
                        <p class="card-text main-font">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                    </div>
                    <div class="card-footer">
                        <small class="opacity-50 main-font">Last updated 3 mins ago</small>
                    </div>
                </div>
                <div class="card border-0 shadow-sm mx-2 rounded-2 overflow-hidden" style="background-color: #fff3e3;">
                    <img src="https://cdn-front.freepik.com/images/ai/image-generator/gallery/magnific-cat.webp" class="card-img-top blogs-img" alt="">
                    <div class="card-body">
                        <h5 class="card-title font-500 main-font">Card title</h5>
                        <p class="card-text main-font">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                    </div>
                    <div class="card-footer">
                        <small class="opacity-50 main-font">Last updated 3 mins ago</small>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-center align-items-center mt-5">
                <a href="javascrpt:void(0)" class="btn shadow-none border-0 web-btn-2 px-4 py-2 fze font-500">View more<i class="fa-solid fa-plus ms-2"></i></a>
            </div>
        </div>
    </section>
    {{--latest-blogs--}}

    {{--login-pannel modal--}}
    <x-login-panel />
    {{--login-pannel modal--}}

    <x-Footer />
    @section('extrajscdns')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js" integrity="sha512-HGOnQO9+SP1V92SrtZfjqxxtLmVzqZpjFFekvzZVWoiASSQgSr4cw9Kqd2+l8Llp4Gm0G8GIFJ4ddwZilcdb8A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @endsection
    @section('extrajs')
    <script>
        $(document).ready(function() {
            $('.gallery').slick({
                dots: false,
                infinite: true,
                speed: 300,
                arrows: false,
                slidesToShow: 1,
                slidesToScroll: 1,
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1,
                            infinite: true,
                        }
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });
            $('.our-courses').slick({
                arrows: true,
                infinite: true,
                speed: 300,
                slidesToShow: 4,
                slidesToScroll: 1,
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 1,
                            infinite: true,
                            dots: true
                        }
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });

            $('#trending-courses').find('.slick-next, .slick-prev').addClass('shadow-sm rounded-2');
            $(document).on('click', '#trending-courses .slick-arrow', function() {
                $(this).css({
                    'background-color': '#fbd13a',
                    'border-color': '#7a0202'
                }).siblings('.slick-arrow').css({
                    'background-color': '#7a0202',
                    'border-color': '#fbd13a'
                });
            });

            $('.videos').slick({
                dots: false,
                arrows: false,
                infinite: true,
                speed: 300,
                autoplay: true,
                autoplaySpeed: 2000,
                slidesToShow: 4,
                slidesToScroll: 1,
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 1,
                            infinite: true,
                            dots: false
                        }
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });

            $('.recognition').slick({
                dots: false,
                arrows: false,
                infinite: true,
                speed: 300,
                autoplay: true,
                autoplaySpeed: 2000,
                slidesToShow: 4,
                slidesToScroll: 1,
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 1,
                            infinite: true,
                            dots: false
                        }
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });

            var swiper = new Swiper(".testimonials", {
                effect: "coverflow",
                grabCursor: true,
                slidesPerView: 4,
                loop: true,
                coverflowEffect: {
                    rotate: 50,
                    stretch: 0,
                    depth: 100,
                    modifier: 1,
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
            });


        });
    </script>
    @endsection
</x-DefaultLayout>