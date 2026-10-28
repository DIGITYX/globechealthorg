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
                            <input type="text" class="form-control shadow-none fze" id="s226-name" name="s226-name" pattern="^[A-Za-z.'\s-]+$" title="Name should contain only letters, spaces, dots, hyphens and apostrophes" oninput="this.value=this.value.replace(/[^A-Za-z.'\s-]/g,'')">
                        </div>
                        <div class="col-md-6 ps-1 mb-2">
                            <label for="s226-fathername" class="form-label text-capitalize main-font fze">father's name</label>
                            <input type="text" class="form-control shadow-none fze" id="s226-fathername" name="s226-fathername" pattern="^[A-Za-z.'\s-]+$" title="Father name should contain only letters, spaces, dots, hyphens and apostrophes" oninput="this.value=this.value.replace(/[^A-Za-z.'\s-]/g,'')">
                        </div>
                        <div class="col-md-6 pe-1 mb-2">
                            <label for="s226-mothername" class="form-label text-capitalize main-font fze">mother's name</label>
                            <input type="text" class="form-control shadow-none fze" id="s226-mothername" name="s226-mothername" pattern="^[A-Za-z.'\s-]+$" title="Mother name should contain only letters, spaces, dots, hyphens and apostrophes" oninput="this.value=this.value.replace(/[^A-Za-z.'\s-]/g,'')">
                        </div>
                        <div class="col-md-6 ps-1 mb-2">
                            <label for="s226-email" class="form-label text-capitalize main-font fze">email id</label>
                            <input type="email" class="form-control shadow-none fze" id="s226-email" name="s226-email">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label for="s226-mobile-number" class="form-label text-capitalize main-font fze">contact no.</label>
                            <input type="tel" class="form-control shadow-none fze" id="s226-mobile-number" name="s226-mobile-number" maxlength="10" pattern="[0-9]{10}" inputmode="numeric">
                        </div>
                        <div class="col-md-6 pe-1 mb-2">
                            <input type="tel" class="form-control shadow-none fze" id="s226-aadhaar-no" placeholder="Please enter your aadhaar number" name="s226-aadhaar-no" maxlength="12" pattern="[0-9]{12}" inputmode="numeric">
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
                                @forelse($oldDepartments226 as $department)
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
                            <input type="hidden" id="s226-course-duration" name="s226-course-duration">
                        </div>
                        <div class="col-md-6 pe-1 mb-2">
                            <select id="s226-session" name="s226-session" class="form-select shadow-none main-font fze">
                                <option value="" class="main-font fze text-capitalize">Choose Session</option>
                                @forelse($oldSessions226 as $session)
                                <option value="{{ $session->session_name }}" class="main-font fze text-capitalize">{{ $session->session_name }}</option>
                                @empty
                                <option value="" class="main-font fze text-capitalize">no session found</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="col-md-6 mb-2 ps-1">
                            <select id="s226-year" name="year" class="form-select shadow-none main-font fze">
                                <option value="" class="main-font fze text-capitalize">Choose Year</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2 ps-1">
                            <select id="s226-months" name="s226-months" class="form-select shadow-none main-font fze">
                                <option value="" class="main-font fze text-capitalize">Choose Months</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-2">
                            <div id="s226-fee-preview" class="mt-1" style="display:none;">
                                <div class="alert mb-0 py-2 px-3 fze main-font" id="s226-fee-preview-alert" role="alert">
                                    <i class="bi bi-currency-rupee me-1"></i>
                                    <strong>Course Fee: </strong>
                                    <span id="s226-fee-preview-amount"></span>
                                </div>
                            </div>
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
                            <input type="text" class="form-control shadow-none main-font fze" id="s226-centre" name="s226-centre" value="{{ $instituteDocuments->institute_name }}" readonly>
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
                                <input type="file" class="form-control shadow-none main-font" id="s226-profile-img" name="s226-profile-img" aria-describedby="profile" accept=".jpg,.jpeg,.png,.gif" required>
                            </div>
                            <small class="text-muted fze main-font">Allowed: JPG, PNG, GIF | Max: 300KB (required)</small>
                        </div>
                        <x-admission-documents prefix="s226" />
                        <div class="col-md-12 mb-2">
                            <div class="input-group">
                                <span class="input-group-text main-font fze" id="applicantAadhaar">Aadhaar</span>
                                <input type="file" class="form-control shadow-none main-font" id="s226-aadhaar-img" accept=".pdf" name="s226-aadhaar-img" aria-describedby="applicantAadhaar">
                            </div>
                            <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>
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
                                    <input type="text" maxlength="6" class="form-control shadow-none fze main-font" placeholder="Pin" aria-label="Zip" id="s226-zip" name="s226-zip">
                                </div>
                                <div class="col-md-6 pe-1 mt-2">
                                    <select id="s226-state" name="s226-state" class="form-select shadow-none main-font fze">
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
                                            <input accept=".pdf" type="file" class="form-control shadow-none" id="s226-class-tensupporteddocument" name="s226-class-tensupporteddocument">
                                            <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>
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
                                            <input accept=".pdf" type="file" class="form-control shadow-none" id="s226-class-twsupporteddocument" name="s226-class-twsupporteddocument">
                                            <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>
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
                                            <input type="file" accept=".pdf" class="form-control shadow-none" id="s226-class-professionalsupporteddocument" name="s226-class-professionalsupporteddocument">
                                            <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>
                                        </div>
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
