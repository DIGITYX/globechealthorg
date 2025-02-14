<x-DefaultLayout>
    <x-Navbar />
    @section('extracsscdns')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css" integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" integrity="sha512-yHknP1/AwR+yx26cB1y0cjvQUMvEa2PFzt1c9LlS4pRQ5NOTZFWbhBig+X9G9eYW/8m0/4OXNx8pxJ6z57x0dw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
    </style>
    @endsection
    {{--main content start--}}
    <main id="main-content">
        <div class="container-fluid px-5 pb-5 h-100 w-100">
            <div id="carouselExampleFade" class="carousel slide carousel-fade h-100 w-100" data-bs-ride="carousel">
                <div class="carousel-inner h-100 w-100">
                    <div class="carousel-item active h-100 w-100">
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
                    <div class="carousel-item h-100 w-100">
                        <div class="card border-0 bg-transparent">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h1 class="main-font fze-5 text-capitalize font-500">explore our paramedical courses for a fulfilling <span class="third-font fw-bold font-s-2">paramedical career</span></h1>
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
                    <div class="carousel-item h-100 w-100">
                        <div class="card border-0 bg-transparent">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h1 class="main-font fze-5 text-capitalize font-500">explore our paramedical courses for a fulfilling <span class="third-font fw-bold font-s-2">DMLT career</span></h1>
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
    <x-Footer />
    @section('extrajscdns')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js" integrity="sha512-HGOnQO9+SP1V92SrtZfjqxxtLmVzqZpjFFekvzZVWoiASSQgSr4cw9Kqd2+l8Llp4Gm0G8GIFJ4ddwZilcdb8A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @endsection
    @section('extrajs')
    <script>
        $(document).ready(function() {
            const myCarouselElement = document.querySelector('#carouselExampleFade')

            const carousel = new bootstrap.Carousel(myCarouselElement, {
                interval: 2000,
                touch: false
            })
        });
    </script>
    @endsection
</x-DefaultLayout>