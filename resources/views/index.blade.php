<x-DefaultLayout>
    <x-Navbar />
    @section('extracsscdns')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    @endsection
    @section('extracss')
    <style>
        /* main content */
        #main-content {
            height: 100vh;
            width: 100%;
            padding-top: 25vh;
            background-color: #fbd13a1f;
        }

        #main-content .banner-img {
            height: 70vh;
            width: 70vh;
        }


        /* info start */
        #info {
            background-color: #fbd13a1f;
        }

        #info .swiper {
            width: 100%;
            height: 45vh;
            margin-left: auto;
            margin-right: auto;
        }

        #info .swiper-slide {
            background-size: cover;
            background-position: center;
        }

        #info .gallery-showcase2 {
            height: 80%;
            width: 100%;
        }

        #info .mySwiper {
            height: 20%;
            box-sizing: border-box;
            padding: 10px 0;
        }

        #info .mySwiper .swiper-slide {
            width: 25%;
            height: 100%;
            opacity: 0.4;
        }

        #info .mySwiper .swiper-slide-thumb-active {
            opacity: 1;
        }

        #info .swiper-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        #info .campus {
            height: 65vh;
            width: 100%;
        }

        #info .notices {
            height: 65vh;
            width: 100%;
        }

        /* info end */
    </style>
    @endsection
    {{--main content start--}}
    <main id="main-content">
        <div class="container-fluid px-5 pb-5 h-100 w-100">
            <div class="card border-0 bg-transparent">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h1 class="main-font fze-5 text-capitalize font-500">explore our paramedical courses for a fulfilling <span class="third-font fw-bold font-s-2">healthcare career</span></h1>
                            <div class="card mt-5 shadow-sm" style="background-color: #fbd13a6e; border-color: #7a02022b;">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-5">
                                            <select class="form-select shadow-none font-500 fze" aria-label="Default select example" style="border-color: #7a02022b; background-color: #F9EFC8; color: #7a0202;">
                                                <option selected class="fze text-capitalize font-500">Select Department</option>
                                                <option value="1" class="fze text-capitalize font-500">One</option>
                                                <option value="2" class="fze text-capitalize font-500">Two</option>
                                                <option value="3" class="fze text-capitalize font-500">Three</option>
                                            </select>
                                        </div>
                                        <div class="col-md-5 ps-2">
                                            <select class="form-select shadow-none font-500 fze" aria-label="Default select example" style="border-color: #7a02022b; background-color: #F9EFC8; color: #7a0202;">
                                                <option selected class="fze text-capitalize font-500">Select Course</option>
                                                <option value="1" class="fze text-capitalize font-500">One</option>
                                                <option value="2" class="fze text-capitalize font-500">Two</option>
                                                <option value="3" class="fze text-capitalize font-500">Three</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2 ps-2">
                                            <button type="submit" class="btn web-btn fze text-capitalize rounded-2 w-100">Search</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <img src="{{ asset('assets/images/banner.png') }}" alt="banner-img" class="banner-img float-end">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    {{--main content end--}}

    {{--intro start--}}
    <section id="intro">
        <div class="container-fluid px-5 py-3" style="background-color: #1B6F1B;">
            <div class="card bg-transparent border-0">
                <div class="card-body">
                    <h2 class="text-center fw-bold fze-4 second-font text-uppercase">welcome to globe allied healthcare skill council</h2>
                </div>
            </div>
        </div>
    </section>
    {{--intro end--}}

    {{--info start--}}
    <section id="info">
        <div class="container-fluid p-5">
            <div class="row">
                <div class="col-md-6 pe-1">
                    <div class="card border-0" style="background-color: #7a0202;">
                        <h2 class="text-uppercase second-font fze-3 fw-bold text-center">important notice</h2>
                        <div class="card-body campus">
                            <div class="row">
                                <div class="col-md-12">
                                    <h2 class="text-capitalize main-font fze-3 fw-bold">take a campus tour</h2>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card bg-transparent border-0 h-100">
                                                <div class="card-body position-relative px-0">
                                                    <div style="--swiper-navigation-color: #fff; --swiper-pagination-color: #fff" class="swiper mySwiper2">
                                                        <div class="swiper-wrapper">
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-1.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-2.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-3.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-4.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-5.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-6.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-7.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-8.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-9.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-10.jpg" />
                                                            </div>
                                                        </div>
                                                        <div class="swiper-button-next"></div>
                                                        <div class="swiper-button-prev"></div>
                                                    </div>
                                                    <div thumbsSlider="" class="swiper mySwiper">
                                                        <div class="swiper-wrapper">
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-1.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-2.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-3.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-4.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-5.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-6.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-7.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-8.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-9.jpg" />
                                                            </div>
                                                            <div class="swiper-slide">
                                                                <img src="https://swiperjs.com/demos/images/nature-10.jpg" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 ps-1">
                    <div class="card border-0" style="background-color: #7a0202;">
                        <h2 class="text-uppercase second-font fze-3 fw-bold text-center">important notice</h2>
                        <div class="card-body notices">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--info end--}}
    <x-Footer />
    @section('extrajscdns')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @endsection
    @section('extrajs')
    <script>
        $(document).ready(function() {
            var swiper = new Swiper(".mySwiper", {
                loop: true,
                spaceBetween: 10,
                slidesPerView: 4,
                freeMode: true,
                watchSlidesProgress: true,
            });
            var swiper2 = new Swiper(".mySwiper2", {
                loop: true,
                spaceBetween: 10,
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                thumbs: {
                    swiper: swiper,
                },
            });
        });
    </script>
    @endsection
</x-DefaultLayout>