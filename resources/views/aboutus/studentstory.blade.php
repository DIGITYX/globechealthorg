<x-DefaultLayout subheading="Student Success Story">
    <x-Navbar />
    {{--Student Success Story main section Start--}}
    <main id="student-success-story">
        <div class="container-fluid h-100 position-relative">
            <div class="overlay opacity-25"></div>
            <div class="d-flex justify-content-center align-items-center h-100">
                <h1 style="text-shadow:2px 2px #7a02028a; font-size: 8vh;" class="main-font fw-bold text-uppercase">Student Success Story</h1>
            </div>
        </div>
    </main>
    {{--Student Success Story main section End--}}

    {{--Student Success Story Info section Start--}}
    <section id="student-success-story-info" class="position-relative">
        <div class="container-fluid position-absolute three-container">
            <div class="row px-5">
                <div class="col-md-3 pe-3">
                    <img src="https://img.freepik.com/free-photo/group-six-indian-businessman-suits-posed-outdoor-winter-day-europe-looking-laptop_627829-13345.jpg?t=st=1743146702~exp=1743150302~hmac=3b1428aa9053b7c17bea3ff53effae7f3b8cfd96a7f25f6228ff29d7745eed58&w=996" alt="" class="img-three w-100">
                </div>
                <div class="col-md-3 pe-3">
                    <img src="https://img.freepik.com/free-photo/focused-students-browsing-tablet-computer-talking_1262-14928.jpg?t=st=1743146501~exp=1743150101~hmac=8b9f67f197dee30f0072769da2b08bc559f0950b9a9a9b3cea18600367df038d&w=996" alt="" class="img-three w-100">
                </div>
                <div class="col-md-3 pe-3">
                    <img src="https://img.freepik.com/free-photo/cheerful-students-celebrating_23-2147656139.jpg?t=st=1743146827~exp=1743150427~hmac=fa429a871fd9367fe03443da7b499224bfffce4951b115a28bc12fa2073ec4c2&w=996" alt="" class="img-three w-100">
                </div>
                <div class="col-md-3">
                    <img src="https://img.freepik.com/free-photo/financial-expert-explaining-interns-how-plan-corporate-budget_1262-14921.jpg?t=st=1743146873~exp=1743150473~hmac=faf052a71c261462ab5870027e20e8a90e640e7c0d1653c6cb885ee299931414&w=996" alt="" class="img-three w-100">
                </div>
            </div>
        </div>
    </section>
    {{--Student Success Story Info section End--}}

    {{--Student Success Story product section Start--}}
    <section id="student-success-story-product">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <h3 class="main-font fze-1 fw-bold text-uppercase">
                        GAHSC provides world-class healthcare training with hands-on experience for career success.
                    </h3>
                </div>
                <div class="col-md-4"></div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p class="main-font fze-1 fw-bold text-uppercase">
                        Globe Allied Healthcare Skill Council is dedicated to delivering world-class education and hands-on practical training to aspiring healthcare professionals. </p>
                </div>
                <div class="col-md-6">
                    <p class="main-font fze-1 fw-bold text-uppercase">
                        We also provide 100% placement support, ensuring our students achieve successful careers. Join us today and become part of our ever-growing family of accomplished alumni!
                    </p>
                </div>
            </div>
        </div>
    </section>
    {{--Student Success Story product section End--}}


    <x-Footer />
    @section('extracss')
    <style>
        /* Student Success Story main section Start css*/
        #student-success-story {
            height: 100vh;
        }

        #student-success-story .container-fluid {
            background-image: url('https://img.freepik.com/free-photo/start-up-designers_1098-14229.jpg?t=st=1743142578~exp=1743146178~hmac=ea5f086810a745738bd609e7b0c35acebbff1ca64ce061320dfbb305332844c8&w=996');
            background-repeat: no-repeat;
            background-size: cover;
        }

        #student-success-story .container-fluid .overlay {
            position: absolute;
            height: 100%;
            width: 100%;
            left: 0;
            background-color: #111111;
        }

        /* Student Success Story main section End */
        /* Student Success Story Info section Start */
        #student-success-story-info .img-three {
            height: 30vh;
            border-radius: 10px;
        }

        #student-success-story-info {
            height: 40vh;
        }

        #student-success-story-info .three-container {
            top: -40%;
        }

        /* Student Success Story Info section End */
    </style>
    @endsection
</x-DefaultLayout>