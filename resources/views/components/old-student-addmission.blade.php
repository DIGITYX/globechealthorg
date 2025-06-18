<div class="nav-old-students-admission-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <form id="old-student-admission" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 result-old-student-admission"></div>
                            <h3 class="text-uppercase fze main-font fw-semibold mb-3 text-decoration-underline">personal details<i class="bi bi-chevron-double-right me-2"></i></h3>
                            <div class="col-md-6 pe-1 mb-2">
                                <label for="old-name" class="form-label text-capitalize main-font fze">name</label>
                                <input type="text" class="form-control shadow-none fze" id="old-name" name="old-name">
                            </div>
                            <div class="col-md-6 ps-1 mb-2">
                                <label for="old-fathername" class="form-label text-capitalize main-font fze">father's name</label>
                                <input type="text" class="form-control shadow-none fze" id="old-fathername" name="old-fathername">
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <label for="old-mothername" class="form-label text-capitalize main-font fze">mother's name</label>
                                <input type="text" class="form-control shadow-none fze" id="old-mothername" name="old-mothername">
                            </div>
                            <div class="col-md-6 ps-1 mb-2">
                                <label for="old-email" class="form-label text-capitalize main-font fze">email id</label>
                                <input type="email" class="form-control shadow-none fze" id="old-email" name="old-email">
                            </div>
                            <div class="col-md-12 mb-2">
                                <label for="old-mobile-number" class="form-label text-capitalize main-font fze">contact no.</label>
                                <input type="tel" class="form-control shadow-none fze" id="old-mobile-number" name="old-mobile-number">
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <input type="number" class="form-control shadow-none fze" id="old-aadhaar-no" placeholder="Please enter your aadhaar number" name="old-aadhaar-no">
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="old-caste" name="old-caste" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Category</option>
                                    <option value="Unreversed" class="main-font fze">Unreversed</option>
                                    <option value="SC" class="main-font fze">SC</option>
                                    <option value="ST" class="main-font fze">ST</option>
                                    <option value="OBC" class="main-font fze">OBC</option>
                                    <option value="Economically Weaker Section" class="main-font fze">Economically Weaker Section</option>
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <select id="old-gender" name="old-gender" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Gender</option>
                                    <option value="Male" class="main-font fze">Male</option>
                                    <option value="Female" class="main-font fze">Female</option>
                                    <option value="Others" class="main-font fze">Others</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="old-religion" name="old-religion" class="form-select shadow-none main-font fze">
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
                                <select id="old-physicallychallenged" name="old-physicallychallenged" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Physically Challenged?</option>
                                    <option value="Yes" class="main-font fze">Yes</option>
                                    <option value="No" class="main-font fze">No</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="old-blood-grp" name="old-blood-grp" class="form-select shadow-none main-font fze">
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
                                <select id="old-course-department" name="old-course-department" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Department</option>
                                    @forelse($departmentView as $department)
                                    <option value="{{ $department->academic_department_name }}" class="text-capitalize main-font fze">{{ $department->academic_department_name }}</option>
                                    @empty
                                    <option value="" class="text-capitalize main-font fze">no department found</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="old-course" name="old-course" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Department First</option>
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <select id="old-session" name="old-session" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Session</option>

                                    @php
                                    $currentYear = \Carbon\Carbon::now()->year - 4;
                                    $years = [];

                                    for ($year = 2014; $year <= $currentYear; $year++) {
                                        $years[]=$year;
                                        }
                                        @endphp

                                        @foreach($years as $year)
                                        <option value="{{ $year }}" class="main-font fze text-capitalize">{{ $year }}</option>
                                        @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="old-months" name="old-months" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Months</option>
                                    <option value="January" class="main-font fze text-capitalize">January</option>
                                    <option value="February" class="main-font fze text-capitalize">February</option>
                                    <option value="March" class="main-font fze text-capitalize">March</option>
                                    <option value="April" class="main-font fze text-capitalize">April</option>
                                    <option value="May" class="main-font fze text-capitalize">May</option>
                                    <option value="June" class="main-font fze text-capitalize">June</option>
                                    <option value="July" class="main-font fze text-capitalize">July</option>
                                    <option value="August" class="main-font fze text-capitalize">August</option>
                                    <option value="September" class="main-font fze text-capitalize">September</option>
                                    <option value="October" class="main-font fze text-capitalize">October</option>
                                    <option value="November" class="main-font fze text-capitalize">November</option>
                                    <option value="December" class="main-font fze text-capitalize">December</option>
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <select id="old-nationality" name="old-nationality" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Nationality</option>
                                    <option value="Indian" class="main-font fze">Indian</option>
                                    <option value="Nepal" class="main-font fze">Nepal</option>
                                    <option value="Bangladesh" class="main-font fze">Bangladesh</option>
                                    <option value="Others" class="main-font fze">Others</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="old-centre" name="old-centre" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Institute</option>
                                    @foreach($instituteView as $institute)
                                    <option value="{{ $institute->institute_name }}" class="main-font fze">{{ $institute->institute_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text main-font fze" id="dob">DOB</span>
                                    <input type="date" class="form-control shadow-none main-font" id="old-dob" name="old-dob" aria-describedby="dob">
                                </div>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <div class="input-group">
                                    <span class="input-group-text main-font fze" id="profile">Profile</span>
                                    <input type="file" class="form-control shadow-none main-font" id="old-profile-img" name="old-profile-img" aria-describedby="profile">
                                </div>
                            </div>
                            <div class="col-md-12 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text main-font fze" id="applicantAadhaar">Aadhaar</span>
                                    <input type="file" class="form-control shadow-none main-font" id="old-aadhaar-img" accept=".pdf" name="old-aadhaar-img" aria-describedby="applicantAadhaar">
                                </div>
                            </div>
                            <div class="col-md-12 mb-2 ps-1">
                                <div class="row">
                                    <div class="col-md-3 pe-1">
                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="Village" aria-label="Village" id="old-village" name="old-village">
                                    </div>
                                    <div class="col-md-3 pe-1">
                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="Post" aria-label="Post" id="old-post" name="old-post">
                                    </div>
                                    <div class="col-md-3 pe-1">
                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="City" aria-label="City" id="old-city" name="old-city">
                                    </div>
                                    <div class="col-md-3 pe-1">
                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="District" aria-label="District" id="old-district" name="old-district">
                                    </div>
                                    <div class="col-md-6 pe-1 mt-2">
                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="Pin" aria-label="Zip" id="old-zip" name="old-zip">
                                    </div>
                                    <div class="col-md-6 pe-1 mt-2">
                                        <select id="old-state" name="old-state" class="form-select shadow-none main-font fze">
                                            <option value="" class="main-font fze text-capitalize">Choose State</option>
                                            <option value="Andhra Pradesh" class="main-font fze">Andhra Pradesh</option>
                                            <option value="Arunachal Pradesh" class="main-font fze">Arunachal Pradesh</option>
                                            <option value="Assam" class="main-font fze">Assam</option>
                                            <option value="Bihar" class="main-font fze">Bihar</option>
                                            <option value="Chhattisgarh" class="main-font fze">Chhattisgarh</option>
                                            <option value="Goa" class="main-font fze">Goa</option>
                                            <option value="Gujarat" class="main-font fze">Gujarat</option>
                                            <option value="Haryana" class="main-font fze">Haryana</option>
                                            <option value="Himachal Pradesh" class="main-font fze">Himachal Pradesh</option>
                                            <option value="Jharkhand" class="main-font fze">Jharkhand</option>
                                            <option value="Karnataka" class="main-font fze">Karnataka</option>
                                            <option value="Kerala" class="main-font fze">Kerala</option>
                                            <option value="Madhya Pradesh" class="main-font fze">Madhya Pradesh</option>
                                            <option value="Maharashtra" class="main-font fze">Maharashtra</option>
                                            <option value="Manipur" class="main-font fze">Manipur</option>
                                            <option value="Meghalaya" class="main-font fze">Meghalaya</option>
                                            <option value="Mizoram" class="main-font fze">Mizoram</option>
                                            <option value="Nagaland" class="main-font fze">Nagaland</option>
                                            <option value="Odisha" class="main-font fze">Odisha</option>
                                            <option value="Punjab" class="main-font fze">Punjab</option>
                                            <option value="Rajasthan" class="main-font fze">Rajasthan</option>
                                            <option value="Sikkim" class="main-font fze">Sikkim</option>
                                            <option value="Tamil Nadu" class="main-font fze">Tamil Nadu</option>
                                            <option value="Telangana" class="main-font fze">Telangana</option>
                                            <option value="Tripura" class="main-font fze">Tripura</option>
                                            <option value="Uttar Pradesh" class="main-font fze">Uttar Pradesh</option>
                                            <option value="Uttarakhand" class="main-font fze">Uttarakhand</option>
                                            <option value="West Bengal" class="main-font fze">West Bengal</option>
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
                                                <label for="old-class-tenschoolorinstitution" class="form-label fze main-font text-capitalize">School/Institution</label>
                                                <input type="text" class="form-control shadow-none" id="old-class-tenschoolorinstitution" name="old-class-tenschoolorinstitution">
                                            </div>
                                            <div class="col-md-6 ps-1">
                                                <label for="old-class-tenboardorcouncil" class="form-label fze main-font text-capitalize">board/council</label>
                                                <input type="text" class="form-control shadow-none" id="old-class-tenboardorcouncil" name="old-class-tenboardorcouncil">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 pe-1">
                                                <label for="old-class-tenfullmarks" class="form-label fze main-font text-capitalize">full marks</label>
                                                <input type="text" class="form-control shadow-none" id="old-class-tenfullmarks" name="old-class-tenfullmarks">
                                            </div>
                                            <div class="col-md-6 ps-1">
                                                <label for="old-class-tenmarksobtained" class="form-label fze main-font text-capitalize">marks obtained</label>
                                                <input type="text" class="form-control shadow-none" id="old-class-tenmarksobtained" name="old-class-tenmarksobtained">
                                            </div>
                                            <div class="col-md-12">
                                                <label for="old-class-tensupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                <input accept=".pdf, .jpg, .jpeg, .png" type="file" class="form-control shadow-none" id="old-class-tensupporteddocument" name="old-class-tensupporteddocument">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 ps-1">
                                <button type="button" class="btn w-100 py-2 border shadow-none text-capitalize fze main-font d-flex justify-content-between align-items-center  class-twelvethdetails">
                                    class 12th details
                                    <i class="fa-solid fa-plus ms-2"></i>
                                </button>
                                <div class="card border-top-0 class-twelvethdetails-form" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 pe-1">
                                                <label for="old-class-twschoolinstitution" class="form-label fze main-font text-capitalize">School/Institution</label>
                                                <input type="text" class="form-control shadow-none" id="old-class-twschoolinstitution" name="old-class-twschoolinstitution">
                                            </div>
                                            <div class="col-md-6 ps-1">
                                                <label for="old-class-twboardorcouncil" class="form-label fze main-font text-capitalize">board/council</label>
                                                <input type="text" class="form-control shadow-none" id="old-class-twboardorcouncil" name="old-class-twboardorcouncil">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 pe-1">
                                                <label for="old-class-twfullmarks" class="form-label fze main-font text-capitalize">full marks</label>
                                                <input type="number" class="form-control shadow-none" id="old-class-twfullmarks" name="old-class-twfullmarks">
                                            </div>
                                            <div class="col-md-6 ps-1">
                                                <label for="old-class-twmarksobtained" class="form-label fze main-font text-capitalize">marks obtained</label>
                                                <input type="number" class="form-control shadow-none" id="old-class-twmarksobtained" name="old-class-twmarksobtained">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label for="old-class-twsupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                <input accept=".pdf, .jpg, .jpeg, .png" type="file" class="form-control shadow-none" id="old-class-twsupporteddocument" name="old-class-twsupporteddocument">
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
                                                <label for="old-class-professionalinstitution" class="form-label fze main-font text-capitalize">College/Institution</label>
                                                <input type="text" class="form-control shadow-none" id="old-class-professionalinstitution" name="old-class-professionalinstitution">
                                            </div>
                                            <div class="col-md-6 ps-1">
                                                <label for="old-class-professionalboard" class="form-label fze main-font text-capitalize">University/Board/Council</label>
                                                <input type="text" class="form-control shadow-none" id="old-class-professionalboard" name="old-class-professionalboard">
                                            </div>
                                            <div class="col-md-6 pe-1">
                                                <label for="old-class-professionalfullmarks" class="form-label fze main-font text-capitalize">Full Marks</label>
                                                <input type="text" class="form-control shadow-none" id="old-class-professionalfullmarks" name="old-class-professionalfullmarks">
                                            </div>
                                            <div class="col-md-6 ps-1">
                                                <label for="old-class-professionalmarksobtained" class="form-label fze main-font text-capitalize">Marks Obtained</label>
                                                <input type="text" class="form-control shadow-none" id="old-class-professionalmarksobtained" name="old-class-professionalmarksobtained">
                                            </div>
                                            <div class="col-md-12">
                                                <label for="old-class-professionalsupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                <input type="file" accept=".pdf, .jpg, .jpeg, .png" class="form-control shadow-none" id="old-class-professionalsupporteddocument" name="old-class-professionalsupporteddocument">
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
                                            <label for="applicant-transaction-id" class="form-label text-capitalize fze main-font">transaction id</label>
                                            <input type="text" class="form-control shadow-none" id="applicant-transaction-id" name="applicant-transaction-id">
                                        </div>
                                        <div>
                                            <label for="applicant-transaction-supported-document" class="form-label text-capitalize fze main-font">supported document</label>
                                            <input type="file" accept=".pdf" class="form-control" id="applicant-transaction-supported-document" name="applicant-transaction-supported-document">
                                        </div>
                                    </div>
                                </div>
                                <div class="card old-applicant-payment-mode-offline border-top-0" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                    <div class="card-body">
                                        <div class="applicant-payment-offline-show-result"></div>
                                        <label for="applicant-transaction-supported-document-offline" class="form-label text-capitalize fze main-font">supported document</label>
                                        <input type="file" accept=".pdf" class="form-control" id="applicant-transaction-supported-document-offline" name="applicant-transaction-supported-document-offline">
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