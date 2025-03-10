<x-DefaultLayout>
    <section id="student-marksheet">
        <div class="container w-50 h-100 bg-dark">
            
        </div>
    </section>
    @section('extracss')
    <style>
        #student-marksheet{
            height: 100vh;
        }
        #student-marksheet .container{
            background-image: url("{{ asset('assets/images/id-card-bg.png') }}");
            background-repeat: no-repeat;
            height: 100%;
            border-radius: 0px;
        }
    </style>
    @endsection
</x-DefaultLayout>