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
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <h1>Director Message</h1>
                    <p></p>
                </div>
                <div class="col-md-4">

                </div>
                <div class="col-md-4"></div>
            </div>
        </div>
    </div>
    @section('extracss')
    <style>
        #directormessage {
            height: 100vh;
        }

        #directormessage .container-fluid {
            background-image: url("https://img.freepik.com/free-vector/watercolor-infographic-human-brain_23-2147589858.jpg?ga=GA1.1.904007844.1742477301&semt=ais_hybrid");
            background-size: cover;
            background-repeat: no-repeat;
        }
    </style>
    @endsection

    <x-Footer />
</x-DefaultLayout>