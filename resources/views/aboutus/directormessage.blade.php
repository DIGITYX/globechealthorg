<x-DefaultLayout>
    <x-Navbar />
    <div id="directormessage">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center">
            <div>
                <h1 class="fw-bold main-font" style="font-size: 30px; font-size: 13vh; text-shadow: 2px 2px #7a02028a;">Director Message</h1>
            </div>
        </div>
    </div>
    <div id="directorinfo">
        <div class="container-fluid ">

        </div>
    </div>
    @section('extracss')
    <style>
        #directormessage {
            height: 100vh;            
        }

        #directormessage .container-fluid {
            background-image: url("https://img.freepik.com/free-photo/group-business-executives-smiling-camera_1170-1908.jpg?t=st=1742471988~exp=1742475588~hmac=357924928da5494bc6105325588ac121a98a6410357a627536e2abd2525bca6a&w=996");
            background-size: cover;
            background-repeat: no-repeat;
        }
    </style>
    @endsection

    <x-Footer />
</x-DefaultLayout>