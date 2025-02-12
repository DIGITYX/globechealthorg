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
            height: 400px;
            width: 100%;
        }
    </style>
</head>

<body>
    <section id="about-us-page">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">our mission</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE;">
            <div class="p-5">
                <div class="row p-5 shadow" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <div class="col-md-5">
                        <img src="https://img.freepik.com/free-photo/graph-going-up-red-arrow-bar-graph-with-arrow-business-concept_35913-3361.jpg" alt="about-us-body-image" class="about-us-body-image shadow rounded">
                    </div>
                    <div class="col-md-7">
                        <h2 class="text-capitalize fw-bold" style="color: #7A0202;">our mission</h2>
                        <p class="fs-5 mt-3" style="color: #7A0202;">We are committed towards providing career guidance to all the needies and even assist them throughout the admission process. We also take care that all our students get placed even after the completion of their courses and if in any case the Institution fails, we try our best to get them placed as early as possible.</p>
                        <p class="fs-5 mt-3" style="color: #7A0202;">At the heart of Brilliaant Career Solutions is a commitment to excellence in education. The institution offers a variety of courses tailored to meet the needs of diverse learners, including those pursuing careers in healthcare, engineering, management, and more. These courses are crafted by experienced educators and industry experts to ensure that students gain relevant and up-to-date knowledge that aligns with current industry standards.</p>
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