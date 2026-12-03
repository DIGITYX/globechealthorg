<x-DefaultLayout subheading="Our Facilities">
    @php($of = \App\Models\AboutUsContent::page('our-facilites'))
    <x-Navbar />
    {{--Our Facilities Section Start--}}
    <main id="our-facilites">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center h-100">
            <div>
                <h1 style="text-shadow:2px 2px  {{ brand('primary', '#7a0202') }}8a; font-size: 10vh;" class="fw-bold text-uppercase text-center main-font">Our Facilities</h1>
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

    {{--Our Facilities Info Start--}}
    <section id="our-facilites-info">
        <div class="container-fluid">
            <div class="row mt-5 mx-lg-5">
                <div class="col-md-6 px-5 d-flex justify-content-center align-items-center">
                    <div style="height: 60%;">
                        <h1 class="main-font fw-bold text-uppercase text-center fze-3 pb-3">{{ $of['intro']['title'] ?? 'Our Facilities' }}</h1>
                        <p class="main-font text-uppercase text-center fze">{{ $of['intro']['body'] ?? 'We offer modern classrooms, a well-stocked library, advanced laboratories, secure hostel accommodation, a hygienic cafeteria, sports and recreation facilities, campus-wide Wi-Fi, and 24/7 security to ensure a safe and enriching learning environment.' }}</p>
                        <div class="d-flex justify-content-center align-items-center" style="height: 68%;">
                            <img src="{{ asset('assets/images/arrow.png') }}" alt="arrow" class="arrow-img">
                            <button class="btn rounded-pill web-btn-3 fze fw-bold text-capitalize" style="transform: rotate(-25deg);">view more</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6  mb-5">
                    <div class="d-lg-flex">
                        <div class="mb-lg-5 mb-2">
                            <div class="card border-0">
                                <div class="card-body">
                                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/closeup-computer-laptop-screen-showing-ideas-wooden-table_53876-16088.jpg?t=st=1743247504~exp=1743251104~hmac=60bc22cf97ef950e40dbaf795f6883405d63c6842229ea62cbed8fbb9a805acb&w=996" alt="" class="four-img">
                                </div>
                            </div>
                            <div class="card  border-0">
                                <div class="card-body">
                                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/preteen-boy-uses-laptop-make-online-classes_158595-7541.jpg?t=st=1743247530~exp=1743251130~hmac=24d121cfe9b469eb9dfffbb56e33baf48b1c45d79a0b82b7ce618e42006b2fbc&w=996" alt="" class="four-img">
                                </div>
                            </div>
                        </div>
                        <div class="mt-lg-5">
                            <div class="card border-0">
                                <div class="card-body">
                                    <img loading="lazy" decoding="async" src="https://img.freepik.com/premium-photo/decision-concepts-with-businessman-holding-notrpaper-b-table_254791-1567.jpg?w=900" alt="" class="four-img">
                                </div>
                            </div>
                            <div class="card border-0">
                                <div class="card-body">
                                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/shoukder-view-unrecognizable-person-examining-analysis-chart-tablet-pc_1098-18930.jpg?t=st=1743247612~exp=1743251212~hmac=16156ad61e6086e44dba1b6ca5585c220acb1cbf03ff48fb4cb3f542bcae0836&w=996" alt="" class="four-img">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    {{--Our Facilities Info End--}}

    {{--Our Facilities product Start--}}
    <section id="our-facilites-product">
        <div class="container-fluid px-0">
            <div class="row px-5 py-5" style="background-color: {{ brand('soft', '#F9EFC8') }};">
                <div class="col-md-6 my-lg-5 pe-lg-5">
                    <h3 class="main-font fw-bold text-capitalize fze-3">{{ $of['banner']['title'] ?? ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ') offers world-class training and skill development in healthcare.') }}</h3>
                    <button class="btn fze shadow-sm rounded-pill text-capitalize web-btn-2 fw-bold mt-lg-5 mt-3 mb-lg-0 mb-3
                    "><u>Learn More</u><i class="bi bi-arrow-up-right"></i></button>
                </div>
                <div class="col-md-6 my-lg-5">
                    <p class="main-font fw-bold text-capitalize fze">
                        {{ $of['banner']['subtitle'] ?? ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ') offers world-class training and skill development in healthcare, supportive learning environment for aspiring professionals.') }}
                    </p>
                </div>
            </div>
            <div class="row" style="height: 30vh;">
                <div class="col-md-6">
                    <h1 class="fw-bold text-capitalize text-center fze-4 mt-2 me-0 text-uppercase text-center" style="color: #fff; text-shadow:2px 2px {{ brand('primary', '#7a0202') }}73;">
                        Our Commitment to Social Responsibility
                    </h1>
                </div>
                <div class="col-md-6 position-relative">
                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/students-working-study-group_23-2149281141.jpg?t=st=1743399914~exp=1743403514~hmac=6b10503c52243ebf838d051666828eeaea38b35cedd812a71007ea3e3ecfa034&w=996" alt="" class="product-img position-absolute" style="top: -70%;">
                </div>
            </div>
        </div>
    </section>
    {{--Our Facilities product End--}}

    {{--Our Facilities content Start--}}
    <section>
        <div class="container-fluid">
            <div class="row p-lg-5 rounded-3">
                <div class="col-md-4 px-3 mb-lg-0 mb-4">
                    <div class="card border-0 shadow-sm px-3" style="background-color:rgb(246, 244, 238);">
                        <div class="card-body">
                            <h2 class="main-font fze-3 fw-bold text-capitalize">{{ $of['facilities']['items'][0]['title'] ?? 'Career Prospects in Healthcare' }}</h2>
                            <p class="main-font fze text-capitalize py-3">{{ $of['facilities']['items'][0]['text'] ?? 'We strive to provide high-quality healthcare education and training to individuals from diverse backgrounds, including underprivileged and rural communities.' }}</p>
                            <button class="web-btn-3 rounded-pill fw-bold my-2 p-2 fze">View More</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 px-3">
                    <div class="card border-0 shadow px-3" style="background-color: {{ brand('primary', '#7A0202') }};">
                        <div class="card-body">
                            <h2 class="text-light fze-3 fw-bold text-capitalize pb-3">{{ $of['facilities']['items'][1]['title'] ?? 'Library & Research Facilities' }}</h2>
                            <p class="text-light fze  text-capitalize py-3">{{ $of['facilities']['items'][1]['text'] ?? '1.Medical Library – Extensive collection of books, journals, and digital resources for healthcare and medical studies.' }}</p>
                            <p class="text-light fze text-capitalize py-3">{{ $of['facilities']['items'][1]['body'] ?? '2.E-Library & Online Learning Portals – Access to digital content, e-books, research papers, and video lectures.' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4  px-3">
                    <div class="card border-0 shadow-sm px-3 my-4" style="background-color:rgb(246, 244, 238);">
                        <div class="card-body">
                            <h2 class=" main-font fze-3 fw-bold text-capitalize pb-3">{{ $of['facilities']['items'][2]['title'] ?? 'Research & Development Center' }}</h2>
                            <p class="main-font fze text-capitalize py-3">{{ $of['facilities']['items'][2]['text'] ?? '1.Expert Faculty & Mentors: Qualified doctors, healthcare professionals, and industry experts.' }}</p>
                            <p class="main-font fze text-capitalize py-3">{{ $of['facilities']['items'][2]['body'] ?? ' 2.Personalized Guidance: Mentorship and career support.\n                                Modern Hostel: Separate facilities for boys & girls with 24/7 security.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--Our Facilities content --}}

    {{--Our Facilities Section Start CSS--}}
    <style>
        #our-facilites {
            height: 100vh;
        }

        #our-facilites .container-fluid {
            background-image: url("https://img.freepik.com/free-photo/standard-quality-control-collage-concept_23-2149595845.jpg?t=st=1743506889~exp=1743510489~hmac=dda43f2cc8afa724b1c0ebae5da7fb0040b520ed06a627c379ceda1ff8d120b0&w=996");
            background-size: cover;
            background-repeat: no-repeat;
        }

        /* Our Facilities Info Start */
        #our-facilites-info .four-img {
            width: 40vh;
            height: 35vh;
        }

        /* Our Facilities Info Start */

        /* Our Facilities product Start*/
        #our-facilites-product .product-img {
            width: 94vh;
            height: 40vh;
            object-fit: cover;
        }

        #our-facilites-info .arrow-img {
            width: 20vh;
            height: 15vh;
        }

        /*Our Facilities product Start */
        /* Media Query for Our Facilities Start*/
        @media (max-width: 576px) {
            #our-facilites h1 {
                font-size: 7vh !important;
                padding-top: 30vh !important;
            }

            #our-facilites-info .row .col-md-6 {
                height: 0% !important;
            }

            #our-facilites-info .four-img {
                width: 100% !important;
            }

            #our-facilites-product .product-img {
                width: 100% !important;
                height: 30vh !important;
            }

            #our-facilites-product .fze-4 {
                font-size: 3vh;
            }
            #our-facilites-product .fze-3 {
                font-size: 2vh !important;
            }
        }

        /* Media Query for Our Facilities End*/
    </style>
    {{--Our Facilities Section End CSS--}}


    <x-Footer />

</x-DefaultLayout>