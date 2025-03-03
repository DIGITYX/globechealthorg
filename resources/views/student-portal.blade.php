<x-DefaultLayout>
    <x-Navbar />
    @section('extracss')
    <style>
        #section{
            padding-top:25vh;
        }
    </style>
    @endsection
        <div id="section">
            <div class="container-fluid">
                <h4 class="text-center bg-primary text-white p-2">Sample Application</h4>
                 <div>
                    <label class="form-label">applicant name</label>
                    <input type="text" class="form-control">
                 </div>

            </div>
        </div>
        <x-Footer />
</x-DefaultLayout>