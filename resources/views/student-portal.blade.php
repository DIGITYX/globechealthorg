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
                <div class="row mt-5">
                    <div class="col-sm-4">Applicant Form</div>
                    <div class="col-sm-8"><input type="text"></div>
                </div>

            </div>
        </div>
        <x-Footer />
</x-DefaultLayout>