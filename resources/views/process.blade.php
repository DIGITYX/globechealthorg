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
            height: 580px;
            border-radius: 5%;
        }
    </style>
</head>

<body>
    <section id="about-us-page">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">our process</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE;">
            <div class="p-5">
                <div class="p-5 shadow" style="border: 2px solid #7A0202; background-color: #F9F5EF;">
                    <h2 class="text-start fw-bold" style="color: #7A0202;">Our Process</h2>
                    <p style="color: #7A0202;" class="fs-5 w-75">We undertake all the procedures starting from counselling till Registration. Even after the completion of the process our students can always communicate with us regarding any problem they face during the pursuing of the course.</p>
                    <div class="d-flex justify-content-between mt-5 align-items-center p-5 shadow" style="border: 2px solid #7A0202; background-color: #ff940014;">
                        <div style="border-right: 2px dashed #7A0202; width: 45%;">
                            <ol class="p-0">
                                <li class="fs-5 mb-3 fw-bold" style="color: #7A0202; list-style: none;">Free Career Counselling</li>
                                <li class="fs-5 mb-3 fw-bold" style="color: #7A0202; list-style: none;">Campus Visit</li>
                                <li class="fs-5 mb-3 fw-bold" style="color: #7A0202; list-style: none;">Profiling</li>
                                <li class="fs-5 mb-3 fw-bold" style="color: #7A0202; list-style: none;">Enrollment Process</li>
                                <li class="fs-5 mb-3 fw-bold" style="color: #7A0202; list-style: none;">Country/University/Course Selection</li>
                                <li class="fs-5 mb-3 fw-bold" style="color: #7A0202; list-style: none;">Documentation</li>
                                <li class="fs-5 mb-3 fw-bold" style="color: #7A0202; list-style: none;">Application Review and Submission</li>
                                <li class="fs-5 mb-3 fw-bold" style="color: #7A0202; list-style: none;">Visa Counselling</li>
                                <li class="fs-5 mb-3 fw-bold" style="color: #7A0202; list-style: none;">Cloud Counselling</li>
                                <li class="fs-5 mb-3 fw-bold" style="color: #7A0202; list-style: none;">Travel Assistance</li>
                                <li class="fs-5 mb-3 fw-bold" style="color: #7A0202; list-style: none;">Post-Arrival Services</li>
                                <li class="fs-5 mb-3 fw-bold" style="color: #7A0202; list-style: none;">Education Bank Loan Assistance</li>
                                <li class="fs-5 fw-bold" style="color: #7A0202; list-style: none;">Student Credit Card Assistance</li>
                            </ol>
                            <div class="d-flex mt-4">
                                <a href="" class="btn btn-outline-danger fs-5 px-3 py-2" style="border-radius: 0px;">Learn More</a>
                                <a href="" class="btn text-capitalize fs-5 px-3 py-2 ms-3" style="color: #7A0202;"><i class="fa-solid fa-pause me-3"></i>watch video</a>
                            </div>
                        </div>
                        <div>
                            <img src="https://img.freepik.com/premium-photo/glowing-light-bulb-connected-blue-red-gear-wheels-red-background-business-strategy-management-solution-human-research-connection-teamwork-creative-idea-concepts_36367-8108.jpg" alt="" class="about-us-body-image shadow p-3" style="border: 2px solid #7A0202;">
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