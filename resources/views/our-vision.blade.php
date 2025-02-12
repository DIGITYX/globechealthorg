@include ('header')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        #about-us-page .top-section {
            background-color: #F6A12C;
        }

        #about-us-page .top-section h1 {
            font-size: 60px;
        }

        #about-us-page .about-us-body-image {
            height: 460px;
            width: 100%;
        }
    </style>
</head>

<body>
    <section id="about-us-page">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">our vission</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE;">
            <div class="p-5">
                <div class="row p-5 shadow" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <div class="col-md-5">
                        <img src="https://img.freepik.com/free-photo/researcher-spinning-globe-round-screen_53876-95815.jpg" alt="about-us-body-image" class="about-us-body-image shadow rounded">
                    </div>
                    <div class="col-md-7">
                        <h2 class="text-capitalize fw-bold" style="color: #7A0202;">our vission</h2>
                        <p class="fs-5 mt-3" style="color: #7A0202;">We are well optimistic towards a better India where every student can pursue their desired courses from their dream Institutions. We also assist the students and guardians for Education Loan / Student Credit Card if needed from recognized banks. We dream of a better India! Incredible India!</p>
                        <p class="fs-5 mt-3" style="color: #7A0202;">Our vision is to create a world that is aware of the importance of higher education and take it as the means to shape a better future. To achieve this aim, we-Empower students and their parents explaining them the significance of higher education.
                            Provide quality services enabling them to pursue higher education in recognized universities India & abroad.
                            Promote high-quality education programs that can provide the students with the scope to enhance their career.
                            Instill confidence in the minds of the students regarding their abilities and potential to create a better tomorrow.
                            Provide a strong platform for the exchange of ideas, concepts, and knowledge across national boundaries.
                            Enable the universities to train and mentor talents from all over the world.</p>
                        <div class="d-flex">
                            <a href="" class="btn btn-outline-danger fs-5 px-3 py-2" style="border-radius: 0px;">Learn More</a>
                            <a href="" class="btn text-capitalize fs-5 px-3 py-2 ms-3" style="color: #7A0202;"><i class="fa-solid fa-pause me-3"></i>watch video</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('components.img-slider')
</body>

</html>




@include ('footer')