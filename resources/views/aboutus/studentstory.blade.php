<x-DefaultLayout subheading="Student Success Story">
    @php($ss = \App\Models\AboutUsContent::page('students-success-story'))
    <x-Navbar />
    {{--Student Success Story main section Start--}}
    <main id="student-success-story">
        <div class="container-fluid h-100 position-relative d-flex justify-content-center align-items-center">
            <div class="overlay opacity-25"></div>
            <div class="d-flex justify-content-center align-items-center h-100">
                <div class="mt-lg-5 mt-0">
                    <h1 style="text-shadow:2px 2px  {{ brand('primary', '#7a0202') }}8a; font-size: 10vh;" class="fw-bold text-uppercase text-center main-font">Student Success Story</h1>
                    <nav aria-label="breadcrumb" class="d-flex justify-content-center align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">Home</a></li>
                            <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">About Us</a></li>
                            <li class="breadcrumb-item active fze fw-bold" aria-current="page">Student Success Story</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </main>
    {{--Student Success Story main section End--}}

    {{--Student Success Story Info section Start--}}
    <section id="student-success-story-info" class="position-relative">
        <div class="container-fluid position-absolute three-container">
            <div class="row px-5 student-img">
                <div class="col-md-3 pe-3">
                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/group-six-indian-businessman-suits-posed-outdoor-winter-day-europe-looking-laptop_627829-13345.jpg?t=st=1743146702~exp=1743150302~hmac=3b1428aa9053b7c17bea3ff53effae7f3b8cfd96a7f25f6228ff29d7745eed58&w=996" alt="" class="img-three w-100">
                </div>
                <div class="col-md-3 pe-3">
                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/focused-students-browsing-tablet-computer-talking_1262-14928.jpg?t=st=1743146501~exp=1743150101~hmac=8b9f67f197dee30f0072769da2b08bc559f0950b9a9a9b3cea18600367df038d&w=996" alt="" class="img-three w-100">
                </div>
                <div class="col-md-3 pe-3">
                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/cheerful-students-celebrating_23-2147656139.jpg?t=st=1743146827~exp=1743150427~hmac=fa429a871fd9367fe03443da7b499224bfffce4951b115a28bc12fa2073ec4c2&w=996" alt="" class="img-three w-100">
                </div>
                <div class="col-md-3 pe-3">
                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/financial-expert-explaining-interns-how-plan-corporate-budget_1262-14921.jpg?t=st=1743146873~exp=1743150473~hmac=faf052a71c261462ab5870027e20e8a90e640e7c0d1653c6cb885ee299931414&w=996" alt="" class="img-three w-100">
                </div>
                <div class="col-md-3">
                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/financial-expert-explaining-interns-how-plan-corporate-budget_1262-14921.jpg?t=st=1743146873~exp=1743150473~hmac=faf052a71c261462ab5870027e20e8a90e640e7c0d1653c6cb885ee299931414&w=996" alt="" class="img-three w-100">
                </div>
            </div>
        </div>
    </section>
    {{--Student Success Story Info section End--}}

    {{--Student Success Story product section Start--}}
    <section id="student-success-story-product">
        <div class="container-fluid d-flex justify-content-center align-items-center">
            <div class="row" style="width: 85%;">
                <div class="col-md-8 mb-4">
                    <h3 class="main-font fze-3 fw-bold text-uppercase">
                        {{ $ss['banner']['title'] ?? ('' . org_short('GAHSC') . ' provides world-class healthcare training with hands-on experience for career success.') }}
                    </h3>
                </div>
                <div class="col-md-4"></div>
                <div class="col-md-6 pe-5">
                    <p class="main-font fze">
                        {{ $ss['banner']['subtitle'] ?? ('' . org_name('Globe Allied Healthcare Skill Council') . ' is dedicated to delivering world-class education an hands-on practical training to aspiring healthcare professionals.') }} </p>
                </div>
                <div class="col-md-6 pe-5">
                    <p class="main-font fze">
                        {{ $ss['banner']['body'] ?? 'We also provide 100% placement support, ensuring our students achieve successful careers. Join us today and become part of our ever-growing family of accomplished alumni!' }}
                    </p>
                </div>
            </div>
        </div>
    </section>
    {{--Student Success Story product section End--}}

    {{--Student Success Story content section Start--}}
    <section id="student-success-story-content">
        <div class="container-fluid d-flex justify-content-center align-items-center">
            <div class="row w-75 align-items-center" style="padding-bottom: 20vh;">
                <div class="col-md-6 d-lg-flex justify-content-end align-items-center pe-lg-5 py-3 position-relative">
                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/group-six-south-asian-indian-mans-traditional-casual-business-wear-standing-making-selfie-mobile-phone-together_627829-1794.jpg?t=st=1743157773~exp=1743161373~hmac=af2cb56000cb958b0333ccc069847cb57c4d6d4257877d6936ef15f30dafb923&w=996" alt="" class="row-img rounded-3 shadow-sm ">
                    <div class="card position-absolute rounded-2 shadow-sm mt-lg-0 mt-4" style="top: 70%; left: 10%; width: 70%;">
                        <div class="card-body">
                            <h6 class="main-font fze-1 text-center fw-bold">{{ $ss['story_card']['title'] ?? 'Student Success Story' }}</h6>
                            <p class="main-font fze">{{ $ss['story_card']['body'] ?? ('' . org_name('Globe Allied Healthcare Skill Council') . ' offers world-class education, hands-on training, and guaranteed placement support for aspiring healthcare professionals.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <h1 class="main-font fw-bold text-uppercase fze-3 mb-3">{{ $ss['infra']['title'] ?? 'State-of-the-Art Infrastructure' }}</h1>
                    <p class="main-font py-2 fze">{{ $ss['infra']['body'] ?? 'Equipped with smart boards, projectors, and ergonomic seating for an enhanced learning experience.Well-equipped labs for medical, diagnostic, and allied healthcare training, including:' }}
                    </p>
                    <div class="row">
                        <div class="col-md-12 border-start border-4 mt-4">
                            <p class="main-font ms-2 fw-bold" style="font-size: 1.5vh;">"{{ $ss['quote']['body'] ?? ('At ' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . '), we are committed to social responsibility by fostering healthcare education, improving community well-being, and enhancing skill development for a healthier society.') }}"</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    {{--Student Success Story content section End--}}

    <x-Footer />
    @section('extracss')
    <style>
        /* Student Success Story main section Start css*/
        #student-success-story {
            height: 100vh;
        }

        #student-success-story .container-fluid {
            background-image: url('https://img.freepik.com/premium-photo/business-success-gesture-people-concept-silhouette-happy-businessman-raising-fist-celebrating-victory-office-window-background_380164-130665.jpg?w=996');
            background-repeat: no-repeat;
            background-size: cover;
        }

        #student-success-story .container-fluid .overlay {
            position: absolute;
            height: 100%;
            width: 100%;
            left: 0;
            background-color: #111111;
        }

        /* Student Success Story main section End */
        /* Student Success Story Info section Start */
        #student-success-story-info .img-three {
            height: 30vh;
            border-radius: 10px;
        }

        #student-success-story-info {
            height: 30vh;
        }

        #student-success-story-info .three-container {
            top: -40%;
        }

        /* Student Success Story Info section End */

        #student-success-story-content .row-img {
            width: 100%;
            height: 40vh;
        }

        /* Media Query for Student Success Story Start */
        @media (max-width: 576px) {
            #student-success-story .container-fluid h1 {
                font-size: 4vh !important;
                padding-top: 25vh;
            }

            #student-success-story-info {
                height: 25vh;
            }

            #student-success-story-product .fze-3 {
                font-size: 2.5vh;
            }

            #student-success-story-content .row-img {
                width: 100%;
                height: 25vh;
            }

            #student-success-story-content .card {
                position: relative !important;
                left: 0% !important;
                top: 0% !important;
                width: 100% !important;
            }

            #student-success-story-content .fze-3 {
                font-size: 2.5vh !important;
            }

            #student-success-story-content .fze-1 {
                font-size: 2.4vh;
            }
            #student-success-story-content .w-75{
                padding-bottom: 5vh !important;
            }

        }

        /* Media Query for Student Success Story Start */
    </style>
    @endsection

    @section('extracsscdns')
    <link rel="stylesheet" href="/lib/slick/1.9.0/slick.min.css" integrity="sha512-yHknP1/AwR+yx26cB1y0cjvQUMvEa2PFzt1c9LlS4pRQ5NOTZFWbhBig+X9G9eYW/8m0/4OXNx8pxJ6z57x0dw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/lib/slick/1.9.0/slick-theme.min.css" integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endsection

    @section('extrajscdns')
    <script src="/lib/slick/1.9.0/slick.min.js" integrity="sha512-HGOnQO9+SP1V92SrtZfjqxxtLmVzqZpjFFekvzZVWoiASSQgSr4cw9Kqd2+l8Llp4Gm0G8GIFJ4ddwZilcdb8A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @endsection
    @section ('extrajs')
    <script>
        $(document).ready(function() {
            $('.student-img').slick({
                dots: false,
                infinite: true,
                speed: 300,
                slidesToShow: 4,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,
                arrows: false,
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
                            slidesToScroll: 2,
                            dots: false
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1,
                            dots: false
                        }
                    }
                ]
            });
        });
    </script>
    @endsection
</x-DefaultLayout>