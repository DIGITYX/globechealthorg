<x-DefaultLayout>
    <section id="Student-certificate">
        <div class="container h-100 w-100">
            <div class="d-flex justify-content-center text-align-center">
                <div>
                    <img class="website-logo" src="{{ asset('assets/images/logo.png') }}" alt="web-logo">
                </div>
                <div>
                    <h3>GLOBE ALLIED</h3>
                    <p>HEALTHCARE SKILL COUNCIL</p>
                    <h1>CERTIFICATE </h1>
                    <p>OF COMPLETION </p>
                </div>
                <div>
                    <p>SL NO. SJTRK </p>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #Student-certificate {
            height: 250mm;
            width: 210mm;
        }

        #Student-certificate .website-logo {
            width: 100px;
            height: 100px;
        }

        #Student-certificate .container {
            background-image: url(" {{ asset('assets/images/certificate.jpg') }}");
            background-repeat: no-repeat;
            background-size: contain;
        }
    </style>
    @endsection
</x-DefaultLayout>