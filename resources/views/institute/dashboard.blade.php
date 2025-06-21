<x-DefaultLayout subheading="Institute Dashboard">
    <main class="vh-100 w-100">
        <div class="row h-100 w-100">
            <div class="col-md-2 shadow pt-4">
                <div class="d-flex justify-content-center align-items-center mb-2">
                    <img src="https://img.freepik.com/free-vector/blue-circle-with-white-user_78370-4707.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid&w=740" alt="centre-name" class="rounded-circle" style="height: 10vh; width: 10vh;">
                </div>
                <h5 class="fze main-font text-capitalize text-center mb-2 fw-semibold">{{ $instituteDocuments->institute_name }}</h5>
                <p class="text-center mb-4 text-capitalize fze main-font font-500">institute panel</p>
                <div class="nav flex-column nav-pills px-4" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link font-500 active text-capitalize main-font fze" id="v-pills-dashboard-tab" data-bs-toggle="pill" data-bs-target="#v-pills-dashboard" type="button" role="tab" aria-controls="v-pills-dashboard" aria-selected="true">dashboard</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-students-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-students" type="button" role="tab" aria-controls="v-pills-new-students" aria-selected="false">new students admission</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-students-view-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-students-view" type="button" role="tab" aria-controls="v-pills-new-students-view" aria-selected="false">new students view</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-students-marks-entry-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-students-marks-entry-view" type="button" role="tab" aria-controls="v-pills-new-students-marks-entry-view" aria-selected="false">marks entry - new</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-students-download-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-students-download-view" type="button" role="tab" aria-controls="v-pills-new-students-download-view" aria-selected="false">download - new</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-old-site-old-student-tab" data-bs-toggle="pill" data-bs-target="#v-pills-old-site-old-students-view" type="button" role="tab" aria-controls="v-pills-old-site-old-students-view" aria-selected="false">old site old student view</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-old-student-admission-tab" data-bs-toggle="pill" data-bs-target="#v-pills-old-students-admisiion-view" type="button" role="tab" aria-controls="v-pills-old-students-admisiion-view" aria-selected="false">old students admission</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-old-student-admission-view-tab" data-bs-toggle="pill" data-bs-target="#v-pills-old-students-admisiion-table-view" type="button" role="tab" aria-controls="v-pills-old-students-admisiion-table-view" aria-selected="false">old students view</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-old-student-marks-entry-tab" data-bs-toggle="pill" data-bs-target="#v-pills-old-students-marks-entry-table-view" type="button" role="tab" aria-controls="v-pills-old-students-marks-entry-table-view" aria-selected="false">old students marks entry</button>
                </div>
            </div>
            <div class="col-md-10 vh-100 overflow-auto">
                <div class="tab-content vh-100 p-3" id="v-pills-tabContent">
                    <div class="tab-pane fade show active" id="v-pills-dashboard" role="tabpanel" aria-labelledby="v-pills-dashboard-tab" tabindex="0">...</div>
                    <div class="tab-pane fade h-100" id="v-pills-new-students" role="tabpanel" aria-labelledby="v-pills-new-students-tab" tabindex="0">
                        <div class="online-application-view-data h-100">
                            <div class="container-fluid h-100 d-flex justify-content-center align-items-center">
                                <div class="card shadow border-0 w-100">
                                    <div class="card-body">
                                        <div class="row h-100">
                                            <div class="col-md-3 pt-3">
                                                <div class="d-flex justify-content-center align-items-center pt-2">
                                                    <img src="https://img.freepik.com/free-vector/blue-circle-with-white-user_78370-4707.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid&w=740" alt="web-site-logo" style="width: 10vh; height: 10vh;">
                                                </div>
                                                <h5 class="text-uppercase fze-2 fw-bold main-font text-center mt-3">student application</h5>
                                                <ul class="list-group mt-5 px-3">
                                                    <li class="list-group-item text-capitalize personal-details-li border-0 student-application-list rounded-2 mb-2">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <p class="main-font font-500 fze">personal details</p>
                                                            <i class="bi bi-plus main-font fze font-500"></i>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item text-capitalize border-0 academic-details-li rounded-2 mb-2 bg-transparent">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <p class="main-font font-500 fze">academic details</p>
                                                            <i class="bi bi-plus main-font fze font-500"></i>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item text-capitalize border-0 payment-details-li rounded-2 mb-2 bg-transparent">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <p class="main-font font-500 fze">payment details</p>
                                                            <i class="bi bi-plus main-font fze font-500"></i>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-md-9 ps-2">
                                                <div class="personal-details-form">
                                                    <form id="personal-details-form-show" enctype="multipart/form-data" class="pt-2">
                                                        @csrf
                                                        <div class="row">
                                                            <div class="personal-details-form-show-result"></div>
                                                            <div class="col-md-6 pe-1">
                                                                <label for="applicant-first-name" class="form-label text-capitalize main-font fze mb-0">first name</label>
                                                                <input type="text" class="form-control shadow-none main-font fze" id="applicant-first-name" name="applicant-first-name" placeholder="Enter First Name">
                                                            </div>
                                                            <div class="col-md-6 ps-1">
                                                                <label for="applicant-last-name" class="form-label text-capitalize main-font fze mb-0">last name</label>
                                                                <input type="text" class="form-control shadow-none main-font fze" id="applicant-last-name" name="applicant-last-name" placeholder="Enter Last Name">
                                                            </div>
                                                            <div class="col-md-6 pe-1">
                                                                <label for="applicant-father-name" class="form-label text-capitalize main-font fze mb-0">father's name</label>
                                                                <input type="text" class="form-control shadow-none main-font fze" id="applicant-father-name" name="applicant-father-name" placeholder="Enter Father's Name">
                                                            </div>
                                                            <div class="col-md-6 ps-1">
                                                                <label for="applicant-mother-name" class="form-label text-capitalize main-font fze mb-0">mother's name</label>
                                                                <input type="text" class="form-control shadow-none main-font fze" id="applicant-mother-name" name="applicant-mother-name" placeholder="Enter Mother's Name">
                                                            </div>
                                                            <div class="col-md-6 ps-1">
                                                                <label for="applicant-mobile-no" class="form-label text-capitalize main-font fze mb-0">mobile no.</label>
                                                                <input type="number" class="form-control shadow-none main-font fze" id="applicant-mobile-no" name="applicant-mobile-no" placeholder="Enter Mobile No.">
                                                            </div>
                                                            <div class="col-md-6 ps-1">
                                                                <label for="applicant-email-id" class="form-label text-capitalize main-font fze mb-0">email id</label>
                                                                <input type="email" class="form-control shadow-none main-font fze" id="applicant-email-id" name="applicant-email-id" placeholder="Enter Email Id">
                                                            </div>
                                                            <div class="col-md-6 ps-1">
                                                                <input type="number" class="form-control shadow-none main-font fze" id="applicant-aadhaar-no" name="applicant-aadhaar-no" placeholder="Enter Aadhaar Number">
                                                            </div>
                                                            <div class="col-md-6 ps-1">
                                                                <select id="applicant-caste" name="applicant-caste" class="form-select shadow-none main-font fze">
                                                                    <option value="" class="main-font fze text-capitalize">Choose Category</option>
                                                                    <option value="Unreversed" class="main-font fze">Unreversed</option>
                                                                    <option value="SC" class="main-font fze">SC</option>
                                                                    <option value="ST" class="main-font fze">ST</option>
                                                                    <option value="OBC" class="main-font fze">OBC</option>
                                                                    <option value="Economically Weaker Section" class="main-font fze">Economically Weaker Section</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 ps-1 my-2">
                                                                <select id="applicant-gender" name="applicant-gender" class="form-select shadow-none main-font fze">
                                                                    <option value="" class="main-font fze text-capitalize">Choose Gender</option>
                                                                    <option value="Male" class="main-font fze">Male</option>
                                                                    <option value="Female" class="main-font fze">Female</option>
                                                                    <option value="Others" class="main-font fze">Others</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 ps-1 my-2">
                                                                <select id="applicant-religion" name="applicant-religion" class="form-select shadow-none main-font fze">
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
                                                            <div class="col-md-6 ps-1 mb-2">
                                                                <select id="applicant-physicallychallenged" name="applicant-physicallychallenged" class="form-select shadow-none main-font fze">
                                                                    <option value="" class="main-font fze text-capitalize">Physically Challenged?</option>
                                                                    <option value="Yes" class="main-font fze">Yes</option>
                                                                    <option value="No" class="main-font fze">No</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 ps-1 mb-2">
                                                                <select id="applicant-blood-grp" name="applicant-blood-grp" class="form-select shadow-none main-font fze">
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
                                                            <div class="col-md-6 ps-1">
                                                                <select id="applicant-course-department" name="applicant-course-department" class="form-select shadow-none main-font fze">
                                                                    <option value="" class="main-font fze text-capitalize">Choose Department</option>
                                                                    @forelse($allDepartments as $department)
                                                                    <option value="{{ $department->academic_department_name }}" class="text-capitalize main-font fze">{{ $department->academic_department_name }}</option>
                                                                    @empty
                                                                    <option value="" class="text-capitalize main-font fze">no department found</option>
                                                                    @endforelse
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 ps-1">
                                                                <select id="applicant-course" name="applicant-course" class="form-select shadow-none main-font fze">
                                                                    <option value="" class="main-font fze text-capitalize">Choose Department First</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 ps-1">
                                                                <select id="applicant-session" name="applicant-session" class="form-select shadow-none main-font fze">
                                                                    <option value="" class="main-font fze text-capitalize">Choose Session</option>

                                                                    @php
                                                                    $currentYear = \Carbon\Carbon::now()->year;
                                                                    $years = [];

                                                                    for ($year = 2022; $year <= $currentYear; $year++) {
                                                                        $years[]=$year;
                                                                        }
                                                                        @endphp

                                                                        @foreach($years as $year)
                                                                        <option value="{{ $year }}" class="main-font fze text-capitalize">{{ $year }}</option>
                                                                        @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 ps-1">
                                                                <select id="applicant-months" name="applicant-months" class="form-select shadow-none main-font fze">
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
                                                            <div class="col-md-4 mb-2">
                                                                <select id="applicant-nationality" name="applicant-nationality" class="form-select shadow-none main-font fze">
                                                                    <option value="" class="main-font fze text-capitalize">Choose Nationality</option>
                                                                    <option value="Indian" class="main-font fze">Indian</option>
                                                                    <option value="Nepal" class="main-font fze">Nepal</option>
                                                                    <option value="Bangladesh" class="main-font fze">Bangladesh</option>
                                                                    <option value="Others" class="main-font fze">Others</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4 px-2 mb-2">
                                                                <input type="text" class="form-control shadow-none main-font fze" id="applicant-centre" name="applicant-centre" value="{{ $instituteDocuments->institute_name }}" readonly>
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <div class="input-group">
                                                                    <span class="input-group-text main-font fze" id="dob">DOB</span>
                                                                    <input type="date" class="form-control shadow-none main-font" id="applicant-dob" name="applicant-dob" aria-describedby="dob">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 ps-1 mb-2">
                                                                <div class="input-group">
                                                                    <span class="input-group-text main-font fze" id="profile">Profile</span>
                                                                    <input type="file" class="form-control shadow-none main-font" id="applicant-profile-img" name="applicant-profile-img" aria-describedby="profile">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 ps-1 mb-2">
                                                                <div class="input-group">
                                                                    <span class="input-group-text main-font fze" id="applicantAadhaar">Aadhaar</span>
                                                                    <input type="file" class="form-control shadow-none main-font" id="applicant-aadhaar-img" accept=".pdf" name="applicant-aadhaar-img" aria-describedby="applicantAadhaar">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 ps-1">
                                                                <div class="row">
                                                                    <div class="col-md-3 pe-1">
                                                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="Village" aria-label="Village" id="applicant-village" name="applicant-village">
                                                                    </div>
                                                                    <div class="col-md-3 pe-1">
                                                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="Post" aria-label="Post" id="applicant-post" name="applicant-post">
                                                                    </div>
                                                                    <div class="col-md-3 pe-1">
                                                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="City" aria-label="City" id="applicant-city" name="applicant-city">
                                                                    </div>
                                                                    <div class="col-md-3 pe-1">
                                                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="District" aria-label="District" id="applicant-district" name="applicant-district">
                                                                    </div>
                                                                    <div class="col-md-4 pe-1 mt-2">
                                                                        <input type="text" class="form-control shadow-none fze main-font" placeholder="Pin" aria-label="Zip" id="applicant-zip" name="applicant-zip">
                                                                    </div>
                                                                    <div class="col-md-4 pe-1 mt-2">
                                                                        <select id="applicant-state" name="applicant-state" class="form-select shadow-none main-font fze">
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
                                                                    <div class="col-md-4 mt-2">
                                                                        <button type="submit" class="btn shadow-none btn-outline-success fze text-capitalize w-100">save & next</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="academic-details-form">
                                                    <div class="row align-items-baseline">
                                                        <form id="academic-basic-details-form-view" class="p-2 border rounded-2" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row align-items-baseline">
                                                                <div class="academic-basic-details-form-view-result"></div>
                                                                <div class="col-md-6 pe-1">
                                                                    <button type="button" class="btn w-100 py-2 border shadow-none text-capitalize fze main-font d-flex justify-content-between align-items-center class-tenthdetails">
                                                                        class 10th details
                                                                        <i class="fa-solid fa-plus ms-2"></i>
                                                                    </button>
                                                                    <div class="card border-top-0 class-tenthdetails-form" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <div class="col-md-6 pe-1">
                                                                                    <label for="applicant-class-tenschoolorinstitution" class="form-label fze main-font text-capitalize">School/Institution</label>
                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-tenschoolorinstitution" name="applicant-class-tenschoolorinstitution">
                                                                                </div>
                                                                                <div class="col-md-6 ps-1">
                                                                                    <label for="applicant-class-tenboardorcouncil" class="form-label fze main-font text-capitalize">board/council</label>
                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-tenboardorcouncil" name="applicant-class-tenboardorcouncil">
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-md-6 pe-1">
                                                                                    <label for="applicant-class-tenfullmarks" class="form-label fze main-font text-capitalize">full marks</label>
                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-tenfullmarks" name="applicant-class-tenfullmarks">
                                                                                </div>
                                                                                <div class="col-md-6 ps-1">
                                                                                    <label for="applicant-class-tenmarksobtained" class="form-label fze main-font text-capitalize">marks obtained</label>
                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-tenmarksobtained" name="applicant-class-tenmarksobtained">
                                                                                </div>
                                                                                <div class="col-md-12">
                                                                                    <label for="applicant-class-tensupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                                                    <input accept=".pdf, .jpg, .jpeg, .png" type="file" class="form-control shadow-none" id="applicant-class-tensupporteddocument" name="applicant-class-tensupporteddocument">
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
                                                                                    <label for="applicant-class-twschoolinstitution" class="form-label fze main-font text-capitalize">School/Institution</label>
                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-twschoolinstitution" name="applicant-class-twschoolinstitution">
                                                                                </div>
                                                                                <div class="col-md-6 ps-1">
                                                                                    <label for="applicant-class-twboardorcouncil" class="form-label fze main-font text-capitalize">board/council</label>
                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-twboardorcouncil" name="applicant-class-twboardorcouncil">
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-md-6 pe-1">
                                                                                    <label for="applicant-class-twfullmarks" class="form-label fze main-font text-capitalize">full marks</label>
                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-twfullmarks" name="applicant-class-twfullmarks">
                                                                                </div>
                                                                                <div class="col-md-6 ps-1">
                                                                                    <label for="applicant-class-twmarksobtained" class="form-label fze main-font text-capitalize">marks obtained</label>
                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-twmarksobtained" name="applicant-class-twmarksobtained">
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-md-12">
                                                                                    <label for="applicant-class-twsupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                                                    <input accept=".pdf, .jpg, .jpeg, .png" type="file" class="form-control shadow-none" id="applicant-class-twsupporteddocument" name="applicant-class-twsupporteddocument">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <button type="submit" class="btn shadow-none btn-outline-success fze text-capitalize float-end mt-2">save & next</button>
                                                            </div>
                                                        </form>
                                                        <form id="academic-pg-details-form-view" class="p-2 border rounded-2" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="academic-pg-details-form-view-result"></div>
                                                            <div class="col-md-12 mt-2">
                                                                <button type="button" class="btn w-100 py-2 border shadow-none text-capitalize fze main-font d-flex justify-content-between align-items-center professional-course">
                                                                    For Graduation/Professional Diploma/PG Diploma
                                                                    <i class="fa-solid fa-plus ms-2"></i>
                                                                </button>
                                                                <div class="card border-top-0 professional-course-form" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6 pe-1">
                                                                                <label for="applicant-class-professionalinstitution" class="form-label fze main-font text-capitalize">College/Institution</label>
                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-professionalinstitution" name="applicant-class-professionalinstitution">
                                                                            </div>
                                                                            <div class="col-md-6 ps-1">
                                                                                <label for="applicant-class-professionalboard" class="form-label fze main-font text-capitalize">University/Board/Council</label>
                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-professionalboard" name="applicant-class-professionalboard">
                                                                            </div>
                                                                            <div class="col-md-6 pe-1">
                                                                                <label for="applicant-class-professionalfullmarks" class="form-label fze main-font text-capitalize">Full Marks</label>
                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-professionalfullmarks" name="applicant-class-professionalfullmarks">
                                                                            </div>
                                                                            <div class="col-md-6 ps-1">
                                                                                <label for="applicant-class-professionalmarksobtained" class="form-label fze main-font text-capitalize">Marks Obtained</label>
                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-professionalmarksobtained" name="applicant-class-professionalmarksobtained">
                                                                            </div>
                                                                            <div class="col-md-12">
                                                                                <label for="applicant-class-professionalsupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                                                <input type="file" accept=".pdf, .jpg, .jpeg, .png" class="form-control shadow-none" id="applicant-class-professionalsupporteddocument" name="applicant-class-professionalsupporteddocument">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <button type="submit" class="btn shadow-none btn-outline-success fze text-capitalize w-100 mt-2">save & next</button>
                                                        </form>
                                                    </div>
                                                </div>
                                                <div class="payment-details-form">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="card bg-transparent w-100">
                                                                <div class="card-body d-flex justify-content-between align-items-center">
                                                                    <p class="text-capitalize fze main-font">payment status</p>
                                                                    <div class="d-flex justify-content-end align-items-center">
                                                                        <button type="button" class="btn btn-success applicant-payment-done text-capitalize fze px-2 me-2 border-0 shadow-none">done</button>
                                                                        <a href="javascript:void(0)" class="btn btn-warning text-capitalize fze px-2">pending</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="card applicant-payment-mode border-top-0" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                <div class="card-body">
                                                                    <div class="row align-items-center">
                                                                        <div class="col-md-6 pe-1">
                                                                            <p class="text-capitalize fze main-font">payment mode</p>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <div class="float-end">
                                                                                <button type="button" class="btn btn-info text-capitalize shadow-none border-0 fze me-2 applicant-payment-mode-online-form">online</button>
                                                                                <button type="button" class="btn btn-primary shadow-none text-capitalize border-0 fze applicant-payment-mode-offline-form">offline</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="card applicant-payment-mode-online border-top-0" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                <div class="card-body">
                                                                    <form id="applicant-payment-online" enctype="multipart/form-data">
                                                                        @csrf
                                                                        <div class="applicant-transaction-online-show-result"></div>
                                                                        <div class="mb-3">
                                                                            <label for="applicant-transaction-id" class="form-label text-capitalize fze main-font">transaction id</label>
                                                                            <input type="text" class="form-control shadow-none" id="applicant-transaction-id" name="applicant-transaction-id">
                                                                        </div>
                                                                        <div>
                                                                            <label for="applicant-transaction-supported-document" class="form-label text-capitalize fze main-font">supported document</label>
                                                                            <input type="file" class="form-control" id="applicant-transaction-supported-document" name="applicant-transaction-supported-document">
                                                                        </div>
                                                                        <button type="submit" class="text-capitalize fze w-100 mt-2 btn btn-outline-success shadow-none">save</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                            <div class="card applicant-payment-mode-offline border-top-0" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                <div class="card-body">
                                                                    <form id="applicant-payment-offline" enctype="multipart/form-data">
                                                                        @csrf
                                                                        <div class="applicant-payment-offline-show-result"></div>
                                                                        <label for="applicant-transaction-supported-document-offline" class="form-label text-capitalize fze main-font">supported document</label>
                                                                        <input type="file" class="form-control" id="applicant-transaction-supported-document-offline" name="applicant-transaction-supported-document-offline">
                                                                        <button type="submit" class="text-capitalize fze w-100 mt-2 btn btn-outline-success shadow-none">save</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-new-students-view" role="tabpanel" aria-labelledby="v-pills-new-students-view-tab" tabindex="0">
                        <div class="id-card-view-data h-100">
                            <div class="card border-0 bg-light shadow w-100 overflow-auto">
                                <div class="card-body" style="width: 120vw;">
                                    <div class="result-centre-admission-table"></div>
                                    <table class="table table-bordered table-hover table-striped table-responsive p-2 admin-application-table">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="text-capitalize fze main-font">sl. no.</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">application no</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">enrollment no</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">name</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">father name</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">mother name</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">mobile no</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">department</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">course</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">applied month</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">session</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($instituteStudents as $student)
                                            <tr>
                                                <th scope="row" class="text-capitalize fze main-font">{{ $loop->iteration }}</th>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->application_no }}</td>
                                                <td class="text-capitalize fze main-font text-center">
                                                    @if($student->status == 'approved')
                                                    {{ $student->applicant_enrollment_no }}
                                                    @elseif($student->status == 'reject')
                                                    <span class="badge text-bg-danger text-capitalize">rejected</span>
                                                    @else
                                                    <span class="badge text-bg-primary text-capitalize">Approved pending!</span>
                                                    @endif
                                                </td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_father_name }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_mother_name }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_mobile_no }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_department }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_month }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_session }}</td>
                                                <td class="text-capitalize fze main-font text-center d-flex justify-content-center align-items-center">
                                                    <a href="javascript:void(0)" data-id="{{ $student->application_no }}" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Approve Student" class="btn web-btn-2 shadow-none border-0 no-radius w-100 fze me-2 approved-btn"><i class="fa-solid fa-check"></i></a>
                                                    <a href="javascript:void(0)" data-id="{{ $student->application_no }}" data-bs-toggle="modal" data-bs-target="#reject-online-studentmodal" class="btn btn-outline-warning shadow-none no-radius w-100 fze me-2 reject-btn"><i class="fa-solid fa-xmark" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Reject Student"></i></a>
                                                    <a href="javascript:void(0)" data-id="{{ $student->application_no }}" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Delete Student" class="btn btn-outline-danger shadow-none no-radius w-100 fze delete-btn"><i class="fa-solid fa-trash"></i></a>
                                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal-{{ $student->application_no }}" class="btn btn-outline-info shadow-none no-radius w-100 fze ms-2"><i class="fa-solid fa-eye" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="View Details"></i></a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <th scope="row" class="text-capitalize fze main-font">null</th>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @forelse($instituteStudents as $data)
                            <div class="modal fade rounded-0" id="modal-{{ $data->application_no }}" tabindex="-1" aria-labelledby="modal-{{ $data->application_no }}Label" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fze fw-semibold main-font text-capitalize" id="modal-{{ $data->application_no }}Label">View details of {{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}</h1>
                                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table table-bordered table-hover table-striped table-responsive">
                                                <tbody>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">aadhaar no: {{ $data->applicant_aadhaar_no }}</td>
                                                        <td class="text-capitalize main-font fze">caste: {{ $data->applicant_caste }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">gender: {{ $data->applicant_gender }}</td>
                                                        <td class="text-capitalize main-font fze">religion: {{ $data->applicant_religion }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">physical challenged?</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_physicallychallenged }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">blood group</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_blood_grp }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">department</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_course_department }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">course name</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_course }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">session</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_course_session }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">month</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_course_month }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">nationality</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_nationality }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">DOB</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_dob }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">village</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_village }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">post</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_post }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">city</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_city }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">district</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_district }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">pincode</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_zip }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">state</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->applicant_state }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-capitalize main-font fze">institute name</td>
                                                        <td class="text-capitalize main-font fze">{{ $data->institute_name }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="modal fade" id="modal-demo" tabindex="-1" aria-labelledby="modal-demoLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="modal-demoLabel">Modal title</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            ...
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary">Save changes</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-new-students-marks-entry-view" role="tabpanel" aria-labelledby="v-pills-new-students-marks-entry-tab" tabindex="0">
                        <div class="nav-admin-marksentry-view h-100">
                            <div class="card border-0 bg-light shadow w-100 overflow-auto">
                                <div class="card-body" style="width: 100vw;">
                                    <table class="table table-bordered table-hover table-striped table-responsive p-2 admin-application-table">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="text-capitalize fze main-font">sl. no.</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">application no</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">enrollment no</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">name</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">mobile no</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">department</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">course</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">applied month</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">session</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($instituteStudents as $student)
                                            @if($student->status == 'approved')
                                            <tr>
                                                <th scope="row" class="text-capitalize fze main-font">{{ $loop->iteration }}</th>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->application_no }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_enrollment_no }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_mobile_no }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_department }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_month }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_session }}</td>
                                                <td class="text-capitalize fze main-font text-center">
                                                    <a href="{{ route('marksheet-edit-institute', $student->applicant_enrollment_no) }}" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-file-invoice"></i></a>
                                                </td>
                                            </tr>
                                            @endif
                                            @empty
                                            <tr>
                                                <th scope="row" class="text-capitalize fze main-font">null</th>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                                <td class="text-capitalize fze main-font">null</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-new-students-download-view" role="tabpanel" aria-labelledby="v-pills-new-students-download-tab" tabindex="0">
                        <div class="card border-0 bg-light shadow w-100">
                            <div class="card-body">
                                <table class="table table-bordered table-hover table-striped table-responsive p-2 admin-application-table">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="text-capitalize fze main-font">sl. no.</th>
                                            <th scope="col" class="text-capitalize fze main-font text-center">application no</th>
                                            <th scope="col" class="text-capitalize fze main-font text-center">enrollment no</th>
                                            <th scope="col" class="text-capitalize fze main-font text-center">name</th>
                                            <th scope="col" class="text-capitalize fze main-font text-center">action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($instituteStudents as $student)
                                        @if($student->status == 'approved')
                                        <tr>
                                            <th scope="row" class="text-capitalize fze main-font">{{ $loop->iteration }}</th>
                                            <td class="text-capitalize fze main-font text-center">{{ $student->application_no }}</td>
                                            <td class="text-capitalize fze main-font text-center">{{ $student->applicant_enrollment_no }}</td>
                                            <td class="text-capitalize fze main-font text-center">{{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}</td>
                                            <td class="text-capitalize fze main-font d-flex justify-content-center align-items-center">
                                                <a href="{{ route('marksheet-show-institute', $student->applicant_enrollment_no) }}" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="View Marksheet First" target="_blank" class="btn btn-outline-primary shadow-none no-radius fze"><i class="fa-solid fa-sheet-plastic"></i></a>
                                            </td>
                                        </tr>
                                        @endif
                                        @empty
                                        <tr>
                                            <th scope="row" class="text-capitalize fze main-font">null</th>
                                            <td class="text-capitalize fze main-font">null</td>
                                            <td class="text-capitalize fze main-font">null</td>
                                            <td class="text-capitalize fze main-font">null</td>
                                            <td class="text-capitalize fze main-font">null</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-old-site-old-students-view" role="tabpanel" aria-labelledby="v-pills-old-site-old-student-tab" tabindex="0">
                        <div class="card border-0 shadow bg-light">
                            <div class="card-body">
                                <table class="table table-bordered table-hover table-striped table-responsive old-application-student-table">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="fze text-capitalize main-font text-center">sl. no.</th>
                                            <th scope="col" class="fze text-capitalize main-font text-center">admission number</th>
                                            <th scope="col" class="fze text-capitalize main-font text-center">enrollment number</th>
                                            <th scope="col" class="fze text-capitalize main-font text-center">profile</th>
                                            <th scope="col" class="fze text-capitalize main-font text-center">name</th>
                                            <th scope="col" class="fze text-capitalize main-font text-center">mobile no.</th>
                                            <th scope="col" class="fze text-capitalize main-font text-center">email</th>
                                            <th scope="col" class="fze text-capitalize main-font text-center">action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($oldstudents as $oldStudent)
                                        <tr>
                                            <th scope="row" class="fze text-capitalize main-font text-center">{{ $loop->iteration }}</th>
                                            <td class="fze text-capitalize main-font text-center">{{ $oldStudent->admission_no }}</td>
                                            <td class="fze text-capitalize main-font text-center">{{ $oldStudent->enrollment_number }}</td>
                                            <td class="fze text-capitalize main-font text-center">
                                                <a href="{{ 'https://globechealth.ac.in/assets/img/student/' . $oldStudent->profile }}" target="_blank"><i class="bi bi-person-square"></i></a>
                                            </td>
                                            <td class="fze text-capitalize main-font text-center">{{ $oldStudent->name }}</td>
                                            <td class="fze text-capitalize main-font text-center">{{ $oldStudent->mobile_no }}</td>
                                            <td class="fze main-font text-center">{{ $oldStudent->email_id }}</td>
                                            <td class="fze text-capitalize main-font text-center"></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-old-students-admisiion-view" role="tabpanel" aria-labelledby="v-pills-old-student-admission-tab" tabindex="0">
                        @include('institute.old-student-admission')
                    </div>
                    <div class="tab-pane fade" id="v-pills-old-students-admisiion-table-view" role="tabpanel" aria-labelledby="v-pills-old-student-admission-view-tab" tabindex="0">
                        @include('institute.old-student-admission-view')
                    </div>
                    <div class="tab-pane fade" id="v-pills-old-students-marks-entry-table-view" role="tabpanel" aria-labelledby="v-pills-old-student-marks-entry-tab" tabindex="0">
                        @include('institute.old-students-marks-entry')
                    </div>
                </div>
            </div>
        </div>
    </main>
    @include('institute.institute-popups')
    @section('extracss')
    <style>
        .nav .active {
            background-color: #FFCBC8 !important;
        }

        .online-application-view-data .list-group .list-group-item {
            cursor: pointer;
        }
    </style>
    @endsection
    @section('extrajs')
    @include('institute.institute-js')
    @endsection
    @section('extrajscdns')
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    @endsection
    @section('extracsscdns')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    @endsection
</x-DefaultLayout>