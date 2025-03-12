<x-DefaultLayout>
    <section id="Student-certificate">
        <div class="container" style="width: 297mm; height: 210mm;">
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

        #student-certificate .container .card .card-body {
            background-image: url("https://img.freepik.com/free-vector/user-circles-set_78370-4704.jpg?ga=GA1.1.720814485.1741770732&semt=ais_hybrid");
            background-repeat: no-repeat;
        }
    </style>
    @endsection
</x-DefaultLayout>