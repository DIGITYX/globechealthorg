<x-DefaultLayout>
    @php($dm = \App\Models\AboutUsContent::page('director-message'))
    <x-Navbar />
    {{--Director Message Start--}}
    <div id="directormessage">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center">
            <div>
                <h1 class="fw-bold main-font text-uppercase" style="font-size: 30px; font-size: 13vh; text-shadow: 2px 2px {{ brand('primary', '#7a0202') }}8a;">Director Message</h1>
                <nav aria-label="breadcrumb" class="d-flex justify-content-center align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">Home</a></li>
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">About Us</a></li>
                        <li class="breadcrumb-item active fze fw-bold" aria-current="page">Director Message</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    {{--Director Message End--}}

    <div id="directorinfo">
        <div class="container-fluid p-lg-5 px-3 py-5">
            <div class="row px-lg-5">
                <div class="col-md-4">
                    <div class="w-50">
                        <p class="fze main-font text-center p-2 shadow rounded-pill text-uppercase font-500"><i class="bi bi-chat-right-dots-fill me-2"></i>director's message</p>
                    </div><br>
                    <div class="d-block">
                        <h2 class="text-capitalize main-font fze-1 font-600"><span style="color: #F8CC39;" class="fw-bold fze-3">Dear Aspiring</span> Healthcare Professionals,</h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-transparent">
                        <div class="card-body">
                            <p class="fze main-font">{{ $dm['paras']['items'][0]['text'] ?? ('Welcome to the ' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . '), where we are committed to shaping the future of healthcare by equipping aspiring professionals with industry-relevant skills and knowledge.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-transparent">
                        <div class="card-body">
                            <p class="fze main-font">{{ $dm['paras']['items'][1]['text'] ?? ('The healthcare sector is rapidly evolving, demanding skilled individuals who can contribute effectively to patient care and medical advancements. At ' . org_short('GAHSC') . ', we bridge the gap between academic learning and practical expertise.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row px-lg-5 mt-4">
                <div class="col-md-12">
                    <div class="card border-0 bg-transparent">
                        <div class="card-body">
                            <p class="fze main-font">{{ $dm['paras']['items'][2]['text'] ?? ('At ' . org_short('GAHSC') . ', we bridge the gap between academic learning and practical expertise through our high-quality vocational training programs. Our diverse range of courses, from nursing assistance to advanced medical technology, ensures that learners gain the necessary competencies to excel in the healthcare industry.') }}</p>
                            <p class="fze main-font mt-3">{{ $dm['paras']['items'][3]['text'] ?? 'Our mission is to empower students with hands-on training, modern infrastructure, and expert mentorship. With affiliations to top healthcare institutions and real-world exposure through internships and practical training, we prepare candidates to be job-ready from day one.' }}</p>
                            <p class="fze main-font mt-3">{{ $dm['paras']['items'][4]['text'] ?? 'We invite students, healthcare aspirants, and professionals to join us in revolutionizing healthcare education. Together, we can create a skilled workforce dedicated to providing quality medical services to society.' }}</p>
                            <div class="mt-4">
                                <p class="fze main-font fw-bold mb-1">Best Regards,</p>
                                <h4 class="main-font fw-bold fze-1" style="color: #F8CC39;">{{ $dm['message']['title'] ?? 'Mr. Prasenjit N Sahu' }}</h4>
                                <p class="fze main-font">{{ $dm['message']['subtitle'] ?? ('Director, ' . org_name('Globe Allied Healthcare Skill Council') . '') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--Director product Information Start--}}
    <div id="directorinfo-product">
        <div class="container-fluid p-lg-5 pt-lg-3 p-3">
            <div class="row px-lg-5">
                <div class="col-md-4 px-2">
                    <div class="card mb-lg-0 mb-5 border-0 shadow bg-transparent rounded-pill py-2">
                        <div class="row g-0">
                            <div class="col-md-4 d-flex justify-content-center align-items-center">
                                <img loading="lazy" decoding="async" src="/assets/images/stock/casual-coworkers-long-hair-executives-explaining_1134-692.jpg" class="img-fluid rounded-circle three-img" alt="insdustry">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                            <h5 class="card-title main-font fw-bold fze">{{ $dm['highlights']['items'][0]['title'] ?? 'Academia Meets Industry' }}</h5>
                            <p class="main-font">{{ $dm['highlights']['items'][0]['text'] ?? ('' . org_short('GAHSC') . ' provides vocational training, bridging academia and industry to develop skilled healthcare professionals through our diverse range of courses.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 px-2">
                    <div class="card mb-lg-0 mb-5 border-0 shadow bg-transparent rounded-pill py-2">
                        <div class="row g-0">
                            <div class="col-md-4 d-flex justify-content-center align-items-center">
                                <img loading="lazy" decoding="async" src="/assets/images/stock/happy-successful-businessman_53876-89038.jpg" class="img-fluid rounded-circle three-img" alt="jobready">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                            <h5 class="card-title main-font fw-bold fze">{{ $dm['highlights']['items'][1]['title'] ?? 'Job-Ready Empowerment' }}</h5>
                            <p class="card-text main-font">{{ $dm['highlights']['items'][1]['text'] ?? ('' . org_short('GAHSC') . ' empowers students with hands-on training, modern infrastructure, and expert mentorship, ensuring they are job-ready from day one.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 px-2">
                    <div class="card mb-lg-0 mb-5 border-0 shadow bg-transparent rounded-pill py-2">
                        <div class="row g-0">
                            <div class="col-md-4 d-flex justify-content-center align-items-center">
                                <img loading="lazy" decoding="async" src="/assets/images/stock/female-doctor-lab-coat-white-isolated-wearing-virtual-realit.jpg" class="img-fluid rounded-circle three-img" alt="health">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                            <h5 class="card-title main-font fw-bold fze">{{ $dm['highlights']['items'][2]['title'] ?? 'Healthcare Revolution' }}</h5>
                            <p class="card-text main-font">{{ $dm['highlights']['items'][2]['text'] ?? 'We invite students, healthcare aspirants, and professionals to join us in revolutionizing healthcare education. Together, we can create a skilled workforce dedicated to providing quality medical services to society.' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--Director product Information End--}}

    {{--Director product Image Start--}}
    <div id="drectorinfo-image">
        <div class="container-fluid">
            <div class="row p-lg-5 p-3 mb-lg-4">
                <div class="col-md-7 d-flex justify-content-end align-items-center ps-lg-5">
                    <img loading="lazy" decoding="async" src="/assets/images/stock/two-businessman-looking-smiling-woman-giving-presentation-fl.jpg" alt="" class="drectorinfo-img-1 rounded-5 shadow-sm">
                </div>
                <div class="col-md-5 position-relative rounded-5">
                    <img loading="lazy" decoding="async" src="/assets/images/stock/successful-financier-showing-smartphone_1262-3117.jpg" alt="" class="drectorinfo-img-2 position-absolute rounded-5 shadow-sm">
                    <div class="video-overlay position-absolute rounded-5 d-flex justify-content-center align-items-center">
                        <a href="javascript:void(0)" class="btn shadow rounded-circle btn-outline-warning"><i class="fa-solid fa-circle-play"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--Director product Image End--}}

    @section('extracss')
    <style>
        /* Director Message CSS*/
        #directormessage {
            height: 100vh;
        }

        #directormessage .container-fluid {
            background-image: url("/assets/images/stock/focused-mature-businessman-using-tablet-while-his-colleagues.jpg");
            background-size: cover;
            background-repeat: no-repeat;
        }

        /* Director Message CSSm End*/
        /* drectorinfo-image css Start*/
        #drectorinfo-image .drectorinfo-img-2 {
            height: 45vh;
            width: 38vw;
            top: 15%;
            left: -20%;

        }

        #drectorinfo-image .drectorinfo-img-1 {
            height: 65vh;
            width: 45vw;
        }

        #drectorinfo-image .col-md-5 .video-overlay {
            background-color: #1111116e;
            height: 45vh;
            width: 38vw;
            top: 15%;
            left: -20%;
        }

        /* drectorinfo-image css Start */
        /* directorinfo-product css Start*/
        #directorinfo-product .container-fluid .three-img {
            width: 13vh;
            height: 13vh;
        }

        /* directorinfo-product End */

        /*Media Query*/
        @media(max-width: 600px) {

            #directormessage h1 {
                font-size: 6vh !important;
                text-align: center;
                padding-top: 25vh;
            }

            #directorinfo .w-50 {
                width: 100% !important;
            }

            .d-block {
                text-align: center;
            }

            #directorinfo-product .rounded-pill {
                border-radius: 0px !important;
            }

            #drectorinfo-image .p-5 {
                margin-top: 10px !important;
            }

            #drectorinfo-image .drectorinfo-img-1 {
                height: 30vh;
                width: 100%;
            }

            #drectorinfo-image .drectorinfo-img-2 {
                position: relative !important;
                height: 30vh;
                width: 100%;
                top: 0 !important;
                left: 0 !important;
                margin-block: 5vh !important;
            }

            #drectorinfo-image .video-overlay {
                height: 30vh !important;
                width: 100% !important;
                left: 0 !important;
                top: 0 !important;
                margin-block: 5vh !important;
            }
        }
    </style>
    @endsection

    <x-Footer />
</x-DefaultLayout>