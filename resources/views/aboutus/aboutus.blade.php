<x-DefaultLayout>
    @php($wwa = \App\Models\AboutUsContent::page('who-we-are'))
    <x-Navbar />
    <section id="aboutus">
        <div class="container-fluid px-0" style="height: 100vh; padding-top: 15vh;">
            <div class="step-1 d-flex justify-content-center align-items-center">
                <h1 class="text-uppercase fw-bold main-heading" style="color: #1b6f1b; font-size: 120px;">Who We Are </h1>
            </div>
            @if(isset($wwa['intro']['title']) && trim((string) $wwa['intro']['title']) !== '')
            <div style="height: 12%; background-color: #1b6f1b; color: white;" class="d-flex justify-content-center align-items-center">
                <h2 class="fw-bold text-uppercase fze-4">{{ $wwa['intro']['title'] }}</h2>
            </div>
            @else
            @foreach($headline as $line)
            <div style="height: 12%; background-color: #1b6f1b; color: white;" class="d-flex justify-content-center align-items-center">
                <h2 class="fw-bold text-uppercase fze-4">{{ $line->landing_headline }}</h2>
            </div>
            @endforeach
            @endif
        </div>
        <div class="row pt-5 align-items-center" style="background-color: #f9f0c9b0;">
            <div class="col-md-4 ps-2 d-lg-flex">
                <div class="pe-2">
                    <img class="ab-style-2" src="{{ asset('assets/images/about-img-1.jpg') }}" alt="img2">
                    <div class="d-flex justify-content-center align-items-center mt-2">
                        <img class="ab-style-1 mb-2" src="{{ asset('assets/images/about-img-2.jpg') }}" alt="img3">
                    </div>
                </div>
                <div class="pe-lg-0 pe-2">
                    <div class="d-flex justify-content-center align-items-center mb-2">
                        <img class="ab-style-1" src="{{ asset('assets/images/about-img-3.jpg') }}" alt="img4">
                    </div>
                    <img class="ab-style-3" src="{{ asset('assets/images/about-img-4.jpg') }}" alt="img1">
                </div>
            </div>
            <div class="col-md-8 main-section" style="padding-left: 8vh;">
                <h2 class="main-font fw-bold text-capitalize mb-2 fze-5  main-section-heading">{{ brand_tenant() ? ($wwa['about_block']['title'] ?? 'About Us') : 'About Us' }}</h2>
                <h1 class="main-font fw-bold text-capitalize mb-4 main-section-subheading" style="font-size: 5vh;">{{ brand_tenant() ? ($wwa['about_block']['subtitle'] ?? config('organization.name.en')) : org_name('Globe Allied Healthcare Skill Council') }}</h1>
                <p class="main-font fw-bold fze-2">{{ brand_tenant() ? ($wwa['about_block']['body'] ?? '') : org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ') is a pioneering organization dedicated to enhancing healthcare skills and vocational training. Our mission is to bridge the gap between industry demand and skilled professionals by offering specialized courses in healthcare, paramedical sciences, and allied medical fields.' }}
                </p>
            </div>
            <div style="height: 60px; background-color: #FEBCBD; margin-top: 15px;"></div>
        </div>

        <div class="row align-items-center" style="background-color: #f9f0c9b0;">
            <div class="col-md-6 overflow-hidden">
                <img style="width: 100%; height:80vh; object-fit: cover;" src="{{ asset('assets/images/about-img-5.jpg') }}" alt="">
        </div>
        <div class=" col-md-6 main-font px-4">
            <h1 style="margin-bottom: 50px;" class="fw-bold fze-5">Our Mission</h1>
            <p class=" fw-bold py-3 ps-5 fze-3" style="background-color: #FEBCBD; border-radius: 0px 80px 80px 80px;">{{ brand_tenant() ? ($wwa['mission']['body'] ?? '') : 'We strive to develop a skilled workforce equipped with practical knowledge and hands-on experience in various healthcare domains. Our programs focus on producing competent professionals ready to contribute effectively to hospitals, clinics, and healthcare institutions.' }}
            </p>
        </div>
        </div>
        <div class="row align-items-center" style="background-color: #f9f0c9b0;">
            <div class=" col-md-6 main-font ps-4 pe-2">
                <h1 class="fw-bold fze-5 mb-5 mt-4">Our Vission</h1>
                <p class=" fw-bold py-3 ps-5 fze-3" style="background-color: #FEBCBD; border-radius: 0px 80px 80px 80px;">{{ brand_tenant() ? ($wwa['vision']['body'] ?? '') : 'To become a globally recognized healthcare skill development council that provides high-quality training, fosters innovation, and supports employment opportunities in the healthcare sector.' }}
                </p>
            </div>
            <div class="col-md-6 overflow-hidden">
                <img style="width: 95%; height:50vh; object-fit: cover;" src="{{ asset('assets/images/img-6.jpg') }}" alt="">
            </div>
        </div>
        <div class="row main-font pb-4 pt-5" style="background-color: #f9f0c9b0;">
            <div class="col-md-12">
                <h1 class="text-center fw-bold mb-2" style="font-size: 8vh;">Why choose us</h1>
                <center>
                    <div style="height: 1vh; width: 33%; background-color: #1B6F1A;"></div>
                </center>
            </div>
            <div class="col-md-8 my-5 py-3 rounded-end-pill">
                <div style="background-color: #FCE789;">
                    <h1 class="text-center fze-5 fw-bold">Industry-Oriented Training<i class="fa-solid fa-circle-chevron-down text-success ms-2"></i></h1>
                </div>
                <div style="background-color: #FCE789;">
                    <p class="text-center fze-1">Curriculum aligned with industry standards.</p>
                </div>
            </div>
            <div class="col-md-4"></div>
            <div class="col-md-4"></div>
            <div class="col-md-8 mb-5 py-3 rounded-start-pill" style="background-color: #FCE789;">
                <div style="background-color: #FCE789;">
                    <h1 class="text-center fze-5 fw-bold"><i class="fa-solid fa-circle-chevron-down text-success me-2"></i>Practical Exposure</h1>
                </div>
                <div style="background-color: #FCE789;">
                    <p class="text-center fze-1"> Hands-on training in well-equipped labs and hospitals.</p>
                </div>
            </div>
            <div class="col-md-8 mb-5 py-3 rounded-end-pill" style="background-color: #FCE789;">
                <div style="background-color: #FCE789;">
                    <h1 class="text-center fze-5 fw-bold"><i class="fa-solid fa-circle-chevron-down text-success me-2"></i>Expert Faculty</h1>
                </div>
                <div>
                    <p class="text-center fze-1"> Experienced professionals from the healthcare sector.</p>
                </div>
            </div>
            <div class="col-md-4"></div>
            <div class="col-md-4"></div>
            <div class="col-md-8 py-3 rounded-start-pill" style="background-color: #FCE789;">
                <div>
                    <h1 class="text-center fze-5 fw-bold"><i class="fa-solid fa-circle-chevron-down text-success ms-2"></i>Recognized Certification </h1>
                </div>
                <div>
                    <p class="text-center fze-1">Enhancing employability and career growth.</p>
                </div>
            </div>
            <div class="col-md-8 my-5 py-3 rounded-end-pill" style="background-color: #FCE789;">
                <div>
                    <h1 class="text-center fze-5 fw-bold">Placement Support<i class="fa-solid fa-circle-chevron-down text-success ms-2"></i></h1>
                </div>
                <div>
                    <p class="text-center fze-1"> Guidance for internships and job opportunities.</p>
                </div>
            </div>
            <div class="col-md-4"></div>
        </div>

        <div class="py-3 our-courses-section" style="background-color: #f9f0c9b0;">
            <div>
                <h1 class="text-center fw-bold mb-2 main-font" style="font-size: 8vh;">{{ $wwa['courses_heading']['title'] ?? 'Our Courses' }}</h1>
            </div>
            <center>
                <div class="courses-bottom-line" style="height: 1vh; width: 33%; background-color: #1B6F1A; padding-bottom: 5px;"></div>
            </center>
            <div class="px-5 py-3 mt-5" style="background-color: #FCE789;">
                <div class="row our-courses">
                    <div class="col px-4">
                        <div class="card rounded-5">
                            <div class="card-body">
                                <h5 class="card-title main-font fw-bold">{{ $wwa['courses']['items'][0]['title'] ?? '' }}</h5>
                                <p class="card-text">{{ $wwa['courses']['items'][0]['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card rounded-5">
                            <div class="card-body">
                                <h5 class="card-title main-font fw-bold">{{ $wwa['courses']['items'][1]['title'] ?? '' }}</h5>
                                <p class="card-text">{{ $wwa['courses']['items'][1]['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col px-4">
                        <div class="card rounded-5">
                            <div class="card-body">
                                <h5 class="card-title main-font fw-bold">{{ $wwa['courses']['items'][2]['title'] ?? '' }}</h5>
                                <p class="card-text">{{ $wwa['courses']['items'][2]['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card rounded-5">
                            <div class="card-body">
                                <h5 class="card-title main-font fw-bold">{{ $wwa['courses']['items'][3]['title'] ?? '' }}</h5>
                                <p class="card-text">{{ $wwa['courses']['items'][3]['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col px-4">
                        <div class="card rounded-5">
                            <div class="card-body">
                                <h5 class="card-title main-font fw-bold">{{ $wwa['courses']['items'][4]['title'] ?? '' }}</h5>
                                <p class="card-text">{{ $wwa['courses']['items'][4]['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card rounded-5">
                            <div class="card-body">
                                <h5 class="card-title main-font fw-bold">{{ $wwa['courses']['items'][5]['title'] ?? '' }}</h5>
                                <p class="card-text">{{ $wwa['courses']['items'][5]['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col px-4">
                        <div class="card rounded-5">
                            <div class="card-body">
                                <h5 class="card-title main-font fw-bold">{{ $wwa['courses']['items'][6]['title'] ?? '' }}</h5>
                                <p class="card-text">{{ $wwa['courses']['items'][6]['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card rounded-5">
                            <div class="card-body">
                                <h5 class="card-title main-font fw-bold">{{ $wwa['courses']['items'][7]['title'] ?? '' }}</h5>
                                <p class="card-text">{{ $wwa['courses']['items'][7]['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="py-3 our-services-section" style="background-color: #f9f0c9b0;">
            <div>
                <h1 class="text-center fw-bold mb-2 main-font" style="font-size: 8vh;">{{ $wwa['why2_heading']['title'] ?? 'Why Choose Us?' }}</h1>
            </div>
            <center>
                <div class="services-bottom-line" style="height: 1vh; width: 30%; background-color: #1B6F1A; padding-bottom: 5px;"></div>
            </center>
            <div class="p-lg-5 pt-5 pb-3 px-3 mt-lg-5 mt-2">
                <div class="row">
                    <div class="col mb-lg-0 mb-2">
                        <div class="card py-lg-5 py-3 shadow" style="border-radius: 35px; background-color: #FFE88B;">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img style="width: 15vh; height: 15vh" src="https://img.freepik.com/free-vector/user-circles-set_78370-4704.jpg?uid=R119104888&ga=GA1.1.1106605636.1719834042&semt=ais_hybrid" class="card-img-top  rounded-circle" alt="...">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-center main-font fw-bold fze-1">{!! $wwa['why2']['items'][0]['title'] ?? '' !!}</h5>
                                <p class="text-center fze main-font">{{ $wwa['why2']['items'][0]['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col px-lg-4 mb-lg-0 mb-2">
                        <div class="card py-lg-5 py-3 shadow" style="border-radius: 35px; background-color: #FFE88B;">
                            <div class="d-flex justify-content-center align-items-center  mb-3">
                                <img style="width: 15vh; height: 15vh" src="https://img.freepik.com/free-vector/user-circles-set_78370-4704.jpg?uid=R119104888&ga=GA1.1.1106605636.1719834042&semt=ais_hybrid" class="card-img-top  rounded-circle" alt="...">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-center main-font fw-bold fze-1">{!! $wwa['why2']['items'][1]['title'] ?? '' !!}</h5>
                                <p class="text-center fze main-font">{{ $wwa['why2']['items'][1]['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-lg-0 mb-2">
                        <div class="card py-lg-5 py-3 shadow" style="border-radius: 35px; background-color: #FFE88B;">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img style="width: 15vh; height: 15vh" src="https://img.freepik.com/free-vector/user-circles-set_78370-4704.jpg?uid=R119104888&ga=GA1.1.1106605636.1719834042&semt=ais_hybrid" class="card-img-top  rounded-circle" alt="...">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-center main-font fw-bold fze-1">{!! $wwa['why2']['items'][2]['title'] ?? '' !!}</h5>
                                <p class="text-center fze main-font">{{ $wwa['why2']['items'][2]['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col px-lg-4 mb-lg-0 mb-2">
                        <div class="card py-lg-5 py-3 shadow" style="border-radius: 35px; background-color: #FFE88B;">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img style="width: 15vh; height: 15vh" src="https://img.freepik.com/free-vector/user-circles-set_78370-4704.jpg?uid=R119104888&ga=GA1.1.1106605636.1719834042&semt=ais_hybrid" class="card-img-top rounded-circle" alt="...">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-center main-font fw-bold fze-1">{!! $wwa['why2']['items'][3]['title'] ?? '' !!}</h5>
                                <p class="text-center fze main-font">{{ $wwa['why2']['items'][3]['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col px-lg-4 mb-lg-0 mb-2">
                        <div class="card py-lg-5 py-3 shadow" style="border-radius: 35px; background-color: #FFE88B;">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img style="width: 15vh; height: 15vh" src="https://img.freepik.com/free-vector/user-circles-set_78370-4704.jpg?uid=R119104888&ga=GA1.1.1106605636.1719834042&semt=ais_hybrid" class="card-img-top rounded-circle" alt="...">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-center main-font fw-bold fze-1">{!! $wwa['why2']['items'][4]['title'] ?? '' !!}</h5>
                                <p class="text-center fze main-font">{{ $wwa['why2']['items'][4]['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-3 our-services-section" style="background-color: #f9f0c9b0;">
            <div>
                <h1 class="text-center fw-bold mb-2 main-font" style="font-size: 8vh;">{{ $wwa['services_heading']['title'] ?? 'Our Services' }}</h1>
            </div>
            <center>
                <div class="services-bottom-line" style="height: 1vh; width: 30%; background-color: #1B6F1A; padding-bottom: 5px;"></div>
            </center>
            <div class="p-lg-5 pt-5 pb-3 px-3 mt-lg-5 mt-2">
                <div class="row">
                    <div class="col mb-lg-0 mb-2">
                        <div class="card py-lg-5 py-3 shadow" style="border-radius: 35px; background-color: #FFE88B;">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img style="width: 15vh; height: 15vh" src="https://img.freepik.com/free-vector/user-circles-set_78370-4704.jpg?uid=R119104888&ga=GA1.1.1106605636.1719834042&semt=ais_hybrid" class="card-img-top  rounded-circle" alt="...">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-center main-font fw-bold fze-1">{!! $wwa['services']['items'][0]['title'] ?? '' !!}</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col px-lg-4 mb-lg-0 mb-2">
                        <div class="card py-lg-5 py-3 shadow" style="border-radius: 35px; background-color: #FFE88B;">
                            <div class="d-flex justify-content-center align-items-center  mb-3">
                                <img style="width: 15vh; height: 15vh" src="https://img.freepik.com/free-vector/user-circles-set_78370-4704.jpg?uid=R119104888&ga=GA1.1.1106605636.1719834042&semt=ais_hybrid" class="card-img-top  rounded-circle" alt="...">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-center main-font fw-bold fze-1">{!! $wwa['services']['items'][1]['title'] ?? '' !!}</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-lg-0 mb-2">
                        <div class="card py-lg-5 py-3 shadow" style="border-radius: 35px; background-color: #FFE88B;">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img style="width: 15vh; height: 15vh" src="https://img.freepik.com/free-vector/user-circles-set_78370-4704.jpg?uid=R119104888&ga=GA1.1.1106605636.1719834042&semt=ais_hybrid" class="card-img-top  rounded-circle" alt="...">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-center main-font fw-bold fze-1">{!! $wwa['services']['items'][2]['title'] ?? '' !!}</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col px-lg-4 mb-lg-0 mb-2">
                        <div class="card py-lg-5 py-3 shadow" style="border-radius: 35px; background-color: #FFE88B;">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <img style="width: 15vh; height: 15vh" src="https://img.freepik.com/free-vector/user-circles-set_78370-4704.jpg?uid=R119104888&ga=GA1.1.1106605636.1719834042&semt=ais_hybrid" class="card-img-top rounded-circle" alt="...">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-center main-font fw-bold fze-1">{!! $wwa['services']['items'][3]['title'] ?? '' !!}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extrajscdns')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js" integrity="sha512-HGOnQO9+SP1V92SrtZfjqxxtLmVzqZpjFFekvzZVWoiASSQgSr4cw9Kqd2+l8Llp4Gm0G8GIFJ4ddwZilcdb8A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @endsection

    @section('extrajs')
    <script>
        $(document).ready(function() {
            $('.our-courses').slick({
                dots: false,
                infinite: true,
                arrows: true,
                speed: 300,
                slidesToShow: 3,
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
        })
    </script>
    @endsection

    @section('extracss')
    <style>
        #aboutus .step-1 {
            background-image: url(" {{ asset('assets/images/step1.jpg') }}");
            background-repeat: no-repeat;
            background-size: cover;
            height: 88%;
        }

        #aboutus .ab-style-1 {
            height: 25vh;
            width: 25vh;
            border-radius: 50%;
        }

        #aboutus .ab-style-2 {
            height: 25vh;
            width: 35vh;
            border-radius: 90px 90px 0px 90px;
        }

        #aboutus .ab-style-3 {
            height: 25vh;
            width: 35vh;
            border-radius: 0px 90px 90px 90px;
        }

        /* Media Query */
        @media (max-width: 600px) {
            #aboutus .step-1 {
                height: 88%;
            }

            #aboutus .container-fluid .step-1 .main-heading {
                font-size: 70px !important;
                text-align: center !important;
                margin-top: 15vh;
            }

            #aboutus .container-fluid .fze-4 {
                font-size: 2.8vh !important;
                text-align: center;
            }

            #aboutus .ab-style-1 {
                border-radius: 0px;
                height: 25vh !important;
                width: 100%;
            }

            #aboutus .ab-style-3 {
                height: 25vh !important;
                width: 100%;
                border-radius: 0px;
            }

            #aboutus .ab-style-2 {
                height: 25vh !important;
                width: 100%;
                border-radius: 0px;
            }

            #aboutus .main-section-heading {
                font-size: 45px;
                text-align: center;

            }

            #aboutus .main-section {
                padding-inline: 2vh !important;
                margin-block: 2vh !important;

            }

            #aboutus .main-section-subheading {
                font-size: 30px !important;
                text-align: center;
            }

            #aboutus .main-section>p {
                font-size: 1.8vh !important;
                text-align: center;
            }

            #aboutus .our-courses-section h1 {
                font-size: 4vh !important;
            }

            #aboutus .our-services-section h1 {
                font-size: 4vh !important;
            }

            #aboutus .our-courses-section .courses-bottom-line {
                width: 60% !important;
            }

            #aboutus .our-services-section .services-bottom-line {
                width: 60% !important;
            }
        }
    </style>
    @endsection

    @section('extracsscdns')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" integrity="sha512-yHknP1/AwR+yx26cB1y0cjvQUMvEa2PFzt1c9LlS4pRQ5NOTZFWbhBig+X9G9eYW/8m0/4OXNx8pxJ6z57x0dw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css" integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endsection
    <x-Footer />
</x-DefaultLayout>