<x-DefaultLayout>
    <section id="student-marksheet">
        <div class="container w-50 h-100">
            <div class="card">
                <div class="card-body">
                    
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #student-marksheet {
            height: 100vh;
        }

        #student-marksheet .container .card{
            background-image: url("{{ asset('assets/images/marksheet.png') }}");
            background-repeat: no-repeat;
            width: 100%;
            height: 100px;        
            border-radius: 0;
        }
    </style>
    @endsection
</x-DefaultLayout>