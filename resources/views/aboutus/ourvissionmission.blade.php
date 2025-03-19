<x-DefaultLayout subheading="Our Vision Mission">
    <x-Navbar />
    <div id="our-vision-mision">
        <div class="container-fluid px-0" style="height: 100vh;">
            <div class="step-1 h-100 d-flex  justify-content-center align-items-center position-relative">
                <h1 class="fw-bold main-font text-center text-uppercase" style="font-size: 13vh; text-shadow: 2px 2px #7a02028a;">Our vision &<br> Mission</h1>
            </div>
        </div>
    </div>
    <div class="card position-absolute w-75 main-font border-0 shadow-sm py-3" style="left: 30vh; top: 90vh;background-color: #F9EFC8;">
        <div class="card-body main-font">
            <h1 class="text-center main-font fw-bold mb-2">Globe Allied Healthcare Skill Council</h1>
            <p class="text-center">Lorem ipsum dolor sit amet consectetur adipisicing elit. <br> numquam cupiditate dolore possimus alias! Laudantium, magnam animi! Fugit eius quos voluptatibus natus unde?<br> Et temporibus obcaecati iusto veniam officia atque!</p>
            <center class="mt-2">
                <button class="btn shadow-none border-0 fze" style="color: #E6B031;"><i class="fa-solid fa-angle-down"></i>
                </button>
            </center>
        </div>

    </div>
    <div class="row px-5" style="background-color: #F9EFC84d; padding-top: 13vh; padding-bottom: 5vh;">
        <div class="col-md-12 text-center main-font fw-bold fze-4 my-5">Our Mission & Vision</div>
        <div class="col ms-5">
            <div class="card main-font border-0 bg-transparent">
                <center>
                    <img src="https://img.freepik.com/free-vector/red-dart-arrow-hitting-target-center-dartboard_91128-1576.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid" class="card-img-top" alt="mission-vision-image">
                </center>
                <div class="card-body">
                    <h2 class="text-center fze-1 font-600">Our Mission</h2>
                    <p class="text-center fze font-500 main-font">Some quick example text to build on the card title and make up the bulk of the card's content. Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    <center class="mt-2">
                        <button class="btn shadow-none border-0 main-font fze">Read More</button>
                    </center>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card main-font border-0 shadow-lg rounded" style="background-color: #F9EFC8;">
                <center>
                    <img src="https://img.freepik.com/free-vector/red-dart-arrow-hitting-target-center-dartboard_91128-1576.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid" class="card-img-top" alt="mission-vision-image">
                </center>
                <div class="card-body">
                    <h2 class="fze-1 text-center font-600">Our Goals</h2>
                    <p class="card-text fze text-center font-500">Some quick example text to build on the card title and make up the bulk of the card's content. Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    <center class="mt-2">
                        <button class="btn shadow-none border-0 main-font fze">Read More</button>
                    </center>
                </div>
            </div>
        </div>
        <div class="col me-5">
            <div class="card main-font border-0 bg-transparent">
                <center>
                    <img src="https://img.freepik.com/free-vector/red-dart-arrow-hitting-target-center-dartboard_91128-1576.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid" class="card-img-top" alt="mission-vision-image">
                </center>
                <div class="card-body">
                    <h2 class="fze-1 text-center font-600">Our Vision</h2>
                    <p class="fze text-center font-500">Some quick example text to build on the card title and make up the bulk of the card's content. Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    <center>
                        <button class="btn shadow-none border-0 main-font fze">Read More</button>
                    </center>
                </div>
            </div>
        </div>
    </div>
    @section('extracss')
    <style>
        #our-vision-mision .step-1 {
            background-image: url('https://img.freepik.com/free-photo/portrait-business-people-worker-team-outside_1150-2596.jpg?t=st=1742374393~exp=1742377993~hmac=029d9c07c41f3f9f6d1bb8c1c3cd8463fa98d240343a2e8c0d84cc1238d9a5f3&w=900');
            background-repeat: no-repeat;
            background-size: cover;
        }

        .card-img-top {
            height: 15vh;
            width: 15vh;
            border-radius: 50%;
            mix-blend-mode: multiply;
        }
    </style>
    @endsection

    <x-Footer />
</x-DefaultLayout>