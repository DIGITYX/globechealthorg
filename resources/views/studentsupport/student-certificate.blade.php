<x-DefaultLayout>
    <section id="Student-certificate">
        <div class="container px-0" style="width: 297mm; height: 210mm;">
            <div class="card border-0 h-100 w-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                    <img class="website-logo" src="{{ asset('assets/images/logo.png') }}" alt="web-logo">
                    </div>
                    <div>
                        <h5>GLOBE ALLIED </h5>
                        <p>HEALTHCARE SKILL COUNCIL </p>
                        <h1>CERTIFICATE </h1>
                        <p>OF COMPLETION </p>
                    </div>
                    <div>
                        <p>SL NO. SJTRK </p>
                    </div>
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
        #Student-certificate .website-logo {
              width: 100px;
              height: 100px;
        }
        
    </style>
    @endsection
</x-DefaultLayout>