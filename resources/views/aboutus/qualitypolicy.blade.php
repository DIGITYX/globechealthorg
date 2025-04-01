<x-DefaultLayout subheading="Our Facilities">
    <x-Navbar />
    {{--Our QualityPolicy Start--}}
    <main id="quality-policy">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center h-100">
            <div>
                <h1 style="text-shadow:2px 2px  #7a02028a; font-size: 10vh;" class="fw-bold text-uppercase text-center main-font">Quality Policy</h1>
                <nav aria-label="breadcrumb" class="d-flex justify-content-center align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">Home</a></li>
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">About Us</a></li>
                        <li class="breadcrumb-item active fze fw-bold" aria-current="page">Quality Policy</li>
                    </ol>
                </nav>
            </div>
        </div>
    </main>
    {{--Our QualityPolicy End--}}

    {{--Our QualityPolicy Info Start--}}
    <section id="quality-policy-info">
        <div class="container-fluid">
            <div class="row m-5 align-items-center">
                <div class="col-md-6">
                    <img src="https://img.freepik.com/free-photo/standard-quality-control-collage_23-2149631009.jpg?t=st=1743505299~exp=1743508899~hmac=4e72ae65a2167ce30e6035c55ae731807650bf3aebba28d23b5d976b0ff4d900&w=900" alt="" class="single-img px-3">
                </div>
                <div class="col-md-6 px-3">
                    <h1 class="main-font fw-bold text-uppercase fze-4 pb-3">Quality Policy of Globe Allied Healthcare Skill Council</h1>
                    <p class="main-font  fze pb-3">At Globe Allied Healthcare Skill Council (GAHSC), we are committed to providing high-quality skill development programs in the healthcare sector to enhance employability and professional growth. Our quality policy is centered around excellence, continuous improvement, and industry-relevant training to ensure that our students meet the highest standards of healthcare practice.</p>
                    <button class="btn rounded-pill web-btn-3 fze fw-bold text-capitalize">view more</button>
                </div>
            </div>
        </div>
    </section>
    {{--Our QualityPolicy Info End--}}

    {{--Our QualityPolicy product Start--}}
    <section id="quality-policy-product" style="background-color:#7a02028a;">
        <div class="container-fluid">
            <div class="row p-3 align-items-center">
                <div class="col-md-4">
                    <div class="card border-0" style="background-color: #fff;">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center">
                                <img src="https://img.freepik.com/free-photo/standard-quality-control-collage-concept_23-2149595838.jpg?t=st=1743505098~exp=1743508698~hmac=708b4abe435b6397ffb4937f8e9f1fd0a417fec28ab5570a171755b839cb1989&w=996" alt="" class="three-img rounded-circle">
                            </div>
                            <h1 class="main-font fw-bold text-center fze-1 pb-3">Industry & Regulatory Compliance</h1>
                            <p class="main-font fze pb-3">Align our courses with national and international healthcare standards.Follow guidelines set by healthcare regulatory authorities and skill development councils.Ensure that certifications offered are recognized and valued by employers.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0" style="background-color: #fff;">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center">
                                <img src="https://img.freepik.com/free-photo/front-view-business-man-looking-charts_23-2148763828.jpg?t=st=1743505273~exp=1743508873~hmac=9455fbae601ec67c37abe9a59fa474dbd870115f6422f584460129f37d9c30f5&w=996" alt="" class="three-img rounded-circle">
                            </div>
                            <h1 class="main-font fw-bold text-uppercase fze-1 pb-3 text-center">Experienced Faculty & Trainers</h1>
                            <p class="main-font fze pb-3">Engage highly qualified healthcare professionals as trainers.
                                Provide ongoing faculty development programs to keep up with emerging healthcare trends.Maintain a faculty-student ratio that allows personalized attention and mentorship.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0" style="background-color: #fff;">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center">
                                <img src="https://img.freepik.com/free-photo/standard-quality-control-collage_23-2149631009.jpg?t=st=1743505299~exp=1743508899~hmac=4e72ae65a2167ce30e6035c55ae731807650bf3aebba28d23b5d976b0ff4d900&w=900" alt="" class="three-img rounded-circle">
                            </div>
                            <h1 class="main-font fw-bold text-uppercase fze-1 pb-3 text-center">Infrastructure & Learning Environment</h1>
                            <p class="main-font fze pb-3">Develop state-of-the-art training facilities, laboratories, and simulated healthcare environments.Provide hands-on training with real-world equipment and scenarios.Ensure a safe, ethical, and inclusive learning atmosphere for all students.Continuous Improvement & Feedback System.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--Our QualityPolicy product End--}}


    {{--Our Facilities QualityPolicy  CSS Start--}}
    <style>
        #quality-policy {
            height: 100vh;
        }

        #quality-policy .container-fluid {
            background-image: url("https://img.freepik.com/free-photo/front-view-business-man-looking-charts_23-2148763828.jpg?t=st=1743505273~exp=1743508873~hmac=9455fbae601ec67c37abe9a59fa474dbd870115f6422f584460129f37d9c30f5&w=996");
            background-size: cover;
            background-repeat: no-repeat;
        }

        #quality-policy-info .single-img {
            width: 100%;
            height: 40vh;
        }
        #quality-policy-product .three-img {
            width: 15vh;
            height: 15vh;
            object-fit: fill;
        }
    </style>
    {{--Our Facilities QualityPolicy  CSS END--}}


    <x-Footer />
</x-DefaultLayout>