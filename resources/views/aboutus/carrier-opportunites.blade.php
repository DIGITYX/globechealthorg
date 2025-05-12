<x-DefaultLayout subheading="Accreditations and Affiliations">
    <x-Navbar />
    {{--Career Opportunites Start--}}
    <main id="social-responsibility">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center">
            <div style="padding-top: 10vh;">
                <h1 class="main-font fw-bold text-uppercase" style="text-shadow: 2px 2px  #7a02028a; font-size: 9vh;">Career Opportunites
                </h1>
                <nav aria-label="breadcrumb" class="d-flex justify-content-center align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">Home</a></li>
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">About Us</a></li>
                        <li class="breadcrumb-item fze fw-bold main-font" aria-current="page">Career Opportunites</li>
                    </ol>
                </nav>
            </div>
        </div>
    </main>
    {{--Career Opportunites info Start--}}
    <section id="career-info">
        <div class="container-fluid">
            <div class="row p-5">
                <div class="col-md-6 p-5">
                    <div class="card border border-1 border-top-0 border-start-0 border-end-0 mb-2" style="border-color: #7a0202 !important;">
                        <div class="card-body">
                            <p class="p-2 main-font fw-bold">Lorem ipsum</p>
                            <h2 class="main-font py-2" style="font-weight: 500;">Lorem ipsum dolor sit amet.</h2>
                            <p class="main-font py-2" style="font-weight: 500;">Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet accusamus, rem eligendi esse nulla animi?
                            </p>
                        </div>
                    </div>
                    <div class="card mb-2 border border-1 border-top-0 border-start-0 border-end-0">
                        <div class="card-body">
                            <p class="p-2 main-font fw-bold">Lorem ipsum</p>
                            <h2 class="main-font py-2" style="font-weight: 500;">Lorem ipsum dolor sit amet.</h2>
                            <p class="main-font py-2" style="font-weight: 500;">Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet accusamus, rem eligendi esse nulla animi?
                            </p>
                        </div>
                    </div>
                    <div class="card border border-1 border-top-0 border-start-0 border-end-0">
                        <div class="card-body">
                            <p class="p-2 main-font fw-bold">Lorem ipsum</p>
                            <h2 class="main-font py-2" style="font-weight: 500;">Lorem ipsum dolor sit amet.</h2>
                            <p class="main-font py-2" style="font-weight: 500;">Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet accusamus, rem eligendi esse nulla animi?
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 p-5">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-0">
                            <img src="https://img.freepik.com/free-photo/group-six-indian-businessman-suits-posed-outdoor-winter-day-europe-looking-laptop_627829-13345.jpg?t=st=1747049360~exp=1747052960~hmac=cea335e1126ac51b62e93fa1144f69f3a9e8b42e856537dd739bfc168ec8ac78&w=996" alt="img" class="img-1">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--Career Opportunites last part --}}
    <section id="career-lastpart">
        <div class="container-fluid">
            <div class="position-relative d-flex">
                <img src="" alt="">
            </div>
        </div>
    </section>

    @section('extracss')
    <style>
        /*Accreditations and Affiliations Start Css*/
        #social-responsibility {
            height: 100vh;
        }

        #social-responsibility .container-fluid {
            background-image: url("https://img.freepik.com/free-photo/rear-view-businessman-talking-phone-top-building_53876-94582.jpg?t=st=1747045610~exp=1747049210~hmac=b472de17c1d15c2b4574fb5b315c78ac170ad3c747235731dfe4d621357b2764&w=996");
            background-size: cover;
            background-position: top;
            background-repeat: no-repeat;
        }

        .img-1 {
            width: 100%;
            height: 60vh;
            object-fit: cover;
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>