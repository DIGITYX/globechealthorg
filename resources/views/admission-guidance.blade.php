@include ('header')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        #admission-guidance .top-section {
            background-color: #F6A12C;
        }

        #admission-guidance .top-section h1 {
            font-size: 60px;
        }
    </style>
</head>

<body>
    <section id="admission-guidance">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">admission guidance</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE; position: relative;">
            <div class="p-5">
                <div class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h2 class="text-start fw-bold" style="color: #7A0202;">We guide our students like a family</h2>
                    <p class="fs-5 mt-4" style="color: #7A0202;">Are you confused for your higher education...? Build your career on “would class education” with the helping hands Brilliaant Career Solution. We are the leading education Consultancy who are guidance students in top private college and university in INDIA & ABROAD. Our admission guidance is differentiating in different forms. Counseling and admission guidance is defined as a planned and organized by the experienced counselors to assisting the students to understand the abilities and choose the right education career. Our Guidance is a group of planned and physiologically constructed for students that can solving problems for FEARS, CONFUSED, FRUSTRATION students. We are very transparent and discussed all important, miscellaneous information in terms of help the students to understand and know their abilities and choose the right course in right institute accordingly to their budget.</p>
                    <div class="d-flex justify-content-between align-items-center p-4 shadow" style="border: 1px solid #7A0202;">
                        <ol class="pe-2" style="padding-left: 20px; border-right: 2px dashed #7A0202;">
                            <li class="fs-5 mb-2" style="color: #7A0202;">To build the confidence level for decision making.</li>
                            <li class="fs-5 mb-2" style="color: #7A0202;">Students Personal Evaluation.</li>
                            <li class="fs-5 mb-2" style="color: #7A0202;">Personal Career goal and ambitious.</li>
                            <li class="fs-5 mb-2" style="color: #7A0202;">Exploring the best career opportunity.</li>
                            <li class="fs-5 mb-2" style="color: #7A0202;">Proper guidance on decision making in terms of selecting a particular college or university as per the course expectation within their budget.</li>
                            <li class="fs-5" style="color: #7A0202;">Process all important documents assisting to help application and secure admission in suitable college /university.</li>
                            <div class="d-flex mt-4">
                                <a href="" class="btn btn-outline-danger fs-5 px-3 py-2" style="border-radius: 0px;">Learn More</a>
                                <a href="" class="btn text-capitalize fs-5 px-3 py-2 ms-3" style="color: #7A0202;"><i class="fa-solid fa-pause me-3"></i>watch video</a>
                            </div>
                        </ol>
                        <img src="{{ asset('assets/images/guidance.jpg') }}" alt="guidance-img" style="height: 400px; margin-left: 15px;">
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-4 shadow mt-4" style="border: 1px solid #7A0202;">
                        <img src="{{ asset('assets/images/guidance-2.jpg') }}" alt="guidance-img" style="height: 300px; margin-right: 15px;">
                        <div class="ps-3" style="border-left: 2px dashed #7A0202;">
                            <p class="fs-5" style="color: #7A0202;">7. Guidance for admission to engineering, medical, paramedical, management, law courses for private colleges in India.</p>
                            <p class="fs-5" style="color: #7A0202;">8. We also have collaborated with various other colleges abroad for direct admission to students abroad without visiting any third-party agencies.</p>
                            <p class="fs-5" style="color: #7A0202;">9. We also provide admission to top private colleges and deemed universities through management quota In India.</p>
                            <div class="d-flex mt-4">
                                <a href="" class="btn btn-outline-danger fs-5 px-3 py-2" style="border-radius: 0px;">Learn More</a>
                                <a href="" class="btn text-capitalize fs-5 px-3 py-2 ms-3" style="color: #7A0202;"><i class="fa-solid fa-pause me-3"></i>watch video</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('components.img-slider')

    <script>
        $(document).ready(function() {

        });
    </script>
</body>

</html>




@include ('footer')