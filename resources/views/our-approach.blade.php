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
        }
    </style>
</head>

<body>
    <section id="about-us-page">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">our approach</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE; position: relative;">
            <div class="p-5">
                <div class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <div class="clearfix p-5 pb-0">
                        <img src="https://img.freepik.com/premium-photo/striving-result_780608-1219.jpg" class="col-md-6 float-md-end mb-3 ms-md-3 about-us-body-image shadow rounded">

                        <h2 class="text-capitalize fw-bold fs-1" style="color: #7A0202;">our approach</h2>
                        <p class="fs-5 mt-3" style="color: #7A0202;">We take into consideration the needs and expectations of the parents and the students. If you want to study India & abroad, we will provide you with the details of universities/colleges and their admission procedures. Starting from the costs of studying abroad to the details of the admission process, the examinations you must sit for, and how to prepare for those, we provide adequate help regarding everything. At Brilliaant Career Solution, one of the top educational consultants in India we emphasize the following:</p>
                        <p class="fs-5 mt-3" style="color: #7A0202;">Quality Counselling Free of Cost Our main objective is to provide the students as well as the parents with free counseling sessions based on their specific requirements, aspirations, expectations as well as budget. A student before finally deciding which career path to avail undergoes several rounds of confusion and dilemma. This is where our counseling becomes valuable. We channelize a student’s career choice by considering his/her educational background (how he/she has performed in the previous examinations), the aim and ambition in life, the interests, and the financial power. Accordingly, we advise the student which course would be the best, the countries where he/she could avail and the best medical universities of those countries. Please note: We provide our counseling sessions without any cost.</p>
                    </div>

                    <div class="p-5 pt-3">
                        <div class="d-flex justify-content-evenly align-items-center px-4 py-3" style="border: 2px solid #7A0202;">
                            <div class="card" style="width: 50%; background-color: transparent; border: none; border-right: 2px dashed #7A0202; border-radius: 0px;">
                                <div class="card-body">
                                    <h5 class="card-title text-start mb-2" style="color: #7A0202;"><u class="fst-italic fw-bold fs-4">Genuine Approach</u></h5>
                                    <p class="card-text" style="color: #7A0202; font-weight: 500;">We are genuinely interested in the success of the students as their success is equivalent to that of ours. With that in mind, we help them choose the university in accordance with their needs and expectations of a successful career. We understand that a student approaches our help for a particular purpose. After considering the requirements, we offer a list of suitable India & abroad medical, engineering, management universities, the positive impacts on his/her career, and the future possibilities.</p>
                                </div>
                            </div>
                            <div class="card" style="width: 50%; background-color: transparent; border: none; border-radius: 0px;">
                                <div class="card-body">
                                    <h5 class="card-title text-start mb-2" style="color: #7A0202;"><u class="fst-italic fw-bold fs-4">Transparency</u></h5>
                                    <p class="card-text text-start" style="color: #7A0202; font-weight: 500;">Honesty is the best policy and we are a true believer in this ideology. We maintain transparency throughout the admission procedure and let the students know all about how their admission will take place in the recognized universities around the globe. Hence, we provide only true information about the dates of application, submission, admission, costs, and whatever else may be required from time to time.</p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-evenly align-items-center px-4 py-3 mt-3" style="border: 2px solid #7A0202;">
                            <div class="card" style="width: 50%; background-color: transparent; border: none; border-right: 2px dashed #7A0202; border-radius: 0px;">
                                <div class="card-body">
                                    <h5 class="card-title text-start mb-2" style="color: #7A0202;"><u class="fst-italic fw-bold fs-4">Clear Communication</u></h5>
                                    <p class="card-text text-start" style="color: #7A0202; font-weight: 500;">The key to success is clear communication and it becomes more important when a business is conducted. We know we are not magicians. And, we let all our clients know that as well. We know what we can deliver and how fast we can do it. We are conscious of the fact that when clients approach us, they expect true and clear communication from our end, that will lead them to their goal. So, we make everything clear at the beginning of our conversations with our patrons. You can expect clear communication from us in any respect, right from the beginning till you get admission to your choicest university.</p>
                                </div>
                            </div>
                            <div class="card" style="width: 50%; background-color: transparent; border: none;">
                                <div class="card-body">
                                    <h5 class="card-title text-start mb-2" style="color: #7A0202;"><u class="fst-italic fw-bold fs-4">Best Guidance</u></h5>
                                    <p class="card-text text-start" style="color: #7A0202; font-weight: 500;">So far, we have been providing expert advice and step-by-step guidelines to students from all types of backgrounds. We hold a high reputation in terms of commitment and deliveries. So, it will not be an exaggeration to say that we use the best resources and the best staff for providing outstanding guidance. We pride ourselves on employing qualified professionals who provide expert guidance with respect to the best countries and its best universities that offer first-class education, quality teaching, useful practical training and internships, eligibility, qualifying marks in the exams of your choicest university, and many more.</p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex mt-4">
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