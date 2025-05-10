<x-DefaultLayout subheading="Accreditations and Affiliations">
    <x-Navbar />
    {{--Social-responsibility Start--}}
    <main id="social-responsibility">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center">
            <div style="padding-top: 10vh;">
                <h1 class="main-font fw-bold text-uppercase" style="text-shadow: 2px 2px  #7a02028a; font-size: 9vh;">Social Responsibility                    
                </h1>
                <nav aria-label="breadcrumb" class="d-flex justify-content-center align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">Home</a></li>
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">About Us</a></li>
                        <li class="breadcrumb-item active fze fw-bold" aria-current="page">Why Choose Us</li>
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
         #accreditations-affiliations .container-fluid {
            background-image: url("https://cdn.pixabay.com/photo/2015/01/09/11/08/startup-594090_1280.jpg");
            background-size: cover;
            background-repeat: no-repeat;
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>