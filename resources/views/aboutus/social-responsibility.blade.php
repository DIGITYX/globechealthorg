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
         #social-responsibility .container-fluid {
            background-image: url("https://img.freepik.com/free-vector/silhouettes-modern-background_1048-3022.jpg?t=st=1746879508~exp=1746883108~hmac=dbd2faf0aa2fb6a9e4d3772f1881a69e0f76774decfdedf35a9d48ef8c40aadf&w=740");
            background-size: cover;
            background-position: top;
            background-repeat: no-repeat;
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>