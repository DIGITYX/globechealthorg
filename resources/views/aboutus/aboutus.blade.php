<x-DefaultLayout>
    <x-Navbar />
    <sectionn id="aboutus">
        <div class="container-fluid px-0" style="height: 100vh;">
            <div class="step-1 d-flex justify-content-center align-items-center">
                <h1 style="color: #1b6f1b; font-size: 120px;" class="fw-bold">ABOUT</h1>
            </div>
            @foreach($headline as $line)
            <div style="height: 8%; background-color: #1b6f1b; color: white;" class="d-flex justify-content-center align-items-center">
                <h2 class="fw-bold text-uppercase fze-4">{{ $line->landing_headline }}</h2>
            </div>
            @endforeach
        </div>
        <div class="row py-5 px-2 align-items-center" style="background-color: #f9f0c9b0;">
            <div class="col-md-4 d-flex">
                <div class="pe-2">
                    <img class="ab-style-2" src="{{ asset('assets/images/about-img-1.jpg') }}" alt="img2">
                    <div class="d-flex justify-content-center align-items-center mt-2">
                        <img class="ab-style-1" src="{{ asset('assets/images/about-img-2.jpg') }}" alt="img3">
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-center align-items-center mb-2">
                        <img class="ab-style-1" src="{{ asset('assets/images/about-img-3.jpg') }}" alt="img4">
                    </div>
                    <img class="ab-style-3" src="{{ asset('assets/images/about-img-4.jpg') }}" alt="img1">
                </div>
            </div>
            <div class="col-md-8 ps-5">
                <h1 class="main-font fw-bold text-capitalize mb-4" style="font-size: 5vh;">About Us- Globe Allied Healthcare Skill Council</h1>
                <p class="main-font fw-bold fze-2">Globe Allied Healthcare Skill Council(GAHSC) is a pioneering<br>
                    organiation dedicated to the development of healthcare professionals<br>
                    through innovative training and skill development programs. Our mission<br>
                    is to empower healthcare professionals with the skills and knowledge <br>
                    required to deliver high-quality patient care<br>
                </p>
            </div>
        </div>
        <div class="my-2" style="background-color: #f9f0c9b0;">
            <div style="height: 50px; background-color: #FEBCBD;"></div>
        </div>
        <div class="row align-items-center" style="background-color: #f9f0c9b0;">
            <div class="col-md-6 overflow-hidden">
                <img style="width: 100%; height:80vh; object-fit: cover;" src="{{ asset('assets/images/about-img-5.jpg') }}" alt="">
            </div>
            <div class=" col-md-6 main-font">
                <h1 style="font-size:55px; margin-bottom: 144px;" class="fw-bold ms-4">Our Mission</h1>
                <p class="ms-3 text-center fw-bold p-3" style="background-color: #FEBCBD; height: 20vh; width: 50vh; border-radius: 0px 80px 80px 80px; font-size: 15px;">Lorem ipsum dolor sit amet, consectetur<br>
                    adipisicing elit. Aliquid tenetur repudiandae incidunt<br>
                    error adipisci earum quia ratione ducimus, id dignissimos?
                </p>
            </div>
        </div>
        <div class="row align-items-center" style="background-color: #f9f0c9b0;">
            <div class=" col-md-6 main-font">
                <h1 style="font-size:55px; margin-bottom: 144px;" class="fw-bold ms-4">Our Mission</h1>
                <p class="text-center fw-bold p-3" style="background-color: #FEBCBD; height: 20vh; width: 50vh; border-radius: 0px 80px 80px 80px; font-size: 15px;">Lorem ipsum dolor sit amet, consectetur<br>
                    adipisicing elit. Aliquid tenetur repudiandae incidunt<br>
                    error adipisci earum quia ratione ducimus, id dignissimos?
                </p>
            </div>
            <div class="col-md-6 overflow-hidden">
                <img style="width: 95%; height:50vh; object-fit: cover;" src="{{ asset('assets/images/img-6.jpg') }}" alt="">
            </div>
        </div>
        <div class="row main-font">
            <div class="col-md-12">
                <h1 class="text-center fw-bold" style="border-bottom: 8px solid #1B6F1A; font-size: 55px; ">Why choose us</h1>
            </div>
            <div class="col-md-8" style="background-color: #FCE789; margin-top: 25px;">
                <h1>Insdustry-Oriented-Training<i class="fa-solid fa-circle-chevron-down"></i></h1>
                <p>Curriculam aligned with insdustry standards.</p>
            </div>
            <div class="col-md-4"></div>
            <div class="col-md-4"></div>
            <div class="col-md-8" style="background-color: #FCE789; margin-top: 25px">
                <h1><i class="fa-solid fa-circle-chevron-down"></i>Pratical Exposure</h1>
                <p>Hands-on Training i well equipped labs and hospital</p>
            </div>
            <div class="col-md-8" style="background-color: #FCE789; margin-top: 25px">
                <h1><i class="fa-solid fa-circle-chevron-down"></i>Expert Faculty</h1>
                <p>Experienced proffesinal with industry experience</p>
            </div>
            <div class="col-md-4"></div>
            <div class="col-md-8"></div>
            <div class="col-md-4" style="background-color: #FCE789; margin-top: 25px">
                <h1>Recognized <i class="fa-solid fa-circle-check"></i></h1>
                <p>Enhencing employability and career prospects</p>
            </div>
            <div class="col-md-8" style="background-color: #FCE789; margin-top: 25px">
                <h1>Placement Support<i class="fa-solid fa-circle-check"></i></h1>
                <p>Guidence for opportunites in industry</p>
            </div>
            <div class="col-md-4" style="background-color: #FCE789; margin-top: 25px;"></div>
        </div>
        <div>
            <h1 class="main-font text-center" style="border-bottom: 8px solid #1B6F1A; font-size: 55px;">Our Courses</h1>
        </div>
        </section>
        @section('extrajscdns')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js" integrity="sha512-HGOnQO9+SP1V92SrtZfjqxxtLmVzqZpjFFekvzZVWoiASSQgSr4cw9Kqd2+l8Llp4Gm0G8GIFJ4ddwZilcdb8A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        @endsection
        @section('extracss')
        <style>
            #aboutus .step-1 {
                background-image: url(" {{ asset('assets/images/step1.jpg') }}");
                background-repeat: no-repeat;
                background-size: cover;
                height: 92%;
            }

            #aboutus .ab-style-1 {
                height: 25vh;
                width: 25vh;
                border-radius: 50%;
            }

            #aboutus .ab-style-2 {
                height: 35vh;
                width: 35vh;
                border-radius: 90px 90px 0px 90px;
            }

            #aboutus .ab-style-3 {
                height: 35vh;
                width: 35vh;
                border-radius: 0px 90px 90px 90px;
            }
        </style>
        @endsection
        <x-Footer />
</x-DefaultLayout>