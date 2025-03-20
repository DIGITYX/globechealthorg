<x-DefaultLayout>
    <x-Navbar />
    <div id="directormessage">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center">
            <div>
                <h1 class="fw-bold" style="color: #1a1a1a; font-size: 30px;">Director Message</h1>
            </div>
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