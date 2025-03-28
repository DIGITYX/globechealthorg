<x-DefaultLayout subheading="Student Success Story">
    <x-Navbar />
    {{--Student Success Story main section Start--}}
    <main id="student-success-story">
        <div class="container-fluid h-100 position-relative">
            <div class="overlay"></div>
            <div class="d-flex justify-content-center align-items-center h-100">
                <h1 style="text-shadow:2px 2px #7a02028a; font-size: 8vh;" class="main-font fw-bold text-uppercase">Student Success Story</h1>
            </div>
        </div>
    </main>
    {{--Student Success Story main section End--}}

    <x-Footer />
    @section('extracss')
    <style>
        /* Student Success Story main section Start */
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
            background-color:rgba(249, 243, 243, 0.97);
        }

        /* Student Success Story main section Start */
    </style>
    @endsection
</x-DefaultLayout>