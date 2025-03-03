<x-DefaultLayout>
    <x-Navbar />
    @section('extracss')
    <style>
        #online-application-form {
            padding-top: 25vh;
        }
    </style>
    @endsection
    <section id="online-application-form">
        <div class="container-fluid px-0">
            <h2 class="text-center py-4 text-uppercase fze-3 fw-bold" style="background-color: #FBD13A; color: #7A0202;">online application</h2>
            <div class="row my-3">
                <div class="col">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                        <label for="floatingInput">Applicant Name</label>
                    </div>
                </div>
                <div class="col">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                        <label for="floatingInput"></label>
                    </div>
                </div>
            </div>
            <div class="row my-3">
                <div class="col">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                        <label for="floatingInput">Parents Name</label>
                    </div>
                </div>
                <div class="col">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                        <label for="floatingInput"></label>
                    </div>
                </div>
            </div>
            <div class="row my-3">
                <div class="col">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                        <label for="floatingInput">Mobile Number</label>
                    </div>
                </div>
                <div class="col">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                        <label for="floatingInput"></label>
                    </div>
                </div>
            </div>
            <div class="row my-3">
                <div class="col">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                        <label for="floatingInput">Email Id</label>
                    </div>
                </div>
                <div class="col">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                        <label for="floatingInput"></label>
                    </div>
                </div>
            </div>
            <div class="row my-3">
                <div class="col">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                        <label for="floatingInput">Aadhaar Number</label>
                    </div>
                </div>
                <div class="col">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                        <label for="floatingInput"></label>
                    </div>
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
    </section>
    <x-Footer />
</x-DefaultLayout>