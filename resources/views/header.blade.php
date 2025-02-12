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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.0/themes/base/jquery-ui.min.css" integrity="sha512-F8mgNaoH6SSws+tuDTveIu+hx6JkVcuLqTQ/S/KJaHJjGc8eUxIrBawMnasq2FDlfo7FYsD8buQXVwD+0upbcA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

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

        .navbar .dropdown-item {
            outline: none;
        }

        .navbar .dropdown-item:active {
            background-color: transparent;
        }

        .navbar .dropdown-item:focus {
            background-color: transparent;
        }

        .navbar .dropdown-item:hover {
            background-color: transparent;
        }

        /* navbar end */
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
                                    <li><a class="dropdown-item fw-bold fs-5" style="color: #fff;" href="{{route('nursingIndia')}}">Nursing</a></li>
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

    <!-- jquery cdn -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- jquery ui js cdn -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.0/jquery-ui.min.js" integrity="sha512-MlEyuwT6VkRXExjj8CdBKNgd+e2H+aYZOCUaCrt9KRk6MlZDOs91V1yK22rwm8aCIsb5Ec1euL8f0g58RKT/Pg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- slick js cdn -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js" integrity="sha512-HGOnQO9+SP1V92SrtZfjqxxtLmVzqZpjFFekvzZVWoiASSQgSr4cw9Kqd2+l8Llp4Gm0G8GIFJ4ddwZilcdb8A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- sweetalert cdn -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- bootstrap js cdn -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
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

        });
    </script>
</body>