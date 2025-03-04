<x-DefaultLayout subheading="Online Admission">
    <main id="online-admission-portal">
        <section class="portal-form h-100 p-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row h-100">
                        <div class="col-md-3 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">
                                    <img src="{{ asset('assets/images/logo.png') }}" alt="website-logo" class="website-logo">
                                    <h4 class="text-uppercase fze">online admission</h4>
                                    <div class="stepper">
                                        <div class="step completed">
                                            <div class="circle">&#10003;</div>
                                            <span>Personal Details</span>
                                        </div>
                                        <div class="step">
                                            <div class="circle">2</div>
                                            <span>Aceademic Details</span>
                                        </div>
                                        <div class="step">
                                            <div class="circle">3</div>
                                            <span>upload Documents</span>
                                        </div>
                                        <div class="step">
                                            <div class="circle">4</div>
                                            <span>Payment Details</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <div class="form-floating">
                                                <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                                                <label for="floatingInput">Applicant Name</label>
                                            </div>
                                        </div>
                                        <div class="col me-1">
                                            <div class="form-floating">
                                                <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                                                <label for="floatingInput">Father Name</label>
                                            </div>
                                        </div>
                                        <div class="col ms-1">
                                            <div class="form-floating">
                                                <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                                                <label for="floatingInput">Mother Name</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row my-3">
                                        <div class="col me-1">
                                            <div class="form-floating">
                                                <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                                                <label for="floatingInput">Mobile Number</label>
                                            </div>
                                        </div>
                                        <div class="col ms-1">
                                            <div class="form-floating">
                                                <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                                                <label for="floatingInput">Email Id</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row my-3">
                                        <div class="col me-1">
                                            <div class="form-floating">
                                                <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                                                <label for="floatingInput">Aadhaar No.</label>
                                            </div>
                                        </div>
                                        <div class="col ms-1">
                                            <select class="form-select py-3" aria-label="Default select example">
                                                <option selected>Choose your Caste</option>
                                                <option value="Hindu">Hindu</option>
                                                <option value="Muslim">Muslim</option>
                                                <option value="Christan">Christan</option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row my-3">
                                    <div class="col me-1">
                                            <select class="form-select py-3" aria-label="Default select example">
                                                <option selected>Choose your Gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>
                                        <div class="col ms-1">
                                            <select class="form-select py-3" aria-label="Default select example">
                                                <option selected>Choose your Religion</option>
                                                <option value="Hindu">Hindu</option>
                                                <option value="Muslim">Muslim</option>
                                                <option value="Christan">Christan</option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Caste
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item">ST</a></li>
                                            <li><a class="dropdown-item">SC</a></li>
                                            <li><a class="dropdown-item">OBC</a></li>
                                        </ul>
                                    </div>
                                    <div class="dropdown">
                                        <button class="" type="button" data-bs-toggle="dropdown">
                                            Gender
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item">FEMALE</a></li>
                                            <li><a class="dropdown-item">MALE</a></li>
                                        </ul>
                                    </div>
                                    <select class="form-select m-3">
                                        <option selected>Relign</option>
                                        <option value="1">Hindu</option>
                                        <option value="2">Muslim</option>
                                        <option value="3">Christan</option>
                                    </select>
                                    <div class="form-check">
                                        <p>Physiacally challenged:</p>
                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                        <label class="form-check-label" for="flexCheckDefault ms-3">
                                            yes
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked" checked>
                                        <label class="form-check-label" for="flexCheckChecked">
                                            no
                                        </label>
                                    </div>
                                    <select class="mt-3">
                                        <option selected>Blood Ghroup</option>
                                        <option value="">A+</option>
                                        <option value="">B+</option>
                                        <option value="">AB</option>
                                    </select>
                                    <div class="dropdown mt-3">
                                        <button class="" type="button" data-bs-toggle="dropdown">
                                            Course Department
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item">Exam-1</a></li>
                                            <li><a class="dropdown-item">Exam-2</a></li>
                                            <li><a class="dropdown-item">Exam-3</a></li>
                                            <li><a class="dropdown-item">Exam-3</a></li>
                                        </ul>
                                    </div>
                                    <div class="dropdown mt-3">
                                        <button class="" type="button" data-bs-toggle="dropdown">
                                            Nationality
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item">Indian</a></li>
                                            <li><a class="dropdown-item">Others</a></li>
                                        </ul>
                                    </div>
                                    <div class="col">
                                        <div class="form-floating">Adress:
                                            <input type="text-area">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </section>
    </main>
    @section('extracss')
    <style>
        #online-admission-portal {
            height: 100vh;
            background-color: #7a020221;
        }

        #online-admission-portal .col-md-3 .card {
            background-color: #F0FAF9;
        }

        #online-admission-portal .col-md-3 .card .website-logo {
            height: 12vh;
        }

        .stepper {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            background-color: #F0FAF9;
            padding: 20px;
        }

        .step {
            display: flex;
            align-items: start;
            position: relative;
            padding: 20px 0;
            margin: 0;
        }

        .step:not(:last-child)::after {
            content: "";
            width: 2px;
            height: 40px;
            background-color: #d4d4d4;
            position: absolute;
            left: 15px;
            top: 30px;
        }

        .circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #d4d4d4;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            margin-right: 10px;
        }

        .completed .circle {
            background-color: #2c9f7e;
            color: white;
        }

        .step span {
            font-size: 16px;
            color: #666;
        }

        .completed span {
            font-weight: bold;
            color: #000;
        }

        .btn {
            width: 100px;
            padding: 10px;
            background-color: #2c9f7e;
            color: white;
            border-radius: 15px;
            margin-left: 900px;
        }
    </style>
    @endsection
</x-DefaultLayout>