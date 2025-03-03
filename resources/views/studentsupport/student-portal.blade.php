<x-DefaultLayout>
    <x-Navbar />
    <main id="online-admission-portal">
        <section class="portal-form h-100">
            <div class="row h-100">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="col-md-3">

                        </div>
                        <div class="col-md-9">

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    @section('extracss')
    <style>
        #online-admission-portal {
            height: 100vh;
        }

        #online-admission-portal .col-md-3 {
            background-color: #1b6f1b78;
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>