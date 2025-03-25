<x-DefaultLayout subheading="Accreditations and Affiliations">
    <x-Navbar />
    {{--Accreditations and Affiliations Start--}}
    <main id="accreditations-affiliations">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center">
            <div>
                <h1 class="main-font fw-bold text-uppercase" style="text-shadow: 2px 2px  #7a02028a; font-size: 13vh;">Accreditations and Affiliations</h1>
            </div>
        </div>
    </main>
    {{--Accreditations and Affiliations End--}}
    @section('extracss')
    <style>
        /*Accreditations and Affiliations Start Css*/
        #accreditations-affiliations{
            height: 100vh;
        }
        #accreditations-affiliations .container-fluid {
            background-image: url("https://img.freepik.com/free-photo/portrait-smiling-male-female-businesspeople_23-2147826615.jpg?t=st=1742892104~exp=1742895704~hmac=46b242d5f6fe96a92a93322ac76a7dc71974b20be53d51ac9174ea5a0f711f9a&w=996");
            background-size: cover;
            background-repeat: no-repeat;
        }

        /*Accreditations and Affiliations Start End*/
    </style>
    @endsection

    <x-Footer />
</x-DefaultLayout>