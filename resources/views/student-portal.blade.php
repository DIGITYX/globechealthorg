<x-DefaultLayout>
    <x-Navbar />
    @section('extracss')
    <style>
        #section {
            padding-top: 25vh;
        }
    </style>
    @endsection
    <div id="section">
        <div class="container-fluid">
            <h4 class="text-center bg-primary text-white p-2">Sample Application</h4>
            <div class="container text-center">
                <div class="row my-3">
                    <div class="col">
                        <div class="form-floating">
                            <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                            <label for="floatingInput">Email address</label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-floating">
                            <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                            <label for="floatingInput">Email address</label>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <x-Footer />
</x-DefaultLayout>