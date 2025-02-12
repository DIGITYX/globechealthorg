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
            height: 540px;
        }
    </style>
</head>

<body>
    <section id="about-us-page">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">why us</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE;">
            <div class="p-5">
                <div class="clearfix p-5 shadow" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <img src="https://img.freepik.com/premium-photo/attractive-young-european-businesswomen-with-polygonal-mesh-devices_670147-46671.jpg" class="col-md-6 float-md-start mb-3 me-md-5 about-us-body-image shadow rounded">

                    <h2 class="text-capitalize fw-bold fs-1" style="color: #7A0202;">why us</h2>
                    <h4 class="fs-4 mt-5" style="color: #7A0202;">Institute Tie Ups</h4>
                    <p class="fs-5" style="color: #7A0202;">More than 300 institutions all over the world has tied up with us and strongly rely on our counselling team.</p>
                    <h4 class="fs-4" style="color: #7A0202;">Course Coverage</h4>
                    <p class="fs-5" style="color: #7A0202;">We cover more than 100 courses ranging from the most demanding to the less attempted ones.</p>
                    <h4 class="fs-4" style="color: #7A0202;">Experience</h4>
                    <p class="fs-5" style="color: #7A0202;">More than 07 years of experience has made us nation's No. 1 Educational Consultancy.</p>
                    <h4 class="fs-4" style="color: #7A0202;">Other's Rely Too!</h4>
                    <p class="fs-5" style="color: #7A0202;">More than 250 students get admitted every year through us.</p>
                    <div class="d-flex">
                        <a href="" class="btn btn-outline-danger fs-5 px-3 py-2" style="border-radius: 0px;">Learn More</a>
                        <a href="" class="btn text-capitalize fs-5 px-3 py-2 ms-3" style="color: #7A0202;"><i class="fa-solid fa-pause me-3"></i>watch video</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('components.img-slider')
</body>

</html>




@include ('footer')