<x-DefaultLayout>
    <section id="Student-certificate">
        <div class="container px-0" style="width: 297mm; height: 210mm;">
            <div class="card border-0 h-100 w-100">
                <div class="card-body">

                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #Student-certificate {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #Student-certificate .container .card .card-body {
            background-image: url("{{ asset('assets/images/certificate.jpg') }}");
            background-repeat: no-repeat;
            background-size: contain;
        }
    </style>
    @endsection
</x-DefaultLayout>