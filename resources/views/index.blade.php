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
                            <div class="card border-0 shadow" style="background-color: #fbd13a;">
                                <div class="card-body d-flex justify-content-center align-items-center">
                                    <div>
                                        <div>
                                            <p class="py-2 px-3 rounded-circle shadow text-center fze-1 main-font" style="border: 1px solid #7a020236;"><i class="fa-solid fa-book-open-reader"></i></p>
                                        </div>
                                        <h3 class="text-center fze-4 text-capitalize mt-3 mb-2 main-font">courses</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col me-4">
                            <div class="card border-0 shadow" style="background-color: #fbd13a;">
                                <div class="card-body d-flex justify-content-center align-items-center">
                                    <p class="py-2 px-3 rounded-circle shadow text-center fze-1 main-font" style="border: 1px solid #7a020236;"><i class="fa-solid fa-graduation-cap"></i></p>
                                </div>
                            </div>
                        </div>
                        <div class="col me-4">
                            <div class="card border-0 shadow" style="background-color: #fbd13a;">
                                <div class="card-body d-flex justify-content-center align-items-center">
                                    <p class="py-2 px-3 rounded-circle shadow text-center fze-1 main-font" style="border: 1px solid #7a020236;"><i class="fa-solid fa-street-view"></i></p>
                                </div>
                            </div>
                        </div>
                        <div class="col me-4">
                            <div class="card border-0 shadow" style="background-color: #fbd13a;">
                                <div class="card-body d-flex justify-content-center align-items-center">
                                    <p class="py-2 px-3 rounded-circle shadow text-center fze-1 main-font" style="border: 1px solid #7a020236;"><i class="fa-solid fa-user-group"></i></p>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 shadow" style="background-color: #fbd13a;">
                                <div class="card-body d-flex justify-content-center align-items-center">
                                    <p class="py-2 px-3 rounded-circle shadow text-center fze-1 main-font" style="border: 1px solid #7a020236;"><i class="fa-solid fa-school-circle-check"></i></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--welcome section--}}

</x-DefaultLayout>