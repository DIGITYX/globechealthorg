<x-DefaultLayout>
    <x-Navbar />
    @section('extracss')
    <style>
        #main-content {
            height: 100vh;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        /* welcome start */
        #welcome {
            background-color: #F9EFC8;
        }

        #social {
            background-color: #F9EFC8;
        }

        /* welcome end */
    </style>
    @endsection
    {{--main content start--}}
    <main id="main-content">
        <div class="card position-absolute top-0 start-0 w-100 h-100 border-0">
            <div class="card-body p-0">
                <video autoplay muted loop id="main-video" class="w-100">
                    <source src="{{ asset('assets/images/main-back.mp4') }}" type="video/mp4">
                </video>
            </div>
        </div>
        <div class="container-fluid p-5">

        </div>
    </main>
    {{--main content end--}}

    {{--welcome section--}}
    <section id="welcome">
        <div class="container-fluid p-5">
            <div class="card border-0 bg-transparent">
                <div class="card-body">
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
    {{--welcome section--}}

    {{--social section--}}
    <section id="social">
        <div class="container-fluid p-5">
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 bg-transparent">
                        <div class="card-body">
                            
                        </div>
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>
        </div>
    </section>
    {{--social section--}}
    <x-Footer />
</x-DefaultLayout>