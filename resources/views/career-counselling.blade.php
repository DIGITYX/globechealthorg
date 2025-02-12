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

        #accordian .ui-accordion-header .ui-icon {
            position: absolute;
            right: 10px;
            top: 60%;
            transform: translateY(-50%);
        }

        #accordian .ui-accordion-header {
            position: relative;
            padding-right: 30px;
        }
    </style>
</head>

<body>
    <section id="about-us-page">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">career counselling</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE; position: relative;">
            <div class="p-5">
                <div class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h2 class="text-start fw-bold" style="color: #7A0202;">Career counselling</h2>
                    <p class="fs-5 mt-3" style="color: #7A0202;">Your choices determine your success. We can help you make those choices without worrying about your budget. We will use our reliable network to give you the career you want sans breaking your banks.

                        Opportunities are many but choices should be specific. You can opt for only one path and that must be the path leading to your dreams. Otherwise, the whole thing can go to waste.

                        No worries, at Brilliaant Career Solution, we are quite adept at determining your prospective career by looking into your background, interests, and budget. If you want to study abroad, we can help you choose the right course in the best university within your limits.

                        Yes, you must make that final choice, but no, you do not have to choose by yourself. We are here to help you all the time.

                        It is our main objective to see that you get the best education in a reputed university in India & Abroad. We also provide overseas admission counseling services in India. Our extensive network of colleges and universities outside India can help us get you authentic information regarding the courses, examinations, hostel fees, neighboring regions, transport etc. In short, through our study abroad career counseling in India, we will give you a clear idea about how your life is going to be once your name is enrolled on the university’s list of students.
                    </p>
                    <h2 class="text-start fw-bold mt-5 text-capitalize" style="color: #7A0202;">frequently asked questions</h2>
                    <div id="accordian" class="mt-4">
                        <h4 class="text-start fs-4" style="color: #7A0202; background-color: #ca00001a; border-color: transparent;">According to Brilliaant Career Solution, how can education help individuals face life's challenges?</h4>
                        <div style="background-color: #7a02020a;">
                            <p class="text-start fs-5" style="color: #7A0202;">At Brilliaant Career Solution, we hold that it is important for the parents and students to understand what significance higher education holds in this century. In India, both girls and boys experience great pressure from their parents regarding jobs (for boys) and marriage (for girls). Sometimes, they must sacrifice their dreams of studying further to meet the expectations of their parents. Therefore, we also counsel the parents at Brilliaant Career Solution and give them another reason to consider their child’s education. Education is the only thing that will stand by them in moments of great loss and help them face life like a brave heart despite all adversities.
                            </p>
                        </div>
                        <h4 class="text-start fs-4" style="color: #7A0202; background-color: #ca00001a; border-color: transparent;">How does Brilliaant Career Solution assist students who want to study MBBS abroad?</h4>
                        <div style="background-color: #7a02020a;">
                            <p class="text-start fs-5" style="color: #7A0202;">We can get you admission to the top colleges of India, Nepal, China, Bangladesh, Philippines, Russia, Ukraine, Georgia, Kyrgyzstan, Kazakhstan, Canada, Armenia, Uzbekistan, Germany, and other places in the world. Our range of courses includes Degree, Diploma, Certificate, Ph.D., Paramedical, name anything and we will provide you with suitable options. If you want to study MBBS abroad, we can arrange for that as well. In fact, we will help you complete your degree from renowned universities abroad so that you can practice anywhere in the world. Again, we have several options catering to each one of your needs. After all, spreading awareness of higher education is our main motto and we live up to it every moment of every single day.</p>
                        </div>
                    </div>
                    <div class="d-flex mt-5">
                        <a href="" class="btn btn-outline-danger fs-5 px-3 py-2" style="border-radius: 0px;">Learn More</a>
                        <a href="" class="btn text-capitalize fs-5 px-3 py-2 ms-3" style="color: #7A0202;"><i class="fa-solid fa-pause me-3"></i>watch video</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('components.img-slider')

    <script>
        $(document).ready(function() {
            $('#accordian').accordion({
                collapsible: true,
                active: false,
                icons: {
                    "header": "ui-icon-plus",
                    "activeHeader": "ui-icon-minus",
                },
            });
            $('#accordian h4').on('click', function() {
                $(this).css({
                    'background-color': '#7A0202',
                    'color': '#fff'
                });
            });
        });
    </script>
</body>

</html>




@include ('footer')