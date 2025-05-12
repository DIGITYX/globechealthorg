<x-DefaultLayout subheading="Accreditations and Affiliations">
    <x-Navbar />
    {{--Career Opportunites Start--}}
    <main id="social-responsibility">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center">
            <div style="padding-top: 10vh;">
                <h1 class="main-font fw-bold text-uppercase" style="text-shadow: 2px 2px  #7a02028a; font-size: 9vh;">Career Opportunites
                </h1>
                <nav aria-label="breadcrumb" class="d-flex justify-content-center align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">Home</a></li>
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">About Us</a></li>
                        <li class="breadcrumb-item fze fw-bold main-font" aria-current="page">Career Opportunites</li>
                    </ol>
                </nav>
            </div>
        </div>
    </main>
    @section('extracss')
    <style>
        /*Accreditations and Affiliations Start Css*/
        #social-responsibility {
            height: 100vh;
        }

        #social-responsibility .container-fluid {
            background-image: url("https://img.freepik.com/free-photo/man-holding-sphere-palm-hand-with-leaf_23-2147826302.jpg?t=st=1747029991~exp=1747033591~hmac=ddb696ff136560b519939499dbaafe5184986fac1283140dba82454588ec4b02&w=996");
            background-size: cover;
            background-position: top;
            background-repeat: no-repeat;
        }       
    </style>
     @endsection
    <x-Footer />
</x-DefaultLayout>