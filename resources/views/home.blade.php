<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brilliaant Career Solution</title>

    <!-- favicon start -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/Brilliaant Logo PNG.png') }}">
    <!-- favicon end -->

    <!-- bootstrap css cdn start -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- bootstrap css cdn end -->

    <!-- fontawesome cdn start -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- fontawesome cdn end -->

    <!-- google font link start -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- google font link end -->

    <!-- jquery ui css link -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">

    <!-- sweetalert css cdn -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- swiper css link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- slick css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css" integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- slick css 2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" integrity="sha512-yHknP1/AwR+yx26cB1y0cjvQUMvEa2PFzt1c9LlS4pRQ5NOTZFWbhBig+X9G9eYW/8m0/4OXNx8pxJ6z57x0dw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        * {
            font-family: "Montserrat", sans-serif;
            font-optical-sizing: auto;
            font-style: normal;
            padding: 0px;
            margin: 0px;
            box-sizing: border-box;
        }

        a {
            text-decoration: none;
        }

        p a {
            text-decoration: none;
            color: #CA0000;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            padding: 0px;
            margin: 0px;
        }

        /* for popup */
        .swal2-popup {
            width: 55rem;
            height: 35rem;
        }

        .swal2-html-container {
            height: 100%;
        }

        /* for popup */

        /* navbar start */
        .logo-image {
            height: 115px;
            width: auto;
        }

        .navbar {
            position: absolute;
            top: 0px;
            left: 0;
            right: 0;
            z-index: 1;
            background: radial-gradient(circle, rgba(2, 0, 36, 1) 0%, rgba(39, 121, 9, 1) 100%, rgba(0, 212, 255, 1) 100%);
        }

        .navbar .navbar-nav .dropdown-menu .custom-drp {
            display: flex;
            justify-content: space-around;
            background-color: #CA0000;
            padding: 10px;
        }

        .navbar .navbar-nav .custom-menu {
            left: 0px;
            border-radius: 0px;
            width: 63rem;
            border: none;
            background-color: transparent;
            padding-top: 0;
        }

        .navbar .navbar-nav .custom-menu-2 {
            left: -191px;
            border-radius: 0px;
            width: 63rem;
            border: none;
            background-color: transparent;
            padding-top: 0;
        }

        .navbar .navbar-nav .custom-menu-3 {
            left: -374px;
            border-radius: 0px;
            width: 63rem;
            border: none;
            background-color: transparent;
            padding-top: 0;
        }

        .navbar .navbar-nav .custom-menu-4 {
            left: -590px;
            border-radius: 0px;
            width: 63rem;
            border: none;
            background-color: transparent;
            padding-top: 0;
        }

        .navbar .navbar-nav .custom-menu-5 {
            left: -839px;
            border-radius: 0px;
            width: 63rem;
            border: none;
            background-color: transparent;
            padding-top: 0;
        }

        .dropdown-item {
            outline: none;
        }

        .dropdown-item:active {
            background-color: transparent;
        }

        .dropdown-item:focus {
            background-color: transparent;
        }

        .dropdown-item:hover {
            background-color: transparent;
        }

        /* navbar end */

        /* banner start */
        #br-banner {
            height: 110vh;
        }

        #br-banner .item-first {
            background-image: url("{{ asset('assets/images/landing.png') }}");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: inherit;
        }

        #br-banner .carousel-item {
            height: 110vh;
        }

        #br-banner .carousel-control-next-icon {
            background-image: url("{{ asset('assets/images/right-white.svg') }}");
            background-size: 50px;
            background-color: transparent;
            padding: 25px 28px 25px 25px;
            border-radius: 50px;
            transition: 0.3s;
        }

        #br-banner .carousel-control-next-icon:hover {
            background-color: #D94A44;
        }

        #br-banner .carousel-control-next {
            height: 5px;
            width: 30px;
            position: absolute;
            top: 50%;
            bottom: 50%;
            right: 45px;
            opacity: 10;
        }

        #br-banner .carousel-control-prev {
            height: 5px;
            width: 30px;
            position: absolute;
            top: 50%;
            bottom: 50%;
            left: 45px;
            opacity: 10;
        }

        #br-banner .carousel-control-prev-icon {
            background-image: url("{{ asset('assets/images/left-white.svg') }}");
            background-size: 50px;
            background-color: transparent;
            padding: 25px 28px 25px 25px;
            border-radius: 50px;
            transition: 0.3s;
        }

        #br-banner .carousel-control-prev-icon:hover {
            background-color: #D94A44;
        }

        #br-banner .carousel-item .lh-base {
            font-size: 65px;
        }

        #br-banner .vertical-line {
            background-color: #fff;
            height: 3px;
            width: 30%;
        }

        #br-banner .horizontal-line-1 {
            background-color: #fff;
            height: 180px;
            width: 3px;
            margin-bottom: 25px;
            margin-left: 15px;
        }

        #br-banner .horizontal-line-2 {
            background-color: #fff;
            height: 180px;
            width: 3px;
            margin-top: 25px;
            margin-left: 15px;
        }

        /* banner end */

        /* services start */
        #brilliaant-services {
            position: relative;
            padding: 0 70px;
            background-color: #F5E5CE;
        }

        /* services end */

        /* value-added start */
        #value-added {
            background-color: #F5E5CE;
        }

        #value-added .heading {
            color: #442C08;
            text-transform: uppercase;
        }

        /* value-added end */

        /* students card start */
        #students-card {
            position: relative;
            background-color: #1C5A05;
            height: 844px;
            border-bottom: 20px solid #F6A12C;
        }

        .animate {
            transform: translate3d(0, 0, 0);
            perspective: 1000;
            filter: blur(0);
            animation-iteration-count: 1;
            animation-fill-mode: forwards;
            transform-origin: center left;
        }

        .animate--shrink {
            animation-duration: 1s;
            animation-name: shrink;
            animation-timing-function: linear;
        }

        .animate--grow {
            animation-duration: 1s;
            animation-timing-function: linear;
            animation-name: grow;
        }

        .slick-slider {
            position: relative;
            display: block;
            box-sizing: border-box;
            user-select: none;
            touch-action: pan-y;
        }

        .slick-list {
            position: relative;
            overflow: hidden;
            display: block;
            margin: 0;
            padding: 0;
        }

        .slick-slider .slick-track,
        .slick-slider .slick-list {
            transform: translate3d(0, 0, 0);
        }

        .slick-track {
            position: relative;
            left: 0;
            top: 0;
            display: block;
        }

        .slick-slide {
            float: left;
            height: 100%;
            min-height: 1px;
            display: none;
        }

        .slick-arrow.slick-hidden {
            display: none;
        }

        .slick-current {
            position: relative;
        }

        .hero__title .slick-slide {
            padding-bottom: 15px;
        }

        .hero__title .slick-current>span {
            box-sizing: border-box;
            display: block;
            animation-name: shrink;
        }

        .hero__title .slick-current+.slick-slide>span {
            animation-name: grow;
        }


        /* students card end */

        /* overview start */
        #overview {
            border-bottom: 20px solid #F6A12C;
        }

        /* overview end */

        /* testimonials start */
        #testimonials {
            background-color: #1C5A05;
            position: relative;
        }

        #testimonials .swiper {
            width: 100%;
            height: 100%;
            padding: 0px 72px;
        }

        #testimonials .swiper-slide {
            text-align: center;
            font-size: 18px;
            background: transparent;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #testimonials .swiper-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        #testimonials .swiper-button-next {
            color: #fff;
            background-color: #F6A12C;
            padding: 28px;
            margin-right: -9px;
            border-radius: 10px;
        }

        #testimonials .swiper-button-prev {
            color: #fff;
            background-color: #F6A12C;
            padding: 28px;
            margin-left: -9px;
            border-radius: 10px;
        }

        /* testimonials end */

        /* videos start */
        #videos {
            background-color: #CA0000;
            position: relative;
            padding-left: 85px;
            padding-right: 85px;
            border-bottom: 20px solid #F6A12C;
        }

        #videos .slick-slide {
            margin-right: 62px;
        }

        #videos .slick-list {
            margin-left: 60px;
        }

        /* videos end */

        /* partners start */
        #partners {
            position: relative;
        }

        /* partners end */

        /* blog start */
        #blog {
            background-image: url("{{ asset('assets/images/blog-back-2.jpg') }}");
            background-repeat: no-repeat;
            background-size: cover;
            height: 650px;
            position: relative;
            display: flex;
            justify-content: left;
            align-items: center;
        }

        /* blog end */

        /* courses start */
        #our-courses {
            background: url("{{ asset('assets/images/corses-back.png') }}");
            position: relative;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        #our-courses .swiper {
            width: 100%;
            height: 100%;
            padding: 0px 72px;
        }

        #our-courses .swiper-slide {
            text-align: center;
            font-size: 18px;
            background: transparent;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #our-courses .swiper-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        #our-courses .swiper-button-next {
            color: #fff;
            background-color: #F6A12C;
            padding: 28px;
            margin-right: -9px;
            border-radius: 10px;
        }

        #our-courses .swiper-button-prev {
            color: #fff;
            background-color: #F6A12C;
            padding: 28px;
            margin-left: -9px;
            border-radius: 10px;
        }

        /* courses end */

        /* preview start */
        #preview {
            position: relative;
            background-color: #F5E5CE;
        }

        /* preview end */

        /* footer start */
        #footer {
            position: relative;
            border-bottom: 50px solid #F6A12C;
            background-color: #CA0000;
        }

        #footer iframe {
            border-radius: 20px;
            height: 360px;
            width: auto;
        }

        #footer i {
            color: #CA0000;
        }

        /* footer end */

        /* float start */
        .float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 30px;
            background-color: #fbd03a;
            border: 2px solid #7a0202;
            color: #fff;
            border-radius: 50px;
            text-align: center;
            z-index: 10;
        }

        .float1 {
            position: fixed;
            width: 65px;
            height: 65px;
            bottom: 40px;
            left: 40px;
            background-color: #25d366;
            color: #fff;
            border-radius: 50px;
            text-align: center;
            z-index: 10
        }

        .my-float {
            margin-top: 10px;
            font-size: 35px
        }

        .my-float1 {
            margin-top: 15px;
            font-size: 35px
        }

        /* float end */
    </style>
