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

    <!-- & -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">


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

        .swal-fornt {
            font-family: "Figtree", system-ui;
            font-optical-sizing: auto;
            font-weight: 400;
            font-style: normal;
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
            left: -64%;
            border-radius: 0px;
            width: 78rem;
            border: none;
            background-color: transparent;
            padding-top: 0;
        }

        .navbar .navbar-nav .custom-menu-2 {
            left: -250px;
            border-radius: 0px;
            width: 78rem;
            border: none;
            background-color: transparent;
            padding-top: 0;
        }

        .navbar .navbar-nav .custom-menu-3 {
            left: -400px;
            border-radius: 0px;
            width: 78rem;
            border: none;
            background-color: transparent;
            padding-top: 0;
        }

        .navbar .navbar-nav .custom-menu-4 {
            left: -586px;
            border-radius: 0px;
            width: 78rem;
            border: none;
            background-color: transparent;
            padding-top: 0;
        }

        .navbar .navbar-nav .custom-menu-5 {
            left: -805px;
            border-radius: 0px;
            width: 78rem;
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
            background-image: url("{{ asset('assets/images/landing.jpg') }}");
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
        /* styles.css */

        #partners {
            position: relative;
        }

        #partners .card {
            position: relative;
            height: 650px;
            /* Adjust height as needed */
            overflow: hidden;
        }

        #partners .slider {
            height: 100%;
            overflow: hidden;
            position: relative;
        }

        #partners .slider-wrapper {
            display: flex;
            flex-direction: column;
            height: 100%;
            will-change: transform;
        }

        #partners .slide {
            height: 100%;
            object-fit: cover;
            width: 100%;
        }

        #partners .slider-2 {
            height: 100%;
            overflow: hidden;
            position: relative;
        }

        #partners .slider-wrapper-2 {
            display: flex;
            flex-direction: column;
            height: 100%;
            will-change: transform;
        }

        #partners .slide-2 {
            height: 100%;
            object-fit: cover;
            width: 100%;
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

        /* tireup start */
        #tier-up .unv-1 {
            height: 180px;
            width: 265px;
            padding: 20px;
            background-color: #fff;
        }

        /* tireup end */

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

        .popup-image {
            height: 100%;
            width: 100%;
            padding: 0 !important;
        }

        #swal2-html-container {
            padding: 0 !important;
            overflow: hidden;
            height: 700px;
            width: 1100px;
            position: relative;
        }

        .swal2-popup {
            padding-bottom: 0px !important;
            height: 700px;
            width: 1100px;
        }
    </style>
</head>

