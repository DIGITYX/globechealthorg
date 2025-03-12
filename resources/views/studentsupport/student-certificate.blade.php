<x-DefaultLayout>
    <section id="Student-certificate">
        <div class="container" style="width: 297mm; height: 210mm;">
            <div class="card border-0">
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

        #student-certificate .card{
            background-image: url(" {{ asset('assets/images/certificate.jpg') }}");
            background-repeat: no-repeat;
        }

    </style>
    @endsection
</x-DefaultLayout>