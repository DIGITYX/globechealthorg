<x-DefaultLayout>
    <section id="student-id-card">
        <div class="container align-item-center h-100 justify-content-center d-flex">
            <div class="card border-0 w-50">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center ps-2 pe-3">
                        <div>
                            <img class="website-logo" src="{{ asset('assets/images/logo.png') }}" alt="website logo">
                        </div>
                        <div>
                            <h5 class="card-title text-uppercase fw-bold text-center main-font fze-1">Globe Allied</h5>
                            <p style="background-color: #FFDC83;" class="card-text text-uppercase rounded-pill p-2 fw-bold fze-2 main-font">Healthcare Skill Council</p>
                        </div>
                    </div>
                    <div class="student-profile d-flex justify-content-center align-item-center">
                        <img class="rounded-circle student-photo" src="https://img.freepik.com/free-photo/user-profile-icon-front-side_187299-39596.jpg?uid=R119104888&ga=GA1.1.1106605636.1719834042&semt=ais_hybrid" alt="student-photo">
                    </div>
                    <div class="row">
                        <div class="col-sm-6 mb-3 mb-sm-0">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Special title treatment</h5>
                                    <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                    <a href="#" class="btn btn-primary">Go somewhere</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Special title treatment</h5>
                                    <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                    <a href="#" class="btn btn-primary">Go somewhere</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #student-id-card {
            height: 140vh;
        }

        #student-id-card .container .card {
            background-image: url("{{ asset('assets/images/id-card-bg.png') }}");
            background-repeat: no-repeat;
            height: 100%;
            border-radius: 0px;
        }

        #student-id-card .website-logo {
            height: 12vh;
        }

        #student-id-card .student-profile .student-photo {
            height: 25vh;
            width: 25vh;
        }
    </style>
    @endsection
</x-DefaultLayout>