<body style="position: relative;">

    <!-- navbar start -->
    <nav class="navbar navbar-expand-lg px-5">
        <div class="container-fluid">
            <a href=""><img class="logo-image me-5" src="{{ asset('assets/images/Brilliaant Logo PNG.png') }}" alt="brilliaant-logo"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item me-3">
                        <a class="nav-link fs-5 text-light" aria-current="page" href="{{url('/')}}">HOME</a>
                    </li>
                    <li class="nav-item dropdown me-3">
                        <a id="option-1" class="nav-link dropdown-toggle fs-5 text-light" href="" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            ABOUT US
                        </a>
                        <ul id="drop-1" class="dropdown-menu custom-menu">
                            <div style="background-color: transparent; width: 93rem; height: 43px;"></div>
                            <div class="custom-drp">
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/about-us')}}">About us</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/our-approach')}}">Our Approach</a></li>
                                </div>
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/our-mission')}}">Our Mission</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/why-us')}}">Why Us?</a></li>
                                </div>
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/our-vision')}}">Our vission</a></li>
                                </div>
                            </div>
                        </ul>
                    </li>

                    <li class="nav-item dropdown me-3">
                        <a id="option-2" class="nav-link dropdown-toggle fs-5 text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            SERVICES
                        </a>
                        <ul id="drop-2" class="dropdown-menu custom-menu-2">
                            <div style="background-color: transparent; width: 93rem; height: 43px;"></div>
                            <div class="custom-drp">
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/process')}}">Process</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/career-counselling')}}">Career Counselling</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/What-should-you-do')}}">What should You do</a></li>
                                </div>
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/admission-guidance')}}">Admission Guidance</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/admission-on-spot')}}">Admission on the Spot</a></li>
                                </div>
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/admission-counselling-services')}}">Admission Counselling Services</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/student-creditcard')}}">Student Credit Card</a></li>
                                </div>
                            </div>
                        </ul>
                    </li>
                    <li class="nav-item dropdown me-3">
                        <a id="option-3" class="nav-link dropdown-toggle fs-5 text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            STUDY INDIA
                        </a>
                        <ul id="drop-3" class="dropdown-menu custom-menu-3">
                            <div style="background-color: transparent; width: 93rem; height: 43px;"></div>
                            <div class="custom-drp">
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/medical-in-india')}}">Medical</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/nursing-in-india')}}">Nursing</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/paramedical-in-india')}}">Paramedical</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/pharmacy-in-india')}}">Pharmacy</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/engineering-in-india')}}">Engineering</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/architecture-in-india')}}">Architecture</a></li>
                                </div>
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/management-in-india')}}">Management</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/hotelmanagement-in-india')}}">Hotel Management</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/design-in-india')}}">Design</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/law-in-india')}}">Law</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/agriculture-in-india')}}">Agriculture</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/science-in-india')}}">Science</a></li>
                                </div>
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/journalism-in-india')}}">Journalism</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/physicaleducation-in-india')}}">Physical Education</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/m-phill-in-india')}}">M.Phil</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/phd-in-india')}}">PH.D.</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/education-in-india')}}">Education</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{url('/commerce-in-india')}}">Commerce</a></li>
                                </div>
                            </div>
                        </ul>
                    </li>
                    <li class="nav-item dropdown me-3">
                        <a id="option-4" class="nav-link dropdown-toggle fs-5 text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            STUDY ABROAD
                        </a>
                        <ul id="drop-4" class="dropdown-menu custom-menu-4">
                            <div style="background-color: transparent; width: 63rem; height: 43px;"></div>
                            <div class="custom-drp">
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('univercityandcollegesadmissionprocess')}}">University/Colleges Admission Process</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('FOREX')}}">Foreign Exchange (FOREX)</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('airport-pickup')}}">Airport Pickup Services</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('bankloan')}}">Bank Loan Assistance</a></li>
                                </div>
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('documentation-for-aborad')}}">All Documentation</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('visa')}}">Visa Assistance</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('accomodation')}}">Accommodation Facilities</a></li>
                                </div>
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('embassy-process')}}">Embassy's Process</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('travel-assistance')}}">Travel Assistance</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('campus-support')}}">Campus Support</a></li>
                                </div>
                            </div>
                        </ul>
                    </li>
                    <li class="nav-item dropdown me-3">
                        <a id="option-5" class="nav-link dropdown-toggle fs-5 text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            STUDY MBBS
                        </a>
                        <ul id="drop-5" class="dropdown-menu custom-menu-5">
                            <div style="background-color: transparent; width: 63rem; height: 43px;"></div>
                            <div class="custom-drp">
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('nepal')}}">MBBS in Nepal</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('bangladesh')}}">MBBS in Bangladesh</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('russia')}}">MBBS in Russia</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('georgia')}}">MBBS in Georgia</a></li>
                                </div>
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('kazakhstan')}}">MBBS in Kajakistan</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('kyrgyzstan')}}">MBBS in Kyrgyzstan</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('uzbekistan')}}">MBBS in Uzbekistan</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('armenia')}}">MBBS in Armenia</a></li>
                                </div>
                                <div>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('usa')}}">MBBS in Usa</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('uk')}}">MBBS in Uk</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('ukraine')}}">MBBS in Ukraine</a></li>
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('philippines')}}">MBBS in Philippines</a></li>
                                </div>
                            </div>
                        </ul>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link fs-5 text-light" href="#">REFER & EARN</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-5 text-light" href="{{route('admin-pannel')}}">LOGIN</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- navbar end -->

    <!-- contact us modal start -->
    <div class="modal fade" id="contactUsModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content border-0" style="background-color: #F5E5CE; border-radius: 0px;">
                <div class="modal-header">
                    <h1 class="modal-title fs-2 text-center fw-bold" id="staticBackdropLabel" style="color: #7A0202;">Contact Us</h1>
                    <button type="button" class="btn-close shadow-none btn-danger" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form action="" method="post">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control shadow-none fs-5" style="border-radius: 0px; color: #7A0202; font-weight: 500;" id="Contact-person-name" placeholder="Xyz">
                                    <label for="Contact-person-name" class="fs-5" style="color: #7A0202; font-weight: 500;">Name</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control shadow-none fs-5" style="border-radius: 0px; color: #7A0202; font-weight: 500;" id="contact-person-email" placeholder="email">
                                    <label for="contact-person-email" class="fs-5" style="color: #7A0202; font-weight: 500;">Email</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="number" class="form-control shadow-none fs-5" style="border-radius: 0px; color: #7A0202; font-weight: 500;" id="contact-person-Cno" placeholder="email">
                                    <label for="contact-person-Cno" class="fs-5" style="color: #7A0202; font-weight: 500;">Contact No.</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <select class="form-select shadow-none fs-5" style="border-radius: 0px; color: #7A0202; font-weight: 500;" id="contact-person-select" aria-label="Floating label select example">
                                        <option selected></option>
                                        <option value="Call-back">Call Back</option>
                                        <option value="admission">Admission</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <label for="contact-person-select" class="fs-5" style="color: #7A0202; font-weight: 600; margin-top: 10px;">Contact us for</label>
                                </div>
                                <div class="form-floating">
                                    <textarea class="form-control shadow-none fs-5" style="border-radius: 0px; color: #7A0202; font-weight: 500; height: 100px !important;" placeholder="Deascribe your reason here" id="contact-person-reason"></textarea>
                                    <label for="contact-person-reason" class="fs-5" style="color: #7A0202; font-weight: 500;">Describe your reason here</label>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success fs-5" style="border-radius: 0px;">Send<i class="fa-solid fa-paper-plane ms-2"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- contact us modal end -->

    <!-- banner start -->
    <section id="br-banner">
        <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active item-first">
                    <div class="row">
                        <div class="col-md-6 d-flex justify-content-start align-items-center" style="height: 110vh; padding-left: 110px;">
                            <div class="me-5">
                                <div class="horizontal-line-1"></div>
                                <a href="https://www.linkedin.com/company/brilliaantcs/?originalSubdomain=in" target="_blank"><i class="fa-brands fa-linkedin-in text-dark fs-4 mb-5 bg-light" style="border-radius: 50%; padding: 9px;"></i></a><br>
                                <a href="https://www.facebook.com/brilliaantcs" target="_blank"><i class="fa-brands fa-facebook-f text-dark fs-4 mb-5 bg-light" style="border-radius: 50%; padding: 9px 12px;"></i></a><br>
                                <a href="https://www.youtube.com/@BrilliaantCareerSolution" target="_blank"><i class="fa-brands fa-youtube text-dark fs-4 mb-5 bg-light" style="border-radius: 50%; padding: 9px 7px;"></i></a><br>
                                <a href="https://www.instagram.com/brilliaantcs/" target="_blank"><i class="fa-brands fa-instagram text-dark fs-4 mb-5 bg-light" style="border-radius: 50%; padding: 9px;"></i></a><br>
                                <a href="https://x.com/brilliaantcs" target="_blank"><i class="fa-brands fa-twitter text-dark fs-4 bg-light" style="border-radius: 50%; padding: 9px;"></i></a>
                                <div class="horizontal-line-2"></div>
                            </div>
                            <div>
                                <h1 class="text-light text-capitalize lh-base"><span style="color: #FE9901;">brilliaant</span> <br>career solution</h1>
                                <div class="vertical-line mt-2"></div>
                                <h6 class="text-capitalize mt-4 fs-4 fst-italic" style="color: #FE9901;">suggestions to build your career</h6>
                                <h3 class="text-capitalize mt-5 mb-3 text-light">start your new journey</h3>
                                <h6 class="text-capitalize mb-3" style="color: #FE9901;">canada, new zealand, australia, uk, usa, europe</h6>
                                <h6 class="text-capitalize text-light">which is your dream destination?</h6>
                                <div class="d-flex mt-5">
                                    <button class="mt-5 text-capitalize btn text-light px-3 py-2 fs-4 me-5" style="background-color: #FE9901; border-radius: 0px;" data-bs-toggle="modal" data-bs-target="#contactUsModal">contact us</button>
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
                <a href="{{route('mbbs-home')}}">
                    <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                        <img src="{{ asset('assets/images/mbbs.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                        <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                        <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">mbbs</h5>
                    </div>
                </a>
                <a href="{{route('bds-home')}}">
                    <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                        <img src="{{ asset('assets/images/bds.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                        <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                        <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">bds</h5>
                    </div>
                </a>
                <a href="{{route('md-home')}}">
                    <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                        <img src="{{ asset('assets/images/mdms.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                        <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                        <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">md/ms</h5>
                    </div>
                </a>
                <a href="{{route('bpt-home')}}">
                    <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                        <img src="{{ asset('assets/images/bpt.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                        <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                        <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">bpt</h5>
                    </div>
                </a>
                <a href="{{route('bsc-home')}}">
                    <div class="card border-0 align-items-center justify-content-center" style="background-color: transparent;">
                        <img src="{{ asset('assets/images/bsc-nursing.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                        <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                        <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">b.sc. nursing</h5>
                    </div>
                </a>
            </div>
            <div class="d-flex mt-5">
                <a href="{{route('bpharma-home')}}">
                    <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                        <img src="{{ asset('assets/images/pharma.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                        <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                        <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">b. pharma</h5>
                    </div>
                </a>
                <a href="{{route('btech-home')}}">
                    <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                        <img src="{{ asset('assets/images/b-tech.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                        <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                        <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">b.tech</h5>
                    </div>
                </a>
                <a href="{{route('mba-home')}}">
                    <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                        <img src="{{ asset('assets/images/mba.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                        <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                        <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">mba</h5>
                    </div>
                </a>
                <a href="{{route('llb-home')}}">
                    <div class="card align-items-center justify-content-center" style="background-color: transparent; border-right: 2px dashed #FFF2BD; border-left: none; border-top: none; border-bottom: none; border-radius: 0px;">
                        <img src="{{ asset('assets/images/llb.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                        <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                        <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">llb</h5>
                    </div>
                </a>
                <a href="{{route('phd-home')}}">
                    <div class="card border-0 align-items-center justify-content-center" style="background-color: transparent;">
                        <img src="{{ asset('assets/images/phd.png') }}" class="card-img-top" alt="..." style="height: 80%; width: 70%;">
                        <div style="height: 2px; width: 50%; background-color: #FFF2BD; margin-top: 25px;"></div>
                        <h5 class="text-uppercase mt-3 fs-4 fw-bold" style="color: #FFF2BD;">ph.d.</h5>
                    </div>
                </a>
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
                        <a href="#" class="btn mt-5 px-5 py-2 fs-5 text-light" style="margin-bottom: -45px; border-radius: 35px; background-color: #1C5A05;">PR & Immigration</a>
                    </div>
                </div>
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <img src="{{ asset('assets/images/immigration.png') }}" class="card-img-top" alt="..." style="height: 200px; width: 200px ;">
                    </div>
                    <div>
                        <h5 class="card-title mt-5">PR, or Permanent Residency, is a status granted to immigrants, allowing them to live and work indefinitely in a country that is not their own.</h5>
                    </div>
                </div>
            </div>
            <div class="card" style="width: 35rem; background-color: transparent; border: 2px solid #111;  border-radius: 25px;">
                <div class="justify-content-evenly d-flex">
                    <div></div>
                    <div style="margin-left: 142px;">
                        <a href="#" class="btn mt-5 px-5 py-2 fs-5 text-light" style="margin-bottom: -45px; border-radius: 35px; background-color: #1C5A05;">Pre Departure Guidance</a>
                    </div>
                </div>
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <img src="{{ asset('assets/images/pre-departure.png') }}" class="card-img-top" alt="..." style="height: 200px; width: 200px ;">
                    </div>
                    <div>
                        <h5 class="card-title mt-5">Pre Departure Guidance offers essential advice on travel preparations, documentation, cultural adaptation, and safety before going abroad.</h5>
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
                            <div class="card py-3 align-items-center" style="width: 24rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-1.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-3">
                                    <h5 class="card-title text-capitalize fw-bold" style="color: #1C5A05;">saikat ghosh</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Outstanding vocational training with expert instructors and hands-on experience. Truly prepared me for my career.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div style="background-color: #F5E5CE;">
                            <div class="card py-3 align-items-center" style="width: 24rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-2.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-3">
                                    <h5 class="card-title text-capitalize fw-bold" style="color: #1C5A05;">trina kumari</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Exceptional software development training with expert instructors and practical projects. Highly recommended for career advancement.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div style="background-color: #F5E5CE;">
                            <div class="card py-3 align-items-center" style="width: 24rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-3.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-3">
                                    <h5 class="card-title text-capitalize fw-bold" style="color: #1C5A05;">abhijit talaria</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Fantastic software development training with hands-on projects and expert guidance. Perfect for career growth and skill enhancement.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div style="background-color: #F5E5CE;">
                            <div class="card py-3 align-items-center" style="width: 24rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-4.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-3">
                                    <h5 class="card-title text-capitalize fw-bold" style="color: #1C5A05;">bhavan kumar</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Amazing software development training with practical projects and knowledgeable instructors. Boosted my skills and career prospects.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div style="background-color: #F5E5CE;">
                            <div class="card py-3 align-items-center" style="width: 24rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-5.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-3">
                                    <h5 class="card-title text-capitalize fw-bold" style="color: #1C5A05;">anuvab sen</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Excellent software development training with hands-on projects and expert instructors. Great for skill building and career growth.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div style="background-color: #F5E5CE;">
                            <div class="card py-3 align-items-center" style="width: 24rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-6.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-3">
                                    <h5 class="card-title text-capitalize fw-bold" style="color: #1C5A05;">suyanshi sen</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Outstanding B.Pharm training with expert faculty and hands-on labs. Highly effective for advancing pharmaceutical knowledge and skills.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div style="background-color: #F5E5CE;">
                            <div class="card py-3 align-items-center" style="width: 24rem; height: 430px; background-color: #F5E5CE; border-radius: 20px; margin: 10px; border: 2px solid #537E39;">
                                <img src="{{ asset('assets/images/student-7.jpeg') }}" class="card-img-top" alt="..." style="height: 100px; border-radius: 50%; width: 100px;">
                                <div class="mt-3" style="width: 50%; height: 3px; background-color: #537E39;"></div>
                                <div class="card-body px-4 pb-0 pt-3">
                                    <h5 class="card-title text-capitalize fw-bold" style="color: #1C5A05;">bipul chakraborty</h5>
                                    <p class="card-text text-start mt-3" style="color: #537E39;">Excellent B.Pharm training from Brilliaant Career Solutions. Expert instructors and hands-on experience greatly enhanced my pharmaceutical knowledge.</p>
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
                    <div class="card p-5" style="width: 32rem; background-color: #65A63E; border-radius: 25px; overflow: hidden;">
                        <div class="slider">
                            <div class="slider-wrapper">
                                <img src="{{ asset('assets/images/u-1.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-2.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-3.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-4.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-5.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-6.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-7.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-8.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-9.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-10.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-11.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-12.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-13.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-14.jpeg') }}" alt="" class="slide mb-4">

                                <!-- Duplicate images for infinite effect -->
                                <img src="{{ asset('assets/images/u-3.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-4.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-1.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-2.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-7.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-5.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-6.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-11.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-13.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-8.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-10.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-9.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-12.jpeg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/u-14.jpeg') }}" alt="" class="slide mb-4">
                            </div>
                        </div>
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
                    <div class="card p-5" style="width: 32rem; background-color: #D5403A; border-radius: 25px; overflow: hidden;">
                        <div class="slider-2">
                            <div class="slider-wrapper-2">
                                <img src="{{ asset('assets/images/b-1.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/b-2.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/b-3.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/b-4.jpg') }}" alt="" class="slide mb-4">
                                <!-- Duplicate images for infinite effect -->
                                <img src="{{ asset('assets/images/b-3.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/b-4.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/b-1.jpg') }}" alt="" class="slide mb-4">
                                <img src="{{ asset('assets/images/b-2.jpg') }}" alt="" class="slide mb-4">
                            </div>
                        </div>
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
                <p id="g-5" class="p-5 ps-0 mb-0" style="color: #CA0000; width: 100%; height: 100%; font-weight: 500;">Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                <div style="position: absolute; bottom: 70px; right: 0px; background-color: #F5DBC0; border-radius: 50% 0 0 50%; border: 3px solid #F6A12C; border-right: none;">
                    <img id="g-3" src="https://images.pexels.com/photos/3756681/pexels-photo-3756681.jpeg" alt="" style="height: 400px; width: 420px; border-radius: 50%; object-fit: cover; margin: 50px;">
                    <img id="g-6" src="https://images.pexels.com/photos/6528850/pexels-photo-6528850.jpeg" alt="" style="height: 400px; width: 420px; border-radius: 50%; object-fit: cover; margin: 50px;">
                </div>
                <div class="d-flex align-items-center px-4 py-2 justify-content-center" style="background-color: #CA0000; position: absolute; bottom: 0px; right: 0px; width: 30%; border-radius: 50px 0px 0px 0px;">
                    <button id="prev-btn" class="btn"><i class="fa-solid fa-angles-left text-light fs-3"></i></button>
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
                        <div class="card border-0" style="width: 25rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-1.jpg') }}" alt="..." style="height: 450px; width: 420px; border-top: 15px solid #F6A12C;">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 25rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-2.jpg') }}" alt="..." style="height: 450px; width: 420px; border-top: 15px solid #F6A12C;">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 25rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-3.jpg') }}" alt="..." style="height: 450px; width: 420px; border-top: 15px solid #F6A12C;">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 25rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-4.jpg') }}" alt="..." style="height: 450px; width: 420px; border-top: 15px solid #F6A12C;">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 25rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-5.jpg') }}" alt="..." style="height: 450px; width: 420px; border-top: 15px solid #F6A12C;">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 25rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-6.jpg') }}" alt="..." style="height: 450px; width: 420px; border-top: 15px solid #F6A12C;">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 25rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-7o.jpg') }}" alt="..." style="height: 450px; width: 420px; border-top: 15px solid #F6A12C;">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 25rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-10.jpg') }}" alt="..." style="height: 450px; width: 420px; border-top: 15px solid #F6A12C;">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 25rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-8.jpg') }}" alt="..." style="height: 450px; width: 420px; border-top: 15px solid #F6A12C;">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 25rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-9.jpg') }}" alt="..." style="height: 450px; width: 420px; border-top: 15px solid #F6A12C;">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border-0" style="width: 25rem; border-radius: 0px; background-color: transparent;">
                            <img src="{{ asset('assets/images/courses-11.jpg') }}" alt="..." style="height: 450px; width: 420px; border-top: 15px solid #F6A12C;">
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

    <!-- tier up sections start -->
    <section id="tier-up" style="background-color: #7A0202;">
        <div class="p-5">
            <div class="d-flex justify-content-center">
                <h2 class="text-center mb-4 text-uppercase py-3 fw-bold" style="background-color: #F6A12C; width: 40%; color: #7A0202;">Our Tie Up Universities & Colleges</h2>
            </div>
            <div class="d-flex jeetnath">
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-1.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-2.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-3.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-4-0.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-5.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-6.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-7.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-8.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-9.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-10.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-11.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-12.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-13.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-14.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-15.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-16.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-17.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-18.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-19.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-20.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-21.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-22.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-23.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-24.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-25.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-26.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-27.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-28.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-29.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-30.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-31.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-32.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-33.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-34.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-35.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-36.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-37.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-38.png') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-39.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-40.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-41.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-42.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-43.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-44.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-45.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-46.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-47.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-48.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-49.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-50.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-51.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-52.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-53.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-54.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-55.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-56.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-57.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-58.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-59.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-60.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-61.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-62.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-63.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-64.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-65.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-66.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-67.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-68.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-69.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-70.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-71.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-72.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-73.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
                <div class="card border-0" style="background-color: transparent; border-radius: 0px;">
                    <div class="card-body p-0">
                        <img src="{{ asset('assets/images/unv-74.jpg') }}" alt="unv-1" class="unv-1">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- tier up sections end -->

    <!-- preview start -->
    <section id="preview" class="p-5">
        <div class="d-flex justify-content-center">
            <h2 class="text-uppercase px-4 py-2 fw-bold" style="color: #F6A12C; background-color: #CA0000;">courses preview</h2>
        </div>
        <div class="d-flex justify-content-center mt-5">
            <div class="card text-start px-3" style="width: 20rem; background-color: transparent; border: none;">
                <h4 class="card-title text-center fw-bold mb-4" style="color: #CA0000;">MEDICAL</h4>
                <a href="{{route('mbbs-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Medicine and Bachelor of Surgery (MBBS)</p>
                </a>
                <a href="{{route('mdPreview-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Doctor of Medicine (MD)</p>
                </a>
                <a href="{{route('msPreview-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Master of Surgery (MS)</p>
                </a>
                <a href="{{route('bams-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Ayurvedic Medicine and Surgery (BAMS)</p>
                </a>
                <a href="{{route('bhms-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Homeopathic Medicine and Surgery (BHMS)</p>
                </a>
                <a href="{{route('bums-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Unani Medicine and Surgery (BUMS)</p>
                </a>
                <a href="{{route('bds-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Dental Surgery (BDS)</p>
                </a>
                <a href="{{route('mds-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Master of Dental Surgery (MDS)</p>
                </a>
                <a href="{{route('bnys-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Naturopathy and Yogic Sciences (BNYS)</p>
                </a>
                <a href="{{route('bcsc-ah-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Veterinary Science & Animal Husbandry (BVSc & AH)</p>
                </a>
            </div>
            <div class="card text-start px-3" style="width: 20rem; border: none; background-color: transparent; border-radius: 0px; border-left: 2px dashed #CA0000; border-right: 2px dashed #CA0000;">
                <h4 class="card-title text-center fw-bold mb-4" style="color: #CA0000;">ENGINEERING</h4>
                <a href="{{route('be-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Engineering (BE)</p>
                </a>
                <a href="{{route('be-lateral-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Engineering (Lateral)</p>
                </a>
                <a href="{{route('me-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Master of Engineering (ME)</p>
                </a>
                <a href="{{route('btech-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Technology (B.Tech)</p>
                </a>
                <a href="{{route('btech-lateral-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Technology (Lateral)</p>
                </a>
                <a href="{{route('mtech-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Master of Technology (M.Tech)</p>
                </a>
                <a href="{{route('barch-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Architecture (B.Arch)</p>
                </a>
                <a href="{{route('march-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Master of Architecture (M.Arch)</p>
                </a>
                <a href="{{route('de-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Diploma in Engineering (DE)</p>
                </a>
                <a href="{{route('de-lateral-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Diploma in Engineering (Lateral)</p>
                </a>
                <a href="{{route('iti-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Industrial Training Institute (ITI)</p>
                </a>
            </div>
            <div class="card text-start px-3" style="width: 20rem; border: none; background-color: transparent; border-radius: 0px; border-right: 2px dashed #CA0000;">
                <h4 class="card-title text-center fw-bold mb-4" style="color: #CA0000;">PARAMEDICAL</h4>
                <a href="{{route('bmlt-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Medical Laboratory Technology (BMLT)</p>
                </a>
                <a href="{{route('mmlt-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Master in Medical Laboratory Technology (MMLT)</p>
                </a>
                <a href="{{route('bpt-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Physiotherapy (BPT)</p>
                </a>
                <a href="{{route('mpt-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Master of Physiotherapy (MPT)</p>
                </a>
                <a href="{{route('bott-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Operation Theatre Technology (BOTT)</p>
                </a>
                <a href="{{route('bot-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Occupational Therapy (BOT)</p>
                </a>
                <a href="{{route('boptm-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Optometry (BOPTM)</p>
                </a>
                <a href="{{route('brit-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Radiology and Imaging Technology (BRIT)</p>
                </a>
                <a href="{{route('bcct-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">B.Sc. in Critical Care Technology (BCCT)</p>
                </a>
                <a href="{{route('baslp-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Audiology and Speech-Language Pathology (BASLP)</p>
                </a>
            </div>
            <div class="card text-start px-3" style="width: 20rem; background-color: transparent; border: none;">
                <h4 class="card-title text-center fw-bold mb-4" style="color: #CA0000;">NURSING</h4>
                <a href="{{route('anm-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Auxiliary Nurse and Midwife (ANM)</p>
                </a>
                <a href="{{route('gnm-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">General Nursing and Midwifery (GNM)</p>
                </a>
                <a href="{{route('bsc-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Science in Nursing (B.Sc. Nursing)</p>
                </a>
                <a href="{{route('pbbscnursing-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Post Basic Bachelor of Science in Nursing (P.B B.Sc. Nursing)</p>
                </a>
                <a href="{{route('msc-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Master of Science in Nursing (M.Sc. Nursing)</p>
                </a>
            </div>
            <div class="card text-start px-3" style="width: 20rem; border: none; background-color: transparent; border-radius: 0px; border-left: 2px dashed #CA0000; border-right: 2px dashed #CA0000;">
                <h4 class="card-title text-center fw-bold mb-4" style="color: #CA0000;">PHARMACY</h4>
                <a href="{{route('dpharma-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Diploma in Pharmacy (D.Pharma)</p>
                </a>
                <a href="{{route('bpharma-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Pharmacy (B.Pharma)</p>
                </a>
                <a href="{{route('bpharma-lateral-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Bachelor of Pharmacy (Lateral)</p>
                </a>
                <a href="{{route('mpharma-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Master of Pharmacy (M.Pharma)</p>
                </a>
                <a href="{{route('pharmad-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Doctor of Pharmacy (Pharm.D)</p>
                </a>
            </div>
            <div class="card text-start px-3" style="width: 20rem; background-color: transparent; border: none;">
                <h4 class="card-title text-center fw-bold mb-4" style="color: #CA0000;">DOCTORATE</h4>
                <a href="{{route('phd-engineering-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Ph.D. in Engineering</p>
                </a>
                <a href="{{route('phd-medical-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Ph.D. in Medical</p>
                </a>
                <a href="{{route('phd-management-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Ph.D. in Management</p>
                </a>
                <a href="{{route('phd-administration-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Ph.D. in Business administration</p>
                </a>
                <a href="{{route('phd-paramedical-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Ph.D. in Paramedical</p>
                </a>
                <a href="{{route('phd-humanities-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Ph.D. in Humanities</p>
                </a>
                <a href="{{route('phd-physiotherapy-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Ph.D. in Physiotherapy</p>
                </a>
                <a href="{{route('phd-nursing-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Ph.D. in Nursing</p>
                </a>
                <a href="{{route('phd-law-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Ph.D. in Law</p>
                </a>
                <a href="{{route('phd-pharmacy-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Ph.D. in Pharmacy</p>
                </a>
                <a href="{{route('phd-social-sciences-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Ph.D. in Social Sciences</p>
                </a>
                <a href="{{route('phd-commerce-home')}}">
                    <p class="fw-bold" style="color: #CA0000;">Ph.D. in Commerce</p>
                </a>
            </div>
        </div>
    </section>
    <!-- preview start -->

    <!-- footer start -->
    <section id="footer" class="pt-5 px-5">
        <div class="d-flex justify-content-evenly">
            <div>
                <h2 class="fw-bold text-center text-uppercase" style="color: #F6A12C;">head office</h2>
                <div class="card px-4 py-5" style="width: 22rem; background-color:#F5E5CE; border-radius: 35px 35px 0px 0px; height: 350px;">
                    <div class="d-flex">
                        <div style="border-right: 2px dashed #CA0000;">
                            <div>
                                <a href=""><i class="fa-solid fa-location-crosshairs mt-2 me-3 fw-bold" style="margin-bottom: 70px;"></i></a>
                            </div>
                            <div>
                                <a href=""><i class="fa-solid fa-phone mt-2 me-2 mb-4 fw-bold"></i></a>
                            </div>
                            <div>
                                <a href=""><i class="fa-solid fa-envelope mt-2 me-2 mb-4 fw-bold"></i></a>
                            </div>
                            <div>
                                <a href=""><i class="fa-solid fa-globe mt-2 me-2 mb-4 fw-bold"></i></a>
                            </div>
                            <div>
                                <a href=""><i class="fa-brands fa-twitter mt-2 me-2 fw-bold"></i></a>
                            </div>

                        </div>
                        <div>
                            <div>
                                <p class="mb-0 text-capitalize ms-3 mb-4 fw-bold" style="color: #CA0000;">gr floor, 26, ananda mohan bose road, motijheel, dumdum, kolkata: 700074</p>
                            </div>
                            <div>
                                <p class="mb-0 text-capitalize ms-3 mb-4"><a href="tel:9477008515" class=" fw-bold" target="_blank">+91 9477008515</a></p>
                            </div>
                            <div>
                                <p class="mb-0 ms-3 mb-4"><a href="mailto:brilliaantcs@gmail.com" class=" fw-bold" target="_blank">brilliaantcs@gmail.com</a></p>
                            </div>
                            <div>
                                <p class="mb-0 ms-3 mb-4"><a href="" class=" fw-bold">brilliaantcs.com</a></p>
                            </div>
                            <div>
                                <p class="mb-0 ms-3"><a href="https://www.x.com/brilliaantcs" class=" fw-bold" target="_blank">@brilliaantcs</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <h2 class="fw-bold text-center text-uppercase" style="color: #F6A12C;">extra links</h2>
                <div class="card p-5" style="width: 22rem; background-color:#F5E5CE; border-radius: 35px 35px 0px 0px; height: 350px;">
                    <div>
                        <div class="mb-2">
                            <a href="{{route('privacy-policy-footer')}}" class="text-capitalize fw-bold" style="color: #CA0000;">privacy policy</a>
                        </div>
                        <div class="mb-2">
                            <a href="{{route('disclaimer-footer')}}" class="text-capitalize fw-bold" style="color: #CA0000;">disclaimer</a>
                        </div>
                        <div class="mb-2">
                            <a href="{{route('terms-conditions-footer')}}" class="text-capitalize fw-bold" style="color: #CA0000;">terms & conditions</a>
                        </div>
                        <div class="mb-2">
                            <a href="{{route('referandearn-footer')}}" class="text-capitalize fw-bold" style="color: #CA0000;">refer & earn policy</a>
                        </div>
                        <div class="mb-2">
                            <a href="{{route('refundandcancellation-footer')}}" class="text-capitalize fw-bold" style="color: #CA0000;">refund & cancellation policy</a>
                        </div>
                        <div class="mb-2">
                            <a href="{{route('feedback-and-suggestion-footer')}}" class="text-capitalize fw-bold" style="color: #CA0000;">feedback & suggestion</a>
                        </div>
                        <div class="mb-3">
                            <a href="{{route('complainbox-footer')}}" class="text-capitalize fw-bold" style="color: #CA0000;">complaint box</a>
                        </div>
                    </div>
                    <div class="d-flex justify-content-evenly align-items-center" style="border-top: 2px dashed #CA0000; padding-top: 15px;">
                        <a href="https://wa.me/9477008515" target="_blank"><i class="fa-brands fa-whatsapp fs-5"></i></a>
                        <a href="https://www.linkedin.com/company/brilliaantcs/?originalSubdomain=in" target="_blank"><i class="fa-brands fa-linkedin-in fs-5"></i></a>
                        <a href="https://www.youtube.com/@BrilliaantCareerSolution" target="_blank"><i class="fa-brands fa-youtube fs-5"></i></a>
                        <a href="https://www.facebook.com/brilliaantcs" target="_blank"><i class="fa-brands fa-facebook fs-5"></i></a>
                        <a href="https://www.instagram.com/brilliaantcs/" target="_blank"><i class="fa-brands fa-instagram fs-5"></i></a>
                    </div>
                </div>
            </div>
            <div>
                <h2 class="fw-bold text-center text-uppercase" style="color: #F6A12C;">locate us</h2>
                <div class="card p-4" style="width: 22rem; background-color:#F5E5CE; border-radius: 35px 35px 0px 0px;  height: 350px;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3706.864899680924!2d88.40922097523676!3d22.620665931207064!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f89f972766a2f9%3A0xf47551e45816de96!2sBrilliaant%20Career%20Solution!5e1!3m2!1sen!2sin!4v1729923305638!5m2!1sen!2sin" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
        <div style="position: absolute; bottom: -40px; left: 10%;">
            <p class="text-capitalize mb-0 fs-5" style="color: #CA0000; font-weight: 600;">design & developed by <a href="https://digityxindiaa.com/" target="_blank" style="font-size: 23px;">DIGITYX</a></p>
        </div>
        <div style="position: absolute; bottom: -40px; right: 10%;">
            <p class="text-capitalize mb-0 fs-5" style="color: #CA0000; font-weight: 600;">copyright @ Brilliaant Career Solution | all rights reserved</p>
        </div>
    </section>
    <!-- footer end -->

    <!-- flooting button start -->
    <div>
        <a class="float">
            <i class="fa-solid fa-jet-fighter-up my-float" style="color: #7A0202;"></i>
        </a>
    </div>
    <div>
        <a href="https://wa.me/9830295655" target="_blank" class="float1">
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

        $('.jeetnath').slick({
            slidesToShow: 6,
            slidesToScroll: 1,
            autoplay: true,
            dots: false,
            infinite: true,
            autoplaySpeed: 1000,
            prevArrow: false,
            nextArrow: false,
            responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 6,
                        slidesToScroll: 3,
                        infinite: true,
                        dots: true
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 2
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 2,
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
                            <div class="row" style="background-color: #EFE8D5; --bs-gutter-x: 0rem; width: 100%; height: 100%;">
                                <div class="col-md-7">
                                    <div style="padding: 75px;">
                                        <h2 class="fs-1 text-uppercase swal-fornt text-start fw-bold" style="color: #DE2729;">don't miss out!</h2>
                                        <h6 class="text-capitalize swal-fornt fs-5 my-3 text-start" style="color: #6b320c; font-weight: 500;">to get new announcements and alerts, please share these details</h6>
                                        <form id="firstForm" class="mt-4">
                                            <div class="mb-4">
                                                <input type="text" class="form-control swal-fornt fs-5" id="pname" name="pname" placeholder="Name" style="border-radius: 25px;">
                                            </div>
                                            <div class="mb-4">
                                                <input type="email" class="form-control swal-fornt fs-5" id="email" name="email" placeholder="Email" style="border-radius: 25px;">
                                            </div>
                                            <div class="mb-4">
                                                <input type="number" class="form-control swal-fornt fs-5" id="number" name="number" placeholder="Phone No." style="border-radius: 25px;">
                                            </div>
                                            <div class="mb-4">
                                                <input type="text" class="form-control swal-fornt fs-5" id="c-name" name="c-name" placeholder="City Name" style="border-radius: 25px;">
                                            </div>
                                            <div class="mb-5">
                                                <input type="text" class="form-control swal-fornt fs-5" id="c-int" name="c-int" placeholder="Course Interested" style="border-radius: 25px;" required>
                                            </div>
                                            <div class="d-grid gap-2">
                                                <button type="submit" class="btn swal-fornt fs-5" style="color: #fff; background-color: #DE2729; border-radius: 25px; font-weight: 600;">SUBMIT</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                <img src="{{ asset('assets/images/swal-popup-img-min.jpg') }}" alt="popup-image" class="popup-image">
                                </div>
                            </div>
                        `,
                    showConfirmButton: false,
                    showCloseButton: true,
                    closeButtonHtml: `<i class="fa-solid fa-xmark text-light bg-danger p-2"></i>`,
                    closeButtonAriaLabel: "x mark, tata!",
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

            $('.dropdown-item').mouseenter(function() {
                $(this).css({
                    'color': '#FFF2BD',
                    'margin-left': '7px',
                    'transition': '0.5s ease'
                });
            });
            $('.dropdown-item').mouseleave(function() {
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

        // script.js

        document.addEventListener('DOMContentLoaded', function() {
            const slideWrapper = document.querySelector('.slider-wrapper');
            const slides = document.querySelectorAll('.slide');
            const slideHeight = slides[0].clientHeight;
            const totalSlides = slides.length;
            const speed = 0.2;

            let startPosition = 0;
            let lastTime = 0;

            function updateSlider(time) {
                if (!lastTime) lastTime = time;
                const deltaTime = time - lastTime;
                lastTime = time;

                startPosition += speed * deltaTime;

                if (startPosition >= slideHeight) {
                    startPosition -= slideHeight;
                }

                slideWrapper.style.transform = `translateY(-${startPosition}px)`;

                requestAnimationFrame(updateSlider);
            }

            requestAnimationFrame(updateSlider);
        });



        document.addEventListener('DOMContentLoaded', function() {
            const slideWrapper = document.querySelector('.slider-wrapper-2');
            const slides = document.querySelectorAll('.slide');
            const slideHeight = slides[0].clientHeight;
            const totalSlides = slides.length;
            const speed = 0.2;

            let startPosition = 0;
            let lastTime = 0;

            function updateSlider(time) {
                if (!lastTime) lastTime = time;
                const deltaTime = time - lastTime;
                lastTime = time;

                startPosition += speed * deltaTime;

                if (startPosition >= slideHeight) {
                    startPosition -= slideHeight;
                }

                slideWrapper.style.transform = `translateY(-${startPosition}px)`;

                requestAnimationFrame(updateSlider);
            }

            requestAnimationFrame(updateSlider);
        });

        $(document).ready(function() {
            $('#g-5').hide();
            $('#g-6').hide();

            let currentSlide = 1;

            $('#next-btn').on('click', function() {
                // for sentence
                if (currentSlide === 1) {
                    $('#g-2').css({
                        'transform': 'translate(-1980px)',
                        'transition': '0.5s',
                    });
                    $('#g-5').show().css({
                        'transform': 'translate(-935px)',
                        'transition': '0.5s',
                        'width': '70%'
                    });
                    // for photo
                    $('#g-3').hide();
                    $('#g-6').fadeIn();
                    currentSlide = 2;
                } else if (currentSlide === 2) {
                    $('#g-2').css({
                        'transform': 'translate(0px)',
                        'transition': '0.5s',
                    });
                    $('#g-5').hide();
                    $('#g-6').hide();
                    $('#g-3').fadeIn();
                    currentSlide = 1;
                }
            });

            $('#prev-btn').on('click', function() {
                if (currentSlide === 1) {
                    $('#g-2').css({
                        'transform': 'translate(-1980px)',
                        'transition': '0.5s',
                    });
                    $('#g-5').show().css({
                        'transform': 'translate(-935px)',
                        'transition': '0.5s',
                        'width': '70%'
                    });
                    $('#g-3').hide();
                    $('#g-6').fadeIn();
                    currentSlide = 2;
                } else if (currentSlide === 2) {
                    $('#g-2').css({
                        'transform': 'translate(0px)',
                        'transition': '0.5s',
                    });
                    $('#g-5').hide();
                    $('#g-6').hide();
                    $('#g-3').fadeIn();
                    currentSlide = 1;
                }
            });
        });
    </script>
</body>

</html>