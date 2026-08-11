<div class="nav-student-226-admission-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <form id="student-226-admission" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 result-student-226-admission"></div>
                            <h3 class="text-uppercase fze main-font fw-semibold mb-3 text-decoration-underline">personal details<i class="bi bi-chevron-double-right me-2"></i></h3>
                            <div class="col-md-6 pe-1 mb-2">
                                <label for="s226-name" class="form-label text-capitalize main-font fze">name</label>
                                <input type="text" class="form-control shadow-none fze" id="s226-name" name="s226-name">
                            </div>
                            <div class="col-md-6 ps-1 mb-2">
                                <label for="s226-fathername" class="form-label text-capitalize main-font fze">father's name</label>
                                <input type="text" class="form-control shadow-none fze" id="s226-fathername" name="s226-fathername">
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <label for="s226-mothername" class="form-label text-capitalize main-font fze">mother's name</label>
                                <input type="text" class="form-control shadow-none fze" id="s226-mothername" name="s226-mothername">
                            </div>
                            <div class="col-md-6 ps-1 mb-2">
                                <label for="s226-email" class="form-label text-capitalize main-font fze">email id</label>
                                <input type="email" class="form-control shadow-none fze" id="s226-email" name="s226-email">
                            </div>
                            <div class="col-md-12 mb-2">
                                <label for="s226-mobile-number" class="form-label text-capitalize main-font fze">contact no.</label>
                                <input type="tel" class="form-control shadow-none fze" id="s226-mobile-number" name="s226-mobile-number">
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <input type="number" class="form-control shadow-none fze" id="s226-aadhaar-no" placeholder="Please enter your aadhaar number" name="s226-aadhaar-no">
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="s226-caste" name="s226-caste" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Category</option>
                                    <option value="Unreversed" class="main-font fze">Unreversed</option>
                                    <option value="SC" class="main-font fze">SC</option>
                                    <option value="ST" class="main-font fze">ST</option>
                                    <option value="OBC" class="main-font fze">OBC</option>
                                    <option value="Economically Weaker Section" class="main-font fze">Economically Weaker Section</option>
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <select id="s226-gender" name="s226-gender" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Gender</option>
                                    <option value="Male" class="main-font fze">Male</option>
                                    <option value="Female" class="main-font fze">Female</option>
                                    <option value="Others" class="main-font fze">Others</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="s226-religion" name="s226-religion" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Religion</option>
                                    <option value="Hindu" class="main-font fze">Hindu</option>
                                    <option value="Muslim" class="main-font fze">Muslim</option>
                                    <option value="Chirstan" class="main-font fze">Chirstan</option>
                                    <option value="Sikh" class="main-font fze">Sikh</option>
                                    <option value="Jain" class="main-font fze">Jain</option>
                                    <option value="Buddhist" class="main-font fze">Buddhist</option>
                                    <option value="Parsi" class="main-font fze">Parsi</option>
                                    <option value="Jews" class="main-font fze">Jews</option>
                                    <option value="Others" class="main-font fze">Others</option>
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <select id="s226-physicallychallenged" name="s226-physicallychallenged" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Physically Challenged?</option>
                                    <option value="Yes" class="main-font fze">Yes</option>
                                    <option value="No" class="main-font fze">No</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="s226-blood-grp" name="s226-blood-grp" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Blood Group</option>
                                    <option value="A+" class="main-font fze">A+</option>
                                    <option value="A-" class="main-font fze">A-</option>
                                    <option value="B+" class="main-font fze">B+</option>
                                    <option value="B-" class="main-font fze">B-</option>
                                    <option value="AB+" class="main-font fze">AB+</option>
                                    <option value="AB-" class="main-font fze">AB-</option>
                                    <option value="O+" class="main-font fze">O+</option>
                                    <option value="O-" class="main-font fze">O-</option>
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <select id="s226-course-department" name="s226-course-department" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Department</option>
                                    @forelse($departmentView as $department)
                                    <option value="{{ $department->department }}" class="text-capitalize main-font fze">{{ $department->department }}</option>
                                    @empty
                                    <option value="" class="text-capitalize main-font fze">no department found</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="s226-course" name="s226-course" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Department First</option>
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <select id="s226-session" name="s226-session" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Session</option>
                                    @forelse($sessionView as $session)
                                    <option value="{{ $session->session_name }}" class="main-font fze text-capitalize">{{ $session->session_name }}</option>
                                    @empty
                                    <option value="" class="main-font fze text-capitalize">no session found</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="s226-months" name="s226-months" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Months</option>
                                    @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $month)
                                    <option value="{{ $month }}" class="main-font fze">{{ $month }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <select id="s226-nationality" name="s226-nationality" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Nationality</option>
                                    <option value="Indian" class="main-font fze">Indian</option>
                                    <option value="Nepal" class="main-font fze">Nepal</option>
                                    <option value="Bangladesh" class="main-font fze">Bangladesh</option>
                                    <option value="Others" class="main-font fze">Others</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="s226-centre" name="s226-centre" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Institute</option>
                                    @foreach($instituteView as $institute)
                                    <option value="{{ $institute->institute_name }}" class="main-font fze">{{ $institute->institute_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text main-font fze" id="dob">DOB</span>
                                    <input type="date" class="form-control shadow-none main-font" id="s226-dob" name="s226-dob" aria-describedby="dob">
                                </div>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <div class="input-group">
                                    <span class="input-group-text main-font fze" id="profile">Profile</span>
                                    <input type="file" class="form-control shadow-none main-font" id="s226-profile-img" name="s226-profile-img" aria-describedby="profile">
                                </div>
                            </div>
                            <div class="col-md-12 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text main-font fze" id="applicantAadhaar">Aadhaar</span>
                                    <input type="file" class="form-control shadow-none main-font" id="s226-aadhaar-img" accept=".pdf" name="s226-aadhaar-img" aria-describedby="applicantAadhaar">
                                </div>
                            </div>
                            <div class="col-md-12 mb-2 ps-1">
                                <div class="row">
                                    <div class="col-md-3 pe-1">
                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="Village" aria-label="Village" id="s226-village" name="s226-village">
                                    </div>
                                    <div class="col-md-3 pe-1">
                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="Post" aria-label="Post" id="s226-post" name="s226-post">
                                    </div>
                                    <div class="col-md-3 pe-1">
                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="City" aria-label="City" id="s226-city" name="s226-city">
                                    </div>
                                    <div class="col-md-3 pe-1">
                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="District" aria-label="District" id="s226-district" name="s226-district">
                                    </div>
                                    <div class="col-md-6 pe-1 mt-2">
                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="Pin" aria-label="Zip" id="s226-zip" name="s226-zip">
                                    </div>
                                    <div class="col-md-6 pe-1 mt-2">
                                        <select id="s226-state" name="s226-state" class="form-select shadow-none main-font fze">
                                            <option value="" class="main-font fze text-capitalize">Choose State</option>
                                            @foreach(['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal'] as $state)
                                            <option value="{{ $state }}" class="main-font fze">{{ $state }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <h3 class="text-uppercase fze main-font fw-semibold mb-3 text-decoration-underline">academic details<i class="bi bi-chevron-double-right me-2"></i></h3>
                            <div class="col-md-6 pe-1">
                                <button type="button" class="btn w-100 py-2 border shadow-none text-capitalize fze main-font d-flex justify-content-between align-items-center class-tenthdetails">
                                    class 10th details
                                    <i class="fa-solid fa-plus ms-2"></i>
                                </button>
                                <div class="card border-top-0 class-tenthdetails-form" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 pe-1">
                                                <label for="s226-class-tenschoolorinstitution" class="form-label fze main-font text-capitalize">School/Institution</label>
                                                <input type="text" class="form-control shadow-none" id="s226-class-tenschoolorinstitution" name="s226-class-tenschoolorinstitution">
                                            </div>
                                            <div class="col-md-6 ps-1">
                                                <label for="s226-class-tenboardorcouncil" class="form-label fze main-font text-capitalize">board/council</label>
                                                <input type="text" class="form-control shadow-none" id="s226-class-tenboardorcouncil" name="s226-class-tenboardorcouncil">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 pe-1">
                                                <label for="s226-class-tenfullmarks" class="form-label fze main-font text-capitalize">full marks</label>
                                                <input type="text" class="form-control shadow-none" id="s226-class-tenfullmarks" name="s226-class-tenfullmarks">
                                            </div>
                                            <div class="col-md-6 ps-1">
                                                <label for="s226-class-tenmarksobtained" class="form-label fze main-font text-capitalize">marks obtained</label>
                                                <input type="text" class="form-control shadow-none" id="s226-class-tenmarksobtained" name="s226-class-tenmarksobtained">
                                            </div>
                                            <div class="col-md-12">
                                                <label for="s226-class-tensupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                <input accept=".pdf, .jpg, .jpeg, .png" type="file" class="form-control shadow-none" id="s226-class-tensupporteddocument" name="s226-class-tensupporteddocument">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 ps-1">
                                <button type="button" class="btn w-100 py-2 border shadow-none text-capitalize fze main-font d-flex justify-content-between align-items-center class-twelvethdetails">
                                    class 12th details
                                    <i class="fa-solid fa-plus ms-2"></i>
                                </button>
                                <div class="card border-top-0 class-twelvethdetails-form" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 pe-1">
                                                <label for="s226-class-twschoolinstitution" class="form-label fze main-font text-capitalize">School/Institution</label>
                                                <input type="text" class="form-control shadow-none" id="s226-class-twschoolinstitution" name="s226-class-twschoolinstitution">
                                            </div>
                                            <div class="col-md-6 ps-1">
                                                <label for="s226-class-twboardorcouncil" class="form-label fze main-font text-capitalize">board/council</label>
                                                <input type="text" class="form-control shadow-none" id="s226-class-twboardorcouncil" name="s226-class-twboardorcouncil">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 pe-1">
                                                <label for="s226-class-twfullmarks" class="form-label fze main-font text-capitalize">full marks</label>
                                                <input type="number" class="form-control shadow-none" id="s226-class-twfullmarks" name="s226-class-twfullmarks">
                                            </div>
                                            <div class="col-md-6 ps-1">
                                                <label for="s226-class-twmarksobtained" class="form-label fze main-font text-capitalize">marks obtained</label>
                                                <input type="number" class="form-control shadow-none" id="s226-class-twmarksobtained" name="s226-class-twmarksobtained">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label for="s226-class-twsupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                <input accept=".pdf, .jpg, .jpeg, .png" type="file" class="form-control shadow-none" id="s226-class-twsupporteddocument" name="s226-class-twsupporteddocument">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12 mt-2">
                                <button type="button" class="btn w-100 py-2 border shadow-none text-capitalize fze main-font d-flex justify-content-between align-items-center professional-course">
                                    For Graduation/Professional Diploma/PG Diploma
                                    <i class="fa-solid fa-plus ms-2"></i>
                                </button>
                                <div class="card border-top-0 professional-course-form" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 pe-1">
                                                <label for="s226-class-professionalinstitution" class="form-label fze main-font text-capitalize">College/Institution</label>
                                                <input type="text" class="form-control shadow-none" id="s226-class-professionalinstitution" name="s226-class-professionalinstitution">
                                            </div>
                                            <div class="col-md-6 ps-1">
                                                <label for="s226-class-professionalboard" class="form-label fze main-font text-capitalize">University/Board/Council</label>
                                                <input type="text" class="form-control shadow-none" id="s226-class-professionalboard" name="s226-class-professionalboard">
                                            </div>
                                            <div class="col-md-6 pe-1">
                                                <label for="s226-class-professionalfullmarks" class="form-label fze main-font text-capitalize">Full Marks</label>
                                                <input type="text" class="form-control shadow-none" id="s226-class-professionalfullmarks" name="s226-class-professionalfullmarks">
                                            </div>
                                            <div class="col-md-6 ps-1">
                                                <label for="s226-class-professionalmarksobtained" class="form-label fze main-font text-capitalize">Marks Obtained</label>
                                                <input type="text" class="form-control shadow-none" id="s226-class-professionalmarksobtained" name="s226-class-professionalmarksobtained">
                                            </div>
                                            <div class="col-md-12">
                                                <label for="s226-class-professionalsupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                <input type="file" accept=".pdf, .jpg, .jpeg, .png" class="form-control shadow-none" id="s226-class-professionalsupporteddocument" name="s226-class-professionalsupporteddocument">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 row">
                            <h3 class="text-uppercase fze main-font fw-semibold mb-3 text-decoration-underline">payment details<i class="bi bi-chevron-double-right me-2"></i></h3>
                            <div class="col-md-12">
                                <div class="card bg-transparent w-100">
                                    <div class="card-body d-flex justify-content-between align-items-center">
                                        <p class="text-capitalize fze main-font">payment status</p>
                                        <div class="d-flex justify-content-end align-items-center">
                                            <button type="button" class="btn btn-success old-applicant-payment-done text-capitalize fze px-2 me-2 border-0 shadow-none">done</button>
                                            <a href="javascript:void(0)" class="btn btn-warning text-capitalize fze px-2">pending</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card old-applicant-payment-mode border-top-0" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-6 pe-1">
                                                <p class="text-capitalize fze main-font">payment mode</p>
                                            </div>
                                            <div class="col-md-6 ps-1">
                                                <div class="float-end">
                                                    <button type="button" class="btn btn-info text-capitalize shadow-none border-0 fze me-2 old-applicant-payment-mode-online-form">online</button>
                                                    <button type="button" class="btn btn-primary shadow-none text-capitalize border-0 fze old-applicant-payment-mode-offline-form">offline</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card old-applicant-payment-mode-online border-top-0" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="s226-transaction-id" class="form-label text-capitalize fze main-font">transaction id</label>
                                            <input type="text" class="form-control shadow-none" id="s226-transaction-id" name="s226-transaction-id">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success px-4 py-2 mt-3">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
