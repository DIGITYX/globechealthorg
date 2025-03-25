<x-DefaultLayout subheading="Accreditations and Affiliations">
    <x-Navbar />
    {{--Accreditations and Affiliations Start--}}
    <main id="accreditations-affiliations">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center">
            <div>
                <h1 class="main-font fw-bold text-uppercase" style="text-shadow: 2px 2px  #7a02028a; font-size: 8vh;">Accreditations and Affiliations</h1>
            </div>
        </div>
    </main>
    {{--Accreditations and Affiliations End--}}
    {{--Accreditations and Affiliations Info Start--}}
    <section id="Accreditations and Affiliations Info Start">
        <div class="container-fluid">
            <div class="row">
                <div class="div-col-md-6">

                </div>
            </div>
        </div>
    </section>
    {{--Accreditations and Affiliations Info End--}}


    @section('extracss')
    <style>
        /*Accreditations and Affiliations Start Css*/
        #accreditations-affiliations {
            height: 100vh;
        }

        #accreditations-affiliations .container-fluid {
            background-image: url("https://img.freepik.com/free-photo/group-businesspeople-working-graph-office_23-2147838537.jpg?t=st=1742895466~exp=1742899066~hmac=76776bd416fa29e5b57ccacc8ad2bf5bf22161cb9241f1636d5c1fb286523637&w=740");
            background-size: cover;
            background-repeat: no-repeat;
        }

        /*Accreditations and Affiliations Start End*/
    </style>
    @endsection

    <x-Footer />
</x-DefaultLayout>