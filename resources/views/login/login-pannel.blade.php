<x-DefaultLayout subheading="Login Pannel">
    @section('extracss')
    <style>
        #main {
            height: 100vh;
            background-color: #F9EFC8;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
    @endsection
    <main id="main">
        <div class="container-fluid p-5">
            <div class="card border-0 bg-transparent">
                <div class="card-body">
                    This is some text within a card body.
                </div>
            </div>
        </div>
    </main>
</x-DefaultLayout>