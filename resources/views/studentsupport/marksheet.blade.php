<x-DefaultLayout>
    <section id="student-marksheet">
        <div class="container w-50 h-100">
            
        </div>
    </section>
    @section('extracss')
    <style>
        #student-marksheet{
            height: 100vh;
        }
        #student-marksheet .container{
            background-image: url("{{ asset('assets/images/marksheet.png') }}");
            background-repeat: no-repeat;
            /* height: 100%; */
            border-radius: 0;
        }
    </style>
    @endsection
</x-DefaultLayout>