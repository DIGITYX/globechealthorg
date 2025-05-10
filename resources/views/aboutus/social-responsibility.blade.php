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
                        <li class="breadcrumb-item fze fw-bold main-font" aria-current="page">Social Responsibility</li>
                    </ol>
                </nav>
            </div>
        </div>
    </main>
    {{--Social-responsibility Info Start--}}
    <section id="social-info">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <img src="https://img.freepik.com/free-photo/watercolor-background-with-hands-protecting-world-illustration_53876-103065.jpg?t=st=1746881054~exp=1746884654~hmac=8b7c6021528962e52f8581b49e9a9b925fd1b7cefd71a996bf1de7d10d59954a&w=740" alt="img" class="img-1">
                </div>
                <div class="col-md-6">
                    <p class="fw-bold main-font fze">hgfdhgj</p>
                    <h2 class="fw-bold main-font fze">Lorem ipsum dolor sit amet consectetur adipisicing elit. Molestias praesentium ab eius aliquid temporibus similique?</h2>
                    <p class="fw-bold main-font fze">Lorem ipsum dolor sit amet consectetur</p>
                    <div class="d-flex">
                        <button type="button" class="btn btn-danger rounded-pill">Danger</button>
                        <p>call us:4456548975</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        /*Accreditations and Affiliations Start Css*/
        #social-responsibility {
            height: 100vh;
        }
         #social-responsibility .container-fluid {
            background-image: url("https://img.freepik.com/free-vector/worldwide-connection-green-background-illustration-vector_53876-61753.jpg?t=st=1746879624~exp=1746883224~hmac=eae68cc3a1b52fdb7c4506728528bfb0bfcb1a34b57e29681bdd1c868066cad5&w=740");
            background-size: cover;
            background-position: top;
            background-repeat: no-repeat;
        }
        .img-1{
            width: 100%;
            height: 40vh;
            background-size: cover;
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>