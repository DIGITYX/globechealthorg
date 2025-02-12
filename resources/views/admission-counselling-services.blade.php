@include ('header')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        #admission-counselling .top-section {
            background-color: #F6A12C;
        }

        #admission-counselling .top-section h1 {
            font-size: 60px;
        }
    </style>
</head>

<body>
    <section id="admission-counselling">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">admission counselling services in india</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE;">
            <div class="p-5">
                <div class="p-5">
                    <div class="d-flex justify-content-between align-items-center p-4 shadow" style="border: 1px solid #7A0202; background-color: #f9f5ef;">
                        <div class="pe-3">
                            <h2 class="text-start fw-bold" style="color: #7A0202;">Error-Free University Applications: Expert Guidance at Every Step</h2>
                            <p class="fs-5 mt-4" style="color: #7A0202;">At Brilliaant Career Solution, we have some highly qualified professionals who can make your admission process completely hassle-free. Even if we do not fill up the form on your behalf, we provide you with step-by-step guidelines to reduce any chance of error in your application form. Even a single error can make all your efforts go down the drain. Hence, we help you in every step of the process. Once you are done with that, we help you compose your Letter of Recommendation (LOR) and Statement of Purpose (SOP) to give the university an idea about your educational background, your goals, and ambitions. We can also provide effective guidance to decipher the extensive brochures, the CDs and other documents that come with your application form. The professionals at Brilliaant Career Solution ensure an error-free submission of the students' application forms so that the chances to get the offer letter increase. If the students face any kind of difficulty in any step of the process, they are always welcome to clear their doubts and resolve their queries.</p>
                            <div class="d-flex mt-5">
                                <a href="" class="btn btn-outline-danger fs-5 px-3 py-2" style="border-radius: 0px;">Learn More</a>
                                <a href="" class="btn text-capitalize fs-5 px-3 py-2 ms-3" style="color: #7A0202;"><i class="fa-solid fa-pause me-3"></i>watch video</a>
                            </div>
                        </div>
                        <img src="{{ asset('assets/images/guidance-3.jpg') }}" alt="admission-guidance-img" style="height: 400px; width: 500px; mix-blend-mode: darken;">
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