<!-- Institute Old Student Edit Modal -->
<div class="modal fade" id="instOldStudentEditModal" tabindex="-1" aria-labelledby="instOldStudentEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
            <!-- Header -->
            <div class="modal-header" style="background: linear-gradient(135deg, {{ brand('primary', '#7a0202') }} 0%, #5a0101 100%); border-bottom: none; padding: 1.2rem 1.5rem;">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-pencil-square" style="color: {{ brand('primary', '#7a0202') }}; font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fze main-font fw-bold mb-0" id="instOldStudentEditModalLabel" style="color: #fff !important;">Edit Old Student Application</h5>
                        <small class="fze text-white" id="inst-old-edit-modal-subtitle">Pending Application</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" style="background-color: #FFF9F9; padding: 1.5rem;">
                <!-- Loading Spinner -->
                <div id="inst-old-edit-modal-loading" class="text-center py-5" style="display: none;">
                    <div class="spinner-border" style="color: {{ brand('primary', '#7a0202') }}; width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="fze main-font text-muted mt-2 mb-0">Loading student details...</p>
                </div>
                <div id="inst-old-edit-modal-body-content" style="display:none;">
                    <div class="edit-old-student-result mb-3"></div>
                    <form id="inst-old-edit-student-form">
                        @csrf
                        <input type="hidden" name="old-student-id" id="inst-old-edit-student-id">

                        <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-person me-2"></i>personal details</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">full name</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-name" name="old-name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">father's name</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-fathername" name="old-fathername">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">mother's name</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-mothername" name="old-mothername">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">mobile no</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-mobile" name="old-mobile-number">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">email</label>
                                <input type="email" class="form-control shadow-none fze main-font" id="inst-old-edit-email" name="old-email">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">aadhaar no</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-aadhaar" name="old-aadhaar-no">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">date of birth</label>
                                <input type="date" class="form-control shadow-none fze main-font" id="inst-old-edit-dob" name="old-dob">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">gender</label>
                                <select class="form-select shadow-none fze main-font" id="inst-old-edit-gender" name="old-gender">
                                    <option value="">Select</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">caste</label>
                                <select class="form-select shadow-none fze main-font" id="inst-old-edit-caste" name="old-caste">
                                    <option value="">Select</option>
                                    <option value="Unreversed">Unreversed</option>
                                    <option value="SC">SC</option>
                                    <option value="ST">ST</option>
                                    <option value="OBC">OBC</option>
                                    <option value="Economically Weaker Section">EWS</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">religion</label>
                                <select class="form-select shadow-none fze main-font" id="inst-old-edit-religion" name="old-religion">
                                    <option value="">Select</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Muslim">Muslim</option>
                                    <option value="Christian">Christian</option>
                                    <option value="Sikh">Sikh</option>
                                    <option value="Jain">Jain</option>
                                    <option value="Buddhist">Buddhist</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">blood group</label>
                                <select class="form-select shadow-none fze main-font" id="inst-old-edit-blood" name="old-blood-grp">
                                    <option value="">Select</option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">physically challenged</label>
                                <select class="form-select shadow-none fze main-font" id="inst-old-edit-physicallychallenged" name="old-physicallychallenged">
                                    <option value="">Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>

                        {{-- Course & Department Section --}}
                        <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:#F59B29;"><i class="bi bi-book me-2"></i>course &amp; department details</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">department</label>
                                <select class="form-select shadow-none fze main-font" id="inst-old-edit-department" name="old-course-department">
                                    <option value="">Select Department</option>
                                    @forelse($oldDepartments as $dept)
                                    <option value="{{ $dept->department }}">{{ $dept->department }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">course</label>
                                <select class="form-select shadow-none fze main-font" id="inst-old-edit-course" name="old-course">
                                    <option value="">Select Department First</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">session</label>
                                <select class="form-select shadow-none fze main-font" id="inst-old-edit-session" name="old-session">
                                    <option value="">Select Session</option>
                                    @forelse($oldSessions as $sess)
                                    <option value="{{ $sess->session_name }}">{{ $sess->session_name }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">year</label>
                                <select class="form-select shadow-none fze main-font" id="inst-old-edit-year" name="old-year">
                                    <option value="">Select Year</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">batch month</label>
                                <select class="form-select shadow-none fze main-font" id="inst-old-edit-batch" name="old-months">
                                    <option value="">Select Batch</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">nationality</label>
                                <select class="form-select shadow-none fze main-font" id="inst-old-edit-nationality" name="old-nationality">
                                    <option value="">Select</option>
                                    <option value="Indian">Indian</option>
                                    <option value="Nepal">Nepal</option>
                                    <option value="Bangladesh">Bangladesh</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                        </div>

                        <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:#0d6efd;"><i class="bi bi-mortarboard me-2"></i>academic details</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 10th school/institution</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-ten-school" name="old-class-tenschoolorinstitution">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 10th board/council</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-ten-board" name="old-class-tenboardorcouncil">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 10th full marks</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-ten-fullmarks" name="old-class-tenfullmarks">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 10th marks obtained</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-ten-obtained" name="old-class-tenmarksobtained">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 12th school/institution</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-tw-school" name="old-class-twschoolinstitution">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 12th board/council</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-tw-board" name="old-class-twboardorcouncil">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 12th full marks</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-tw-fullmarks" name="old-class-twfullmarks">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 12th marks obtained</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-tw-obtained" name="old-class-twmarksobtained">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">graduation/professional institution</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-prof-institution" name="old-class-professionalinstitution">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">university/board/council</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-prof-board" name="old-class-professionalboard">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">full marks</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-prof-fullmarks" name="old-class-professionalfullmarks">
                            </div>                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">marks obtained</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-prof-obtained" name="old-class-professionalmarksobtained">
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">class 10th supported document</label>
                                <input type="file" accept=".pdf" class="form-control shadow-none fze main-font" id="inst-old-edit-ten-doc" name="old-class-tensupporteddocument">
                                <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>
                                <div class="mt-1 fze main-font" id="inst-old-edit-current-ten-doc" style="display:none;"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">class 12th supported document</label>
                                <input type="file" accept=".pdf" class="form-control shadow-none fze main-font" id="inst-old-edit-tw-doc" name="old-class-twsupporteddocument">
                                <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>
                                <div class="mt-1 fze main-font" id="inst-old-edit-current-tw-doc" style="display:none;"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">graduation/professional supported document</label>
                                <input type="file" accept=".pdf" class="form-control shadow-none fze main-font" id="inst-old-edit-prof-doc" name="old-class-professionalsupporteddocument">
                                <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>
                                <div class="mt-1 fze main-font" id="inst-old-edit-current-prof-doc" style="display:none;"></div>
                            </div>
                        </div>

                        {{-- Documents are independent: each input replaces ONLY its
                             own file, and an untouched input keeps the file on
                             record — nothing has to be re-uploaded to save. --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">profile image</label>
                                <input type="file" accept=".jpg,.jpeg,.png,.gif" class="form-control shadow-none fze main-font" id="inst-old-edit-profile-img" name="old-profile-img">
                                <small class="text-muted fze main-font">Allowed: JPG, JPEG, PNG, GIF | Max: 300KB — leave empty to keep the current image</small>
                                <div class="mt-1 fze main-font" id="inst-old-edit-current-profile" style="display:none;"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">aadhaar document</label>
                                <input type="file" accept=".pdf" class="form-control shadow-none fze main-font" id="inst-old-edit-aadhaar-img" name="old-aadhaar-img">
                                <small class="text-muted fze main-font">Allowed: PDF — leave empty to keep the current document</small>
                                <div class="mt-1 fze main-font" id="inst-old-edit-current-aadhaar" style="display:none;"></div>
                            </div>
                        </div>


                        <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:#F59B29;"><i class="bi bi-geo-alt me-2"></i>address details</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">village</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-village" name="old-village">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">post</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-post" name="old-post">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">city</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-city" name="old-city">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">district</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-district" name="old-district">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">state</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-state" name="old-state">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">zip code</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-old-edit-zip" name="old-zip">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="modal-footer" style="background-color: #FFF9F9; border-top: 1px solid #ffcbc8; padding: 1rem 1.5rem;">
                <button type="button" class="btn fze main-font shadow-none" data-bs-dismiss="modal"
                    style="background-color: #6c757d; color:white; padding: 0.5rem 1.5rem;">
                    <i class="bi bi-x-lg me-1"></i>Cancel
                </button>
                <button type="submit" class="btn fze main-font shadow-none" id="inst-old-edit-student-submit-btn"
                    form="inst-old-edit-student-form"
                    style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); color:white; padding:0.5rem 1.5rem; border: none; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                    <i class="bi bi-check-lg me-1"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>
