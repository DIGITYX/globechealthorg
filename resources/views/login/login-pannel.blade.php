<x-DefaultLayout subheading="Login Pannel">
    @section('extracss')
    <style>
        #main {
            height: 100vh;
            background-color: #F9EFC8;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #main .web-logo {
            height: 20vh;
        }
    </style>
    @endsection
    <main id="main">
        <div class="container-fluid p-5">
            <div class="card border-0 bg-transparent">
                <div class="card-body">
                    <div class="row mb-5 px-5">
                        <div class="col-md-12 mb-5">
                            <div class="card border-0 bg-transparent">
                                <div class="card-body">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <img src="{{ asset('assets/images/logo.png') }}" alt="web-logo" class="web-logo">
                                    </div>
                                    <h2 class="main-font fw-bold text-capitalize fze-4 text-center mb-2">globe allied healthcare skill council</h2>
                                    <h5 class="main-font fw-bold text-capitalize fze-3 text-center">welcome to login panel</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col pe-3">
                            <div class="card border-0 shadow-sm" style="background-color: #fbd13a8f;">
                                <img src="..." class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title text-capitalize fze-1 fw-bold text-center main-font">admin login</h5>
                                    <a href="#" class="btn btn-primary">Go somewhere</a>
                                </div>
                            </div>
                        </div>
                        <div class="col px-3">
                            <div class="card border-0 shadow-sm" style="background-color: #fbd13a8f;">
                                <img src="..." class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title text-capitalize fze-1 fw-bold text-center main-font">employee login</h5>
                                    <a href="#" class="btn btn-primary">Go somewhere</a>
                                </div>
                            </div>
                        </div>
                        <div class="col px-3">
                            <div class="card border-0 shadow-sm" style="background-color: #fbd13a8f;">
                                <img src="..." class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title text-capitalize fze-1 fw-bold text-center main-font">center login</h5>
                                    <a href="#" class="btn btn-primary">Go somewhere</a>
                                </div>
                            </div>
                        </div>
                        <div class="col px-3">
                            <div class="card border-0 shadow-sm" style="background-color: #fbd13a8f;">
                                <img src="..." class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title text-capitalize fze-1 fw-bold text-center main-font">student login</h5>
                                    <a href="#" class="btn btn-primary">Go somewhere</a>
                                </div>
                            </div>
                        </div>
                        <div class="col ps-3">
                            <div class="card border-0 shadow-sm" style="background-color: #fbd13a8f;">
                                <img src="..." class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title text-capitalize fze-1 fw-bold text-center main-font">member login</h5>
                                    <a href="#" class="btn btn-primary">Go somewhere</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-DefaultLayout>