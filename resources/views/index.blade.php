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
            background-color: #1B6F1B;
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
        <div class="container-fluid py-5">
            <div class="card border-0 bg-transparent">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    This is some text within a card body.
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    This is some text within a card body.
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    This is some text within a card body.
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    This is some text within a card body.
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    This is some text within a card body.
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