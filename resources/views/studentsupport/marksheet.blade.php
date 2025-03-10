<x-DefaultLayout>
    <section id="student-marksheet">
        <div class="container w-50 h-100">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <img class="website-logo" src="{{ asset('assets/images/logo.png') }}" alt="web-logo">
                        <div>
                            <h5>GLOBE ALLIED</h5>
                            <p>HEALTHCARE SKILL COUNCIL</p>
                        </div>
                        <h3>Sr No. : 57003</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #student-marksheet {
            height: 1225px;
        }

        #student-marksheet .website-logo {
            height: 100px;
        }

        #student-marksheet .container .card {
            height: 297mm;
            width: 210mm;
            border: 0;
            border-radius: 0;
        }

        #student-marksheet .container .card .card-body {
            background-image: url(" {{ asset('assets/images/marksheet.png') }}");
            background-repeat: no-repeat;
            background-size: contain;
        }
    </style>
    @endsection
</x-DefaultLayout>