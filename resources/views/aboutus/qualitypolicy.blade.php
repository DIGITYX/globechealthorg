<x-DefaultLayout subheading="Our Facilities">
    <x-Navbar />
    {{--Our Facilities QualityPolicy Start--}}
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
    {{--Our Facilities QualityPolicy End--}}

    {{--Our Facilities QualityPolicy Start--}}
    <section id="quality-policy-info">
        <div class="container-fluid">
            <div class="row m-5">
                <div class="col-md-6 ms-5">
                    <img src="https://img.freepik.com/free-photo/person-holding-frame-with-open-nature-landscape-concept_23-2150063220.jpg?t=st=1743500191~exp=1743503791~hmac=415d690dedc67f1a5a9a9fa985f912b366c3d5a8deb8d64506dd0ce6a777eb94&w=740" alt="" class="single-img">
                </div>
                <div class="col-md-6 ms-5">
                    <h1 class="main-font fw-bold text-uppercase text-center fze-4 pb-3">Quality Policy of Globe Allied Healthcare Skill Council</h1>
                    <p class="main-font text-center fze pb-3">At Globe Allied Healthcare Skill Council (GAHSC), we are committed to providing high-quality skill development programs in the healthcare sector to enhance employability and professional growth. Our quality policy is centered around excellence, continuous improvement, and industry-relevant training to ensure that our students meet the highest standards of healthcare practice.</p>
                    <button class="btn rounded-pill web-btn-3 fze fw-bold text-capitalize">view more</button>
                </div>
            </div>
        </div>
    </section>
    {{--Our Facilities QualityPolicy Start--}}


    {{--Our Facilities QualityPolicy  CSS Start--}}
    <style>
        #quality-policy {
            height: 100vh;
        }

        #quality-policy .container-fluid {
            background-image: url("https://img.freepik.com/premium-photo/person-holding-small-glass-sphere-with-mountains-background_910054-75353.jpg?w=1380");
            background-size: cover;
            background-repeat: no-repeat;
        }
        #quality-policy-info .single-img{
            width: 50%;
            height: 30vh;
        }
    </style>
    {{--Our Facilities QualityPolicy  CSS END--}}


    <x-Footer />
</x-DefaultLayout>