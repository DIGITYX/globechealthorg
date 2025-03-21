<x-DefaultLayout subheading="Our Vision Mission">
    <x-Navbar />
    <div id="our-vision-mision">
        <div class="container-fluid px-0" style="height: 100vh;">
            <div class="step-1 h-100 d-flex  justify-content-center align-items-center position-relative">
                <div>
                    <h1 class="fw-bold main-font text-center text-uppercase" style="font-size: 13vh; text-shadow: 2px 2px #7a02028a;">Our vision &<br> Mission</h1>
                    <nav aria-label="breadcrumb" class="d-flex justify-content-center align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">Home</a></li>
                            <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">About Us</a></li>
                            <li class="breadcrumb-item active fze fw-bold" aria-current="page">Mission & Vision</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="card position-absolute w-75 main-font border-0 shadow-sm py-3" style="left: 30vh; top: 90vh;background-color: #F9EFC8;">
        <div class="card-body main-font">
            <h1 class="text-center main-font fw-bold mb-2">Globe Allied Healthcare Skill Council</h1>
            <center>
                <p class="text-center w-75">Globe Allied Healthcare Skill Council (GAHSC) is a pioneering organization dedicated to enhancing healthcare skills and vocational training. Our mission is to bridge the gap between industry demand and skilled professionals by offering specialized courses in healthcare, paramedical sciences, and allied medical fields.</p>
            </center>
            <center>
                <button class="btn shadow-none border-0 fze" style="color: #E6B031;"><i class="fa-solid fa-angle-down"></i>
                </button>
            </center>
        </div>

    </div>
    <div class="row px-5 step-3" style="background-color: #F9EFC84d; padding-top: 15vh; padding-bottom: 8vh;">
        <div class="col-md-12 text-center main-font fw-bold fze-4 my-5">Our Mission & Vision</div>
        <div class="col-md-4 ps-lg-5">
            <div class="card main-font border-0 bg-transparent">
                <center>
                    <img src="https://img.freepik.com/free-vector/red-dart-arrow-hitting-target-center-dartboard_91128-1576.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid" class="card-img-top rounded-circle" alt="mission-vision-image">
                </center>
                <div class="card-body">
                    <h2 class="text-center fze-1 font-600">Our Mission</h2>
                    <p class="text-center fze font-500 main-font mission-vision-text">We strive to develop a skilled workforce equipped with practical knowledge and hands-on experience in various healthcare domains. Our programs focus on producing competent professionals ready to contribute effectively to hospitals, clinics, and healthcare institutions Lorem ipsum dolor, sit amet consectetur adipisicing elit.</p>
                    <center class="mt-2">
                        <button class="btn shadow-none border-0 main-font fze">Read More</button>
                    </center>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card main-font border-0 shadow-lg rounded" style="background-color: #F9EFC8;">
                <center>
                    <img src="https://img.freepik.com/free-vector/red-dart-arrow-hitting-target-center-dartboard_91128-1576.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid" class="card-img-top rounded-circle" alt="mission-vision-image">
                </center>
                <div class="card-body">
                    <h2 class="fze-1 text-center font-600">Our Goals</h2>
                    <p class="card-text fze text-center font-500 mission-vision-text">We strive to enhance global healthcare accessibility, promote preventive care, and support medical research. Our goal is to empower communities through education, innovation, and collaboration, ensuring quality healthcare for all. By fostering partnerships and leveraging technology, we aim to create a healthier, more sustainable future.</p>
                    <center class="mt-2">
                        <button class="btn shadow-none border-0 main-font fze">Read More</button>
                    </center>
                </div>
            </div>
        </div>
        <div class="col-md-4 pe-lg-5">
            <div class="card main-font border-0 bg-transparent">
                <center>
                    <img src="https://img.freepik.com/free-vector/red-dart-arrow-hitting-target-center-dartboard_91128-1576.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid" class="card-img-top rounded-circle" alt="mission-vision-image">
                </center>
                <div class="card-body">
                    <h2 class="fze-1 text-center font-600">Our Vision</h2>
                    <p class="fze text-center font-500 mission-vision-text">To become a globally recognized healthcare skill development council that provides high-quality training, fosters innovation, and supports employment opportunities in the healthcare sector.</p>
                    <center>
                        <button class="btn shadow-none border-0 main-font fze">Read More</button>
                    </center>
                </div>
            </div>
        </div>
    </div>
    @section('extracss')
    <style>
        #our-vision-mision .step-1 {
            background-image: url('https://img.freepik.com/free-photo/business-strategy-success-target-goals_1421-33.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid');
            background-repeat: no-repeat;
            background-size: cover;
        }

        .card-img-top {
            height: 15vh;
            width: 15vh;
            border-radius: 50%;
            mix-blend-mode: multiply;
        }

        /*Media Query*/
        @media (max-width: 600px) {
            #our-vision-mision .step-1 .text-uppercase {
                padding-top: 15vh !important;
                font-size: 6vh !important;
            }

            .position-absolute {
                position: relative !important;
                top: 0 !important;
                left: 0 !important;
            }

            .w-75 {
                width: 100% !important;
            }

            .col-md-12 {
                margin-top: -6rem !important;
                font-size: 3vh;
            }

        }
    </style>
    @endsection
    @section('extrajs')
    <script>
        $(document).ready(function() {
            let missionvision = $('.mission-vision-text').text().trim();
            let missionvision1 = missionvision.split(/\s+/);
            let wordCount = missionvision1.length;

            if (wordCount > 30) {
                let truncatedText = missionvision1.slice(0, 30).join(" ") + " ...";
                $('.mission-vision-text').text(truncatedText);
            } else {
                console.log(missionvision);
            }
        });
    </script>
    @endsection


    <x-Footer />
</x-DefaultLayout>