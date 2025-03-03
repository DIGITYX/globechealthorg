<x-DefaultLayout>
    <x-Navbar />
    @section('extracss')
    <style>
        #section {
            padding-top: 25vh;
        }
    </style>
    @endsection
    <div id="section">
        <div class="container px-0">
            <h4 class="text-center  py-3" style="background-color: #FBD13A; color: #7A0202;">Sample Application</h4>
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
            <select class="form-select" multiple aria-label="Multiple select example">
                <option selected>Blood Ghroup</option>
                <option value="1">A+</option>
                <option value="2">B+</option>
                <option value="3">AB</option>
            </select>
        </div>
        <x-Footer />
</x-DefaultLayout>