</head>

<body style="position: relative;">

    

    <!-- banner start -->
    <section id="br-banner">
        <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active item-first">
                    <div class="row">
                        <div class="col-md-6 d-flex justify-content-start align-items-center" style="height: 110vh; padding-left: 110px;">
                            <div class="me-5">
                                <div class="horizontal-line-1"></div>
                                <a href="" target="_blank"><i class="fa-brands fa-linkedin-in text-dark fs-4 mb-5 bg-light" style="border-radius: 50%; padding: 9px;"></i></a><br>
                                <a href="" target="_blank"><i class="fa-brands fa-facebook-f text-dark fs-4 mb-5 bg-light" style="border-radius: 50%; padding: 9px 12px;"></i></a><br>
                                <a href="" target="_blank"><i class="fa-brands fa-youtube text-dark fs-4 mb-5 bg-light" style="border-radius: 50%; padding: 9px 7px;"></i></a><br>
                                <a href="" target="_blank"><i class="fa-brands fa-instagram text-dark fs-4 mb-5 bg-light" style="border-radius: 50%; padding: 9px;"></i></a><br>
                                <a href="" target="_blank"><i class="fa-brands fa-twitter text-dark fs-4 bg-light" style="border-radius: 50%; padding: 9px;"></i></a>
                                <div class="horizontal-line-2"></div>
                            </div>
                            <div>
                                <h1 class="text-light text-capitalize lh-base"><span style="color: #FE9901;"></span> <br>career solution</h1>
                                <div class="vertical-line mt-2"></div>
                                <h6 class="text-capitalize mt-4 fs-4 fst-italic" style="color: #FE9901;">suggestions to build your career</h6>
                                <h3 class="text-capitalize mt-5 mb-3 text-light">start your new journey</h3>
                                <h6 class="text-capitalize mb-3" style="color: #FE9901;">canada, new zealand, australia, uk, usa, europe</h6>
                                <h6 class="text-capitalize text-light">which is your dream destination?</h6>
                                <div class="d-flex mt-5">
                                    <button class="mt-5 text-capitalize btn text-light px-3 py-2 fs-4 me-5" style="background-color: #FE9901; border-radius: 0px;">contact us</button>
                                    <a href="tel:9477008515" class="mt-5 text-capitalize btn text-light px-3 py-2 fs-4" style="background-color: #FE9901; border-radius: 0px;">call now</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6"></div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/images/br-2nd.png') }}" class="d-block w-100" alt="landing-image-2">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>
    <!-- banner end -->

    <!-- service start -->
    <section id="brilliaant-services">
        <div style="height: 60vh; background-color: #F6A12C; position: absolute; left: 0%; top: 20%; width: 70px;"></div>
        <div style="height: 60vh; background-color: #F6A12C; position: absolute; right: 0%; top: 20%; width: 70px;"></div>
        <div class="p-5" style="background-color: #CA0000;">
            <div class="d-flex justify-content-center">
                <h2 class="text-uppercase text-center px-3 py-2 fw-bold" style="color: #FFF2BD; background-color: #D94A44; width: 50%; border-radius: 25px;">pick a service for career guidance</h2>
            </div>
            <div class="d-flex mt-5">
                <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                    <img src="{{ asset('assets/images/mbbs.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                    <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                    <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">mbbs</h5>
                </div>
                <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                    <img src="{{ asset('assets/images/bds.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                    <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                    <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">bds</h5>
                </div>
                <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                    <img src="{{ asset('assets/images/mdms.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                    <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                    <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">md/ms</h5>
                </div>
                <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                    <img src="{{ asset('assets/images/bpt.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                    <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                    <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">bpt</h5>
                </div>
                <div class="card border-0 align-items-center justify-content-center" style="background-color: transparent;">
                    <img src="{{ asset('assets/images/bsc-nursing.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                    <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                    <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">b.sc. nursing</h5>
                </div>
            </div>
            <div class="d-flex mt-5">
                <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                    <img src="{{ asset('assets/images/pharma.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                    <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                    <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">b. pharma</h5>
                </div>
                <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                    <img src="{{ asset('assets/images/b-tech.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                    <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                    <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">b.tech</h5>
                </div>
                <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                    <img src="{{ asset('assets/images/mba.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                    <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                    <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">mba</h5>
                </div>
                <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                    <img src="{{ asset('assets/images/llb.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                    <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                    <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">llb</h5>
                </div>
                <div class="card border-0 align-items-center justify-content-center" style="background-color: transparent;">
                    <img src="{{ asset('assets/images/phd.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                    <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                    <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">ph.d.</h5>
                </div>
            </div>
        </div>
    </section>
    <!-- service end -->

    <!-- value added services start -->
    <section id="value-added" class="p-5">
        <div class="d-flex justify-content-center mb-5">
            <div style="height: 2px; width: 80%; background-color: #442C08;"></div>
        </div>
        <h2 class="heading text-center fw-bold fs-1">our value added services</h2>
        <div class="d-flex justify-content-evenly pt-5 pb-4">
            <div class="card" style="width: 35rem; background-color: transparent; border: 2px solid #111;  border-radius: 25px;">
                <div class="justify-content-evenly d-flex">
                    <div></div>
                    <div style="margin-bottom: -45px; margin-left: 70px;">
                        <a href="#" class="btn mt-5 px-5 py-2 fs-5 text-light" style="border-radius: 35px; background-color: #1C5A05;">Career Counselling</a>
                    </div>
                </div>
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <img src="{{ asset('assets/images/g-1.png') }}" class="card-img-top" alt="..." style="height: 200px; width: 200px;">
                    </div>
                    <div>
                        <h5 class="card-title mt-5">Career counseling matches students' strengths with top courses, guiding applications and ensuring promising careers.</h5>
                    </div>
                </div>

            </div>
            <div class="card" style="width: 35rem; background-color: transparent; border: 2px solid #111;  border-radius: 25px;">
                <div class="justify-content-evenly d-flex">
                    <div></div>
                    <div>
                        <a href="#" class="btn mt-5 px-5 py-2 fs-5 text-light" style="margin-bottom: -45px; margin-left: 50px; border-radius: 35px; background-color: #1C5A05;">University Selection</a>
                    </div>
                </div>
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <img src="{{ asset('assets/images/g-4.png') }}" class="card-img-top" alt="..." style="height: 200px; width: 200px ;">
                    </div>
                    <div>
                        <h5 class="card-title mt-5">University selection involves matching strengths with top courses, guiding applications, and ensuring promising career paths.</h5>
                    </div>
                </div>
            </div>
            <div class="card" style="width: 35rem; background-color: transparent; border: 2px solid #111;  border-radius: 25px;">
                <div class="justify-content-evenly d-flex">
                    <div></div>
                    <div>
                        <a href="#" class="btn mt-5 px-5 py-2 fs-5 text-light" style="margin-bottom: -45px; border-radius: 35px; background-color: #1C5A05;">Visa Document</a>
                    </div>
                </div>
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <img src="{{ asset('assets/images/g-3.png') }}" class="card-img-top" alt="..." style="height: 200px; width: 200px ;">
                    </div>
                    <div>
                        <h5 class="card-title mt-5">Visa documentation, the most tedious and demanding aspect of their overseas education process.</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-evenly pb-5 pt-4 align-items-center">
            <div class="card" style="width: 35rem; background-color: transparent; border: 2px solid #111;  border-radius: 25px;">
                <div class="justify-content-evenly d-flex">
                    <div></div>
                    <div>
                        <a href="#" class="btn mt-5 px-5 py-2 fs-5 text-light" style="margin-bottom: -45px; margin-right: 25px; border-radius: 35px; background-color: #1C5A05;">Student Visa</a>
                    </div>
                </div>
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <img src="{{ asset('assets/images/g-2.png') }}" class="card-img-top" alt="..." style="height: 200px; width: 200px ;">
                    </div>
                    <div>
                        <h5 class="card-title mt-5">Student visas enable studying top international courses, guiding applications, ensuring legal entry, and promising global education.</h5>
                    </div>
                </div>
            </div>
            <div class="card" style="width: 35rem; background-color: transparent; border: 2px solid #111;  border-radius: 25px;">
                <div class="justify-content-evenly d-flex">
                    <div></div>
                    <div>
                        <a href="#" class="btn mt-5 px-5 py-2 fs-5 text-light" style="margin-bottom: -45px; border-radius: 35px; background-color: #1C5A05;">Go somewhere</a>
                    </div>
                </div>
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <img src="{{ asset('assets/images/g-4.png') }}" class="card-img-top" alt="..." style="height: 200px; width: 200px ;">
                    </div>
                    <div>
                        <h5 class="card-title mt-5">Visa documentation, the most tedious and demanding aspect of their overseas education process.</h5>
                    </div>
                </div>
            </div>
            <div class="card" style="width: 35rem; background-color: transparent; border: 2px solid #111;  border-radius: 25px;">
                <div class="justify-content-evenly d-flex">
                    <div></div>
                    <div>
                        <a href="#" class="btn mt-5 px-5 py-2 fs-5 text-light" style="margin-bottom: -45px; border-radius: 35px; background-color: #1C5A05;">Go somewhere</a>
                    </div>
                </div>
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <img src="{{ asset('assets/images/g-3.png') }}" class="card-img-top" alt="..." style="height: 200px; width: 200px ;">
                    </div>
                    <div>
                        <h5 class="card-title mt-5">Visa documentation, the most tedious and demanding aspect of their overseas education process.</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center mt-4">
            <div style="height: 2px; width: 80%; background-color: #442C08;"></div>
        </div>
    </section>
    <!-- value added services end -->

    <!-- student card start -->
    <section id="students-card" class="ps-5">
        <div class="row" style="--bs-gutter-x: 0rem; height: 800px;">
            <div class="col-md-6" style="background-color: #C87E1F;">
                <div style="position: absolute; top: 10%; left: 10%; z-index: 2;">
                    <img src="https://images.pexels.com/photos/256490/pexels-photo-256490.jpeg" alt="" style="height: 420px; width: 380px;">
                </div>
                <div style="position: absolute; top: 43%; left: 20%; z-index: 1;">
                    <img src="https://images.pexels.com/photos/207684/pexels-photo-207684.jpeg?auto=compress&cs=tinysrgb&w=600" alt="" style="height: 420px; width: 380px;">
                </div>
            </div>
            <div class="col-md-6 p-5" style="background-color: #CA0000;">
                <h1 class="text-uppercase mt-3 text-light fs-1 fw-bold">our students</h1>
                <div class="d-flex align-items-center">
                    <h3 class="text-uppercase text-light fs-2 me-3 mb-0">study at</h3>
                    <div style="height: 4px; width: 70%; background-color: #fff;"></div>
                </div>
                <div class="d-flex justify-content-center align-items-center mt-5">
                    <div style="height: 550px; width: 2px; background-color: #B94A43; margin-right: 25px;"></div>
                    <div class="card p-5" style="width: 40rem; background-color: #B94A43; height: 550px;">
                        <div class="hero__title" id="animatedHeading">
                            <div class="slick-dupe"><span class="hero__title-misc animate">
                                    <img src="{{ asset('assets/images/u-1.jpg') }}" class="card-img-top mb-4" alt="..." style="height: 100px;">
                                </span></div>
                            <div class="slick-dupe"><span class="hero__title-misc animate">
                                    <img src="{{ asset('assets/images/u-2.jpg') }}" class="card-img-top mb-4" alt="..." style="height: 100px;">
                                </span></div>
                            <div class="slick-dupe"><span class="hero__title-misc animate">
                                    <img src="{{ asset('assets/images/u-3.jpg') }}" class="card-img-top mb-4" alt="..." style="height: 100px;">
                                </span></div>
                            <div class="slick-dupe"><span class="hero__title-misc animate">
                                    <img src="{{ asset('assets/images/u-4.jpg') }}" class="card-img-top mb-4" alt="..." style="height: 100px;">
                                </span></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- student card end -->

    <!-- overview start -->
    <section id="overview" class="p-5">
        <div class="row align-items-center">
            <div class="col-md-6 d-flex justify-content-center">
                <div style="border: 2px solid #CA0000; border-radius: 50%;">
                    <div class="p-5" style="background-color: #CA0000; border-radius: 50%; height: 370px; width: 400px; display: flex; justify-content: center; align-items: center; margin: 8px;">
                        <h1 class="text-light text-uppercase text-center">thousands<br> of people<br> choose</h1>
                    </div>
                </div>
            </div>
            <div class="col-md-1">
                <div style="height: 360px; width: 3px; background-color: #CA0000;"></div>
            </div>
            <div class="col-md-5 align-items-center">
                <div class="d-flex" style="margin-left: -50px;">
                    <div>
                        <div class="d-flex align-items-center">
                            <div class="mb-3" style="border: 2px solid #1c5a05; border-radius: 50%;">
                                <div class="p-3" style="background-color: #1c5a05; border-radius: 50%; height: 60px; width: 60px; display: flex; justify-content: center; align-items: center; margin: 8px;">
                                    <p class="mb-0 text-light">18+</p>
                                </div>
                            </div>
                            <div class="ms-5" style="border-bottom: 2px dashed #1C5A05;">
                                <div>
                                    <p class="text-uppercase fw-bold p-3 fs-5" style="background-color: #EEB36F; color: #1C5A05; border-radius: 30px;">years of experience</p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="mb-3" style="border: 2px solid #1c5a05; border-radius: 50%;">
                                <div class="p-3" style="background-color: #1c5a05; border-radius: 50%; height: 60px; width: 60px; display: flex; justify-content: center; align-items: center; margin: 8px;">
                                    <p class="mb-0 text-light">11+</p>
                                </div>
                            </div>
                            <div class="ms-5" style="border-bottom: 2px dashed #1C5A05;  width: 185%;">
                                <div>
                                    <p class="text-uppercase fw-bold p-3 fs-5 text-center" style="background-color: #EEB36F; color: #1C5A05; border-radius: 30px;">branches</p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="mb-3" style="border: 2px solid #1c5a05; border-radius: 50%;">
                                <div class="p-3" style="background-color: #1c5a05; border-radius: 50%; height: 60px; width: 60px; display: flex; justify-content: center; align-items: center; margin: 8px;">
                                    <p class="mb-0 text-light">400+</p>
                                </div>
                            </div>
                            <div class="ms-5" style="border-bottom: 2px dashed #1C5A05; width: 155%;">
                                <div>
                                    <p class="text-uppercase fw-bold p-3 fs-5 text-center" style="background-color: #EEB36F; color: #1C5A05; border-radius: 30px;">universities</p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="mb-3" style="border: 2px solid #1c5a05; border-radius: 50%;">
                                <div class="p-3" style="background-color: #1c5a05; border-radius: 50%; height: 60px; width: 60px; display: flex; justify-content: center; align-items: center; margin: 8px;">
                                    <p class="mb-0 text-light">2000+</p>
                                </div>
                            </div>
                            <div class="ms-5">
                                <div>
                                    <p class="text-uppercase fw-bold p-3 fs-5 text-center" style="background-color: #EEB36F; color: #1C5A05; border-radius: 30px; width: 150%;">programmes</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- overview end -->

    <!-- student testimonials start -->
    <section id="testimonials" class="p-5">
        <h2 class="text-uppercase text-light text-center fw-bold fs-1">our students testimonials</h2>
        <div style="position: absolute; left: 4%; top: 16%;"><i class="fa-solid fa-quote-left" style="font-size: 110px; color: #99A156;"></i></div>
        <div class="p-5 mt-3" style="border-radius: 20px; background-color: #537E39;">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div style="background-color: #F5E5CE;">
                            <div class="card py-3 align-items-center" style="width: 18rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-1.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-2">
                                    <h5 class="card-title text-capitalize fw-bold" style="color: #1C5A05;">saikat ghosh</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Outstanding vocational training with expert instructors and hands-on experience. Truly prepared me for my career.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div style="background-color: #F5E5CE;">
                            <div class="card py-3 align-items-center" style="width: 18rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-2.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-2">
                                    <h5 class="card-title text-capitalize fw-bold" style="color: #1C5A05;">trina kumari</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Exceptional software development training with expert instructors and practical projects. Highly recommended for career advancement.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div style="background-color: #F5E5CE;">
                            <div class="card py-3 align-items-center" style="width: 18rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-3.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-2">
                                    <h5 class="card-title text-capitalize" style="color: #1C5A05;">abhijit talaria</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Fantastic software development training with hands-on projects and expert guidance. Perfect for career growth and skill enhancement.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div style="background-color: #F5E5CE;">
                            <div class="card py-3 align-items-center" style="width: 18rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-4.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-2">
                                    <h5 class="card-title text-capitalize" style="color: #1C5A05;">bhavan kumar</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Amazing software development training with practical projects and knowledgeable instructors. Boosted my skills and career prospects.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div style="background-color: #F5E5CE;">
                            <div class="card py-3 align-items-center" style="width: 18rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-5.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-2">
                                    <h5 class="card-title text-capitalize" style="color: #1C5A05;">anuvab sen</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Excellent software development training with hands-on projects and expert instructors. Great for skill building and career growth.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div style="background-color: #F5E5CE;">
                            <div class="card py-3 align-items-center" style="width: 18rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-6.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-2">
                                    <h5 class="card-title text-capitalize" style="color: #1C5A05;">suyanshi sen</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Outstanding B.Pharm training with expert faculty and hands-on labs. Highly effective for advancing pharmaceutical knowledge and skills.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div style="background-color: #F5E5CE;">
                            <div class="card py-3 align-items-center" style="width: 18rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-7.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-2">
                                    <h5 class="card-title text-capitalize" style="color: #1C5A05;">bipul chakraborty</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Excellent B.Pharm training from Brilliaant Career Solutions. Expert instructors and hands-on experience greatly enhanced my pharmaceutical knowledge and career prospects.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
        <div style="position: absolute; right: 4%; bottom: 7%;"><i class="fa-solid fa-quote-right" style="font-size: 110px; color: #99A156;"></i></div>
    </section>
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 3,
            spaceBetween: 30,
            freeMode: true,
            loop: true,
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
    </script>
    <!-- student testimonials end -->

    <!-- videos start -->
    <section id="videos" class="py-5">
        <div class="d-flex justify-content-center">
            <h2 class="text-uppercase text-center fw-bold fs-1 px-3 py-2" style="background-color: #F6A12C; width: 20%; color:#CA0000; border-radius: 35px;">videos</h2>
        </div>
        <div class="p-5 mt-3" style="background-color: #E5897C;">
            <div class="d-flex jitnath">
                <div class="card border-0" style="background-color: transparent; height: 320px; width: 500px; border-radius: 25px;">
                    <a href="https://www.youtube.com/watch?v=1-Aj_okf4Ng&t=15s" target="_blank"><img src="{{ asset('assets/images/video-1.jpg') }}" alt="first-video-image" style="height: 100%; width: 100%;  border-radius: 25px;"></a>
                </div>
                <div class="card border-0" style="background-color: transparent; height: 320px; width: 500px; border-radius: 25px;">
                    <a href="https://www.youtube.com/watch?v=0vvjB9CQ4eU" target="_blank"><img src="{{ asset('assets/images/video-2.jpg') }}" alt="first-video-image" style="height: 100%; width: 100%;  border-radius: 25px;"></a>
                </div>
                <div class="card border-0" style="background-color: transparent; height: 320px; width: 500px; border-radius: 25px;">
                    <a href="https://www.youtube.com/watch?v=0Q1G1VIet0o" target="_blank"><img src="{{ asset('assets/images/video-3.jpg') }}" alt="first-video-image" style="height: 100%; width: 100%;  border-radius: 25px;"></a>
                </div>
                <div class="card border-0" style="background-color: transparent; height: 320px; width: 500px; border-radius: 25px;">
                    <a href="https://www.youtube.com/watch?v=Gh1R8HFXtO0&t=20s" target="_blank"><img src="{{ asset('assets/images/video-4.jpg') }}" alt="first-video-image" style="height: 100%; width: 100%;  border-radius: 25px;"></a>
                </div>
                <div class="card border-0" style="background-color: transparent; height: 320px; width: 500px; border-radius: 25px;">
                    <a href="https://www.youtube.com/watch?v=G0p7-SuLpmE&t=19s" target="_blank"><img src="{{ asset('assets/images/video-5.jpg') }}" alt="first-video-image" style="height: 100%; width: 100%;  border-radius: 25px;"></a>
                </div>
            </div>
        </div>
    </section>
    <!-- videos end -->

    <!-- partners start -->
    <section id="partners">
        <div class="row" style="--bs-gutter-x: 0rem;">
            <div class="col-md-6 p-5" style="background-color: #1C5A05;">
                <div class="d-flex justify-content-center">
                    <h3 class="text-uppercase text-center px-3 py-2 fw-bold" style="width: 60%; background-color: #F6A12C; color:#1C5A05; border-radius: 25px;">placement partners</h3>
                </div>
                <div class="d-flex justify-content-center mt-5" style="position: relative;">
                    <div class="d-flex" style="height: 400px; background-color: #F6A12C; margin-right: 30px; width: 3px; margin-top: -42px;">
                        <div class="vr"></div>
                    </div>
                    <div style="width: 400px; height: 2px; background-color: #F6A12C; position: absolute; top: -25px; left: 150px;"></div>
                    <div class="card p-5" style="width: 32rem; background-color: #65A63E; border-radius: 25px;">
                        <img src="{{ asset('assets/images/u-1.jpg') }}" alt="" class="mb-4">
                        <img src="{{ asset('assets/images/u-2.jpg') }}" alt="" class="mb-4">
                        <img src="{{ asset('assets/images/u-3.jpg') }}" alt="" class="mb-4">
                        <img src="{{ asset('assets/images/u-4.jpg') }}" alt="">
                    </div>
                    <div class="d-flex" style="height: 400px; background-color: #F6A12C; margin-left: 30px; width: 3px; position: absolute; bottom: -47px; right: 150px;">
                        <div class="vr"></div>
                    </div>
                    <div style="width: 400px; height: 2px; background-color: #F6A12C; position: absolute; bottom: -25px; right: 120px;"></div>
                </div>
            </div>
            <div class="col-md-6 p-5" style="background-color: #CA0000;">
                <div class="d-flex justify-content-center">
                    <h3 class="text-uppercase text-center px-3 py-2 fw-bold" style="width: 60%; background-color: #F6A12C; color:#CA0000; border-radius: 25px;">banking partners</h3>
                </div>
                <div class="d-flex justify-content-center mt-5" style="position: relative;">
                    <div class="d-flex" style="height: 400px; background-color: #F6A12C; margin-right: 30px; width: 3px; margin-top: -42px;">
                        <div class="vr"></div>
                    </div>
                    <div style="width: 400px; height: 2px; background-color: #F6A12C; position: absolute; top: -25px; left: 150px;"></div>
                    <div class="card p-5" style="width: 32rem; background-color: #D5403A; border-radius: 25px;">
                        <img src="{{ asset('assets/images/b-1.jpg') }}" alt="" class="mb-4">
                        <img src="{{ asset('assets/images/b-2.jpg') }}" alt="" class="mb-4">
                        <img src="{{ asset('assets/images/b-3.jpg') }}" alt="" class="mb-4">
                        <img src="{{ asset('assets/images/b-4.jpg') }}" alt="">
                    </div>
                    <div class="d-flex" style="height: 400px; background-color: #F6A12C; margin-left: 30px; width: 3px; position: absolute; bottom: -47px; right: 150px;">
                        <div class="vr"></div>
                    </div>
                    <div style="width: 400px; height: 2px; background-color: #F6A12C; position: absolute; bottom: -25px; right: 120px;"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- partners end -->

    <!-- blog start -->
    <section id="blog">
        <div style="height: 650px; position: absolute; width: 50px; left: 0px; background-color: #CA0000; z-index: 1;"></div>
        <div style="height: 80px; position: absolute; left: 0px; width: 20%; background-color: #F6A12C; top: 0px; border-radius: 0px 45px 45px 0px;"></div>
        <div style="position: absolute; top: 18px; left: 7%;">
            <i class="fa-solid text-light fa-angles-right" style="font-size: 50px;"></i>
            <i class="fa-solid text-light fa-angles-right" style="font-size: 50px;"></i>
            <i class="fa-solid text-light fa-angles-right" style="font-size: 50px;"></i>
        </div>
        <div style="margin-bottom: 100px;">
            <h2 id="g-1" class="text-uppercase fs-2" style="color: #CA0000; line-height: 50px; margin-left: 75px; font-weight: 600;">our latest news and <br>upcoming <span class="p-2" style="background-color: #F6A12C; color: #fff;">vlog posts</span></h2>
            <div style="height: 5px; background-color: #CA0000; width: 50%; margin-top: 20px; margin-bottom: 100px;"></div>
            <div class="d-flex py-5" style="position: absolute; bottom: 0px; background-color: #F6A12C;">
                <p id="g-2" class="p-5 ms-4 mb-0" style="color: #CA0000; width: 70%; height: 100%; font-weight: 500;">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                <div style="position: absolute; bottom: 70px; right: 0px; background-color: #F5DBC0; border-radius: 50% 0 0 50%; border: 3px solid #F6A12C; border-right: none;">
                    <img id="g-3" src="https://images.pexels.com/photos/3756681/pexels-photo-3756681.jpeg?auto=compress&cs=tinysrgb&w=600" alt="" style="height: 400px; width: 420px; border-radius: 50%; object-fit: cover; margin: 50px;">

                </div>
                <div class="d-flex align-items-center px-4 py-2 justify-content-center" style="background-color: #CA0000; position: absolute; bottom: 0px; right: 0px; width: 30%; border-radius: 50px 0px 0px 0px;">
                    <p class="mb-0 text-capitalize text-light fs-3">read more</p>
                    <button id="next-btn" class="btn"><i class="fa-solid fa-angles-right text-light fs-3"></i></button>
                </div>
            </div>
        </div>
    </section>
    <!-- blog end -->

    <!-- courses start -->
    <section id="our-courses" class="p-5">
        <div class="d-flex align-items-center">
            <div style="width: 14%; height: 30px; background-color: #F6A12C; margin-right: 15px; margin-left: -50px;"></div>
            <h2 class="text-uppercase text-left fw-bold fs-1 mb-0" style="color: #F6A12C;">our courses</h2>
        </div>
        <div class="p-5 mt-3">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 21rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-1.jpg') }}" alt="..." style="height: 350px; border-top: 15px solid #F6A12C;">
                            <div class="card-body" style="background-color: #F6A12C;">
                                <h5 class="card-title text-uppercase fs-4 fw-bold" style="color: #206604;">all medical courses</h5>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 21rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-2.jpg') }}" alt="..." style="height: 350px; border-top: 15px solid #F6A12C;">
                            <div class="card-body" style="background-color: #F6A12C;">
                                <h5 class="card-title text-uppercase fs-4 fw-bold" style="color: #206604;">mbbs</h5>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 21rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-3.jpg') }}" alt="..." style="height: 350px; border-top: 15px solid #F6A12C;">
                            <div class="card-body" style="background-color: #F6A12C;">
                                <h5 class="card-title text-uppercase fs-4 fw-bold" style="color: #206604;">yogic science</h5>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 21rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-4.jpg') }}" alt="..." style="height: 350px; border-top: 15px solid #F6A12C;">
                            <div class="card-body" style="background-color: #F6A12C;">
                                <h5 class="card-title text-uppercase fs-4 fw-bold" style="color: #206604;">mbbs in bangladesh</h5>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 21rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-5.jpg') }}" alt="..." style="height: 350px; border-top: 15px solid #F6A12C;">
                            <div class="card-body" style="background-color: #F6A12C;">
                                <h5 class="card-title text-uppercase fs-4 fw-bold" style="color: #206604;">mbbs in nepal</h5>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 21rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-6.jpg') }}" alt="..." style="height: 350px; border-top: 15px solid #F6A12C;">
                            <div class="card-body" style="background-color: #F6A12C;">
                                <h5 class="card-title text-uppercase fs-4 fw-bold" style="color: #206604;">study benefits</h5>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 21rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-7o.jpg') }}" alt="..." style="height: 350px; border-top: 15px solid #F6A12C;">
                            <div class="card-body" style="background-color: #F6A12C;">
                                <h5 class="card-title text-uppercase fs-4 fw-bold" style="color: #206604;">gnm nursing</h5>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 21rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-10.jpg') }}" alt="..." style="height: 350px; border-top: 15px solid #F6A12C;">
                            <div class="card-body" style="background-color: #F6A12C;">
                                <h5 class="card-title text-uppercase fs-4 fw-bold" style="color: #206604;">b.sc. nursing</h5>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 21rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-8.jpg') }}" alt="..." style="height: 350px; border-top: 15px solid #F6A12C;">
                            <div class="card-body" style="background-color: #F6A12C;">
                                <h5 class="card-title text-uppercase fs-4 fw-bold" style="color: #206604;">study from akash</h5>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 21rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-9.jpg') }}" alt="..." style="height: 350px; border-top: 15px solid #F6A12C;">
                            <div class="card-body" style="background-color: #F6A12C;">
                                <h5 class="card-title text-uppercase fs-4 fw-bold" style="color: #206604;">ug,pg,diploma,ph.d.</h5>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 21rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-11.jpg') }}" alt="..." style="height: 350px; border-top: 15px solid #F6A12C;">
                            <div class="card-body" style="background-color: #F6A12C;">
                                <h5 class="card-title text-uppercase fs-4 fw-bold" style="color: #206604;">d.pharma, b.pharma</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
        <div class="d-flex justify-content-center">
            <a href="" class="btn mt-5 fs-2 text-uppercase text-light px-5 fw-bold" style="background-color: #5A7F3C; border-radius: 35px;">apply now</a>
        </div>
        <div style="height: 300px; width: 30px; position: absolute; right: 0px; bottom: 0px; background-color: #F6A12C;"></div>
    </section>
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 3,
            spaceBetween: 30,
            freeMode: true,
            loop: true,
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
    </script>
    <!-- courses end -->

    <!-- preview start -->
    <section id="preview" class="p-5">
        <div class="d-flex justify-content-center">
            <h2 class="text-uppercase px-4 py-2 fw-bold" style="color: #F6A12C; background-color: #CA0000;">courses preview</h2>
        </div>
        <div class="d-flex justify-content-center mt-5">
            <div class="card text-center" style="width: 20rem; background-color: transparent; border: none;">
                <h4 class="card-title fw-bold mb-4" style="color: #CA0000;">MEDICAL</h4>
                <p>Bachelor of Medicine and Bachelor of Surgery (MBBS)</p>
                <p>Doctor of Medicine (MD)</p>
                <p>Master of Surgery (MS)</p>
                <p>Bachelor of Ayurvedic Medicine and Surgery (BAMS)</p>
                <p>Bachelor of Homeopathic Medicine and Surgery (BHMS)</p>
                <p>Bachelor of Unani Medicine and Surgery (BUMS)</p>
                <p>Bachelor of Dental Surgery (BDS)</p>
                <p>Master of Dental Surgery (MDS)</p>
                <p>Bachelor of Naturopathy and Yogic Sciences (BNYS)</p>
                <p>Bachelor of Veterinary Science & Animal Husbandry (BVSc & AH)</p>
            </div>
            <div class="card text-center" style="width: 20rem; border: none; background-color: transparent; border-radius: 0px; border-left: 2px dashed #CA0000; border-right: 2px dashed #CA0000;">
                <h4 class="card-title fw-bold mb-4" style="color: #CA0000;">ENGINEERING</h4>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
            </div>
            <div class="card text-center" style="width: 20rem; border: none; background-color: transparent; border-radius: 0px; border-right: 2px dashed #CA0000;">
                <h4 class="card-title fw-bold mb-4" style="color: #CA0000;">PARAMEDICAL</h4>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
            </div>
            <div class="card text-center" style="width: 20rem; background-color: transparent; border: none;">
                <h4 class="card-title fw-bold mb-4" style="color: #CA0000;">NURSING</h4>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
            </div>
            <div class="card text-center" style="width: 20rem; border: none; background-color: transparent; border-radius: 0px; border-left: 2px dashed #CA0000; border-right: 2px dashed #CA0000;">
                <h4 class="card-title fw-bold mb-4" style="color: #CA0000;">PHARMACY</h4>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
            </div>
            <div class="card text-center" style="width: 20rem; background-color: transparent; border: none;">
                <h4 class="card-title fw-bold mb-4" style="color: #CA0000;">DOCTORATE</h4>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
                <p>lorem ipsum generator</p>
            </div>
        </div>
    </section>
    <!-- preview start -->

    

    <!-- flooting button start -->
    <div>
        <a class="float">
            <i class="fa-solid fa-jet-fighter-up my-float" style="color: #7A0202;"></i>
        </a>
    </div>
    <div>
        <a href="https://wa.me/9477008515" target="_blank" class="float1">
            <i class="fa-brands fa-whatsapp my-float1" style="color: #fff;"></i>
        </a>
    </div>
    <!-- flooting button end -->



    <!-- jquery cdn -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- jquery ui js cdn -->
    <script src="https://code.jquery.com/ui/1.13.3/jquery-ui.js"></script>

    <!-- slick js cdn -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js" integrity="sha512-HGOnQO9+SP1V92SrtZfjqxxtLmVzqZpjFFekvzZVWoiASSQgSr4cw9Kqd2+l8Llp4Gm0G8GIFJ4ddwZilcdb8A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- sweetalert cdn -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- bootstrap js cdn -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        $('.jitnath').slick({
            dots: false,
            infinite: true,
            autoplay: true,
            autoplaySpeed: 1500,
            slidesToShow: 3,
            slidesToScroll: 1,
            prevArrow: false,
            nextArrow: false,
            responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 3,
                        infinite: true,
                        dots: true
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 2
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

        $(window).on('load', async function() {
            setTimeout(async function() {
                const {
                    value: formValues
                } = await Swal.fire({
                    html: `
                            <div class="mt-2">
                                <h2 class="text-uppercase text-primary">dont miss out!</h2>
                                <h4 class="text-capitalize mt-4">to get new announcements & alerts, please share these details</h4>
                                <form class="mt-5 px-3">
                                    <div class="mb-3">
                                        <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Name">
                                    </div>
                                    <div class="mb-3">
                                        <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Email">
                                    </div>
                                    <div class="mb-3">
                                        <input type="number" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Phone no">
                                    </div>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="City name">
                                    </div>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Course interested">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </form>
                            </div>
                        `,
                    showConfirmButton: false
                });
                if (formValues) {
                    Swal.fire(JSON.stringify(formValues));
                }
            }, 800); // Delay of 800 milliseconds (.8 second)
        });
        $(document).ready(function() {
            $('#option-1').on('mouseenter', function() {
                $('#drop-1').stop(true, true).slideDown();
            });

            $('#option-1, #drop-1').on('mouseleave', function(event) {
                if (!$(event.relatedTarget).closest('#option-1, #drop-1').length) {
                    $('#drop-1').stop(true, true).slideUp();
                }
            });
            $('#option-2').on('mouseenter', function() {
                $('#drop-2').stop(true, true).slideDown();
            });

            $('#option-2, #drop-2').on('mouseleave', function(event) {
                if (!$(event.relatedTarget).closest('#option-2, #drop-2').length) {
                    $('#drop-2').stop(true, true).slideUp();
                }
            });
            $('#option-3').on('mouseenter', function() {
                $('#drop-3').stop(true, true).slideDown();
            });

            $('#option-3, #drop-3').on('mouseleave', function(event) {
                if (!$(event.relatedTarget).closest('#option-3, #drop-3').length) {
                    $('#drop-3').stop(true, true).slideUp();
                }
            });
            $('#option-4').on('mouseenter', function() {
                $('#drop-4').stop(true, true).slideDown();
            });

            $('#option-4, #drop-4').on('mouseleave', function(event) {
                if (!$(event.relatedTarget).closest('#option-4, #drop-4').length) {
                    $('#drop-4').stop(true, true).slideUp();
                }
            });
            $('#option-5').on('mouseenter', function() {
                $('#drop-5').stop(true, true).slideDown();
            });

            $('#option-5, #drop-5').on('mouseleave', function(event) {
                if (!$(event.relatedTarget).closest('#option-5, #drop-5').length) {
                    $('#drop-5').stop(true, true).slideUp();
                }
            });

            $('.dropdown-item').mouseenter(function(){
                $(this).css({
                    'color': '#FFF2BD',
                    'margin-left': '7px',
                    'transition': '0.5s ease'
                });
            });
            $('.dropdown-item').mouseleave(function(){
                $(this).css({
                    'color': '#fff',
                    'margin-left': '0px'
                });
            });

            $('#br-banner .carousel-control-prev-icon').mouseenter(function() {
                $(this).css({
                    'margin-right': '10px'
                });
            });
            $('#br-banner .carousel-control-prev-icon').mouseleave(function() {
                $(this).css({
                    'margin-right': '0px'
                });
            });
            $('#br-banner .carousel-control-next-icon').mouseenter(function() {
                $(this).css({
                    'margin-left': '10px'
                });
            });
            $('#br-banner .carousel-control-next-icon').mouseleave(function() {
                $(this).css({
                    'margin-left': '0px'
                });
            });
            $('.float').mouseenter(function() {
                $(this).css({
                    'margin-bottom': '8px',
                    'transition': '0.5s'
                });
            });
            $('.float').mouseleave(function() {
                $(this).css('margin-bottom', '0px');
            });
            $('.float').click(function() {
                $('html, body').animate({
                    scrollTop: -2000
                }, 'slow');
            });
            $('.float').css({
                'cursor': 'pointer'
            });

        });

        // Get titles from the DOM
        var titleMain = $("#animatedHeading");
        var titleSubs = titleMain.find("slick-active");

        if (titleMain.length) {

            titleMain.slick({
                autoplay: false,
                arrows: false,
                dots: false,
                slidesToShow: 3,
                centerPadding: "10px",
                draggable: false,
                infinite: true,
                pauseOnHover: false,
                swipe: false,
                touchMove: false,
                vertical: true,
                speed: 1000,
                autoplaySpeed: 2000,
                useTransform: true,
                adaptiveHeight: true,
            });

            // On init
            $(".slick-dupe").each(function(index, el) {
                $("#animatedHeading").slick('slickAdd', "<div>" + el.innerHTML + "</div>");
            });

            // Manually refresh positioning of slick
            titleMain.slick('slickPlay');
        };
    </script>
</body>

</html>