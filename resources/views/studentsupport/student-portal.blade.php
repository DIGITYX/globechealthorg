<x-DefaultLayout>
    <x-Navbar />
    <main id="online-admission-portal">
        <section class="portal-form h-100">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row h-100">
                        <div class="col-md-3 h-100">
                            <div class="card h-100">
                                <div class="card-body">
                                    This is some text within a card body.
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 h-100">
                            <div class="card h-100">
                                <div class="card-body">
                                    This is some text within a card body.
                                </div>
                            </div>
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

        #online-admission-portal .col-md-3 .card {
            background-color: #1b6f1b78;
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>