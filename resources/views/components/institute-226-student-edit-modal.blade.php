<!-- Institute Student 22-26 Edit Modal -->
<div class="modal fade" id="instS226StudentEditModal" tabindex="-1" aria-labelledby="instS226StudentEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
            <!-- Header -->
            <div class="modal-header" style="background: linear-gradient(135deg, {{ brand('primary', '#7a0202') }} 0%, #5a0101 100%); border-bottom: none; padding: 1.2rem 1.5rem;">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-pencil-square" style="color: {{ brand('primary', '#7a0202') }}; font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fze main-font fw-bold mb-0" id="instS226StudentEditModalLabel" style="color: #fff !important;">Edit Student 22-26 Application</h5>
                        <small class="fze text-white" id="inst-s226-edit-modal-subtitle">Pending Application</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" style="background-color: #FFF9F9; padding: 1.5rem;">
                <!-- Loading Spinner -->
                <div id="inst-s226-edit-modal-loading" class="text-center py-5" style="display: none;">
                    <div class="spinner-border" style="color: {{ brand('primary', '#7a0202') }}; width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="fze main-font text-muted mt-2 mb-0">Loading student details...</p>
                </div>
                <div id="inst-s226-edit-modal-body-content" style="display:none;">
                    <div class="edit-s226-student-result mb-3"></div>
                    <form id="inst-s226-edit-student-form">
                        @csrf
                        <input type="hidden" name="s226-student-id" id="inst-s226-edit-student-id">

                        <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-person me-2"></i>personal details</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">full name</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-name" name="s226-name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">father's name</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-fathername" name="s226-fathername">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">mother's name</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-mothername" name="s226-mothername">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">mobile no</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-mobile" name="s226-mobile-number">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">email</label>
                                <input type="email" class="form-control shadow-none fze main-font" id="inst-s226-edit-email" name="s226-email">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">aadhaar no</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-aadhaar" name="s226-aadhaar-no">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">date of birth</label>
                                <input type="date" class="form-control shadow-none fze main-font" id="inst-s226-edit-dob" name="s226-dob">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">gender</label>
                                <select class="form-select shadow-none fze main-font" id="inst-s226-edit-gender" name="s226-gender">
                                    <option value="">Select</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">caste</label>
                                <select class="form-select shadow-none fze main-font" id="inst-s226-edit-caste" name="s226-caste">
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
                                <select class="form-select shadow-none fze main-font" id="inst-s226-edit-religion" name="s226-religion">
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
                                <select class="form-select shadow-none fze main-font" id="inst-s226-edit-blood" name="s226-blood-grp">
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
                        </div>

                        {{-- Course & Department Section --}}
                        <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:#F59B29;"><i class="bi bi-book me-2"></i>course &amp; department details</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">department</label>
                                <select class="form-select shadow-none fze main-font" id="inst-s226-edit-department" name="s226-course-department">
                                    <option value="">Select Department</option>
                                    @forelse($oldDepartments226 as $dept)
                                    <option value="{{ $dept->department }}">{{ $dept->department }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">course</label>
                                <select class="form-select shadow-none fze main-font" id="inst-s226-edit-course" name="s226-course">
                                    <option value="">Select Department First</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">session</label>
                                <select class="form-select shadow-none fze main-font" id="inst-s226-edit-session" name="s226-session">
                                    <option value="">Select Session</option>
                                    @forelse($oldSessions226 as $sess)
                                    <option value="{{ $sess->session_name }}">{{ $sess->session_name }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">year</label>
                                <select class="form-select shadow-none fze main-font" id="inst-s226-edit-year" name="s226-year">
                                    <option value="">Select Year</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">batch month</label>
                                <select class="form-select shadow-none fze main-font" id="inst-s226-edit-batch" name="s226-months">
                                    <option value="">Select Batch</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">nationality</label>
                                <select class="form-select shadow-none fze main-font" id="inst-s226-edit-nationality" name="s226-nationality">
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
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-ten-school" name="s226-class-tenschoolorinstitution">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 10th board/council</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-ten-board" name="s226-class-tenboardorcouncil">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 10th full marks</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-ten-fullmarks" name="s226-class-tenfullmarks">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 10th marks obtained</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-ten-obtained" name="s226-class-tenmarksobtained">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 12th school/institution</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-tw-school" name="s226-class-twschoolinstitution">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 12th board/council</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-tw-board" name="s226-class-twboardorcouncil">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 12th full marks</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-tw-fullmarks" name="s226-class-twfullmarks">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">class 12th marks obtained</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-tw-obtained" name="s226-class-twmarksobtained">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">graduation/professional institution</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-prof-institution" name="s226-class-professionalinstitution">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">university/board/council</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-prof-board" name="s226-class-professionalboard">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">full marks</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-prof-fullmarks" name="s226-class-professionalfullmarks">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">marks obtained</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-prof-obtained" name="s226-class-professionalmarksobtained">
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">class 10th supported document</label>
                                <input type="file" accept=".pdf" class="form-control shadow-none fze main-font" id="inst-s226-edit-ten-doc" name="s226-class-tensupporteddocument">
                                <small class="text-muted fze" id="inst-s226-edit-current-ten-doc" style="display:none;"></small>
                                <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">class 12th supported document</label>
                                <input type="file" accept=".pdf" class="form-control shadow-none fze main-font" id="inst-s226-edit-tw-doc" name="s226-class-twsupporteddocument">
                                <small class="text-muted fze" id="inst-s226-edit-current-tw-doc" style="display:none;"></small>
                                <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">graduation/professional supported document</label>
                                <input type="file" accept=".pdf" class="form-control shadow-none fze main-font" id="inst-s226-edit-prof-doc" name="s226-class-professionalsupporteddocument">
                                <small class="text-muted fze" id="inst-s226-edit-current-prof-doc" style="display:none;"></small>
                                <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>
                            </div>
                        </div>

                        <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:#F59B29;"><i class="bi bi-geo-alt me-2"></i>address details</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">village</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-village" name="s226-village">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">post</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-post" name="s226-post">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">city</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-city" name="s226-city">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">district</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-district" name="s226-district">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">state</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-state" name="s226-state">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">zip code</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-s226-edit-zip" name="s226-zip">
                            </div>
                        </div>

                        {{-- Documents: each input replaces ONLY its own file. The
                             file already on record is shown beside the input and
                             stays untouched when the input is left empty. --}}
                        <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:#28a745;"><i class="bi bi-file-earmark me-2"></i>documents (update any — each is optional)</h6>
                        <div class="row g-3 mb-2">
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">profile photo</label>
                                <input type="file" class="form-control shadow-none fze main-font" id="inst-s226-edit-profile-img" name="s226-profile-img" accept=".jpg,.jpeg,.png,.gif">
                                <small class="text-muted fze" id="inst-s226-edit-current-profile" style="display:none;"></small>
                                <small class="text-muted fze small mt-1 d-block">Allowed: JPG, PNG, GIF | Max: 300KB</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">aadhaar (PDF)</label>
                                <input type="file" class="form-control shadow-none fze main-font" id="inst-s226-edit-aadhaar-img" name="s226-aadhaar-img" accept=".pdf">
                                <small class="text-muted fze" id="inst-s226-edit-current-aadhaar" style="display:none;"></small>
                                <small class="text-muted fze small mt-1 d-block">Allowed: PDF</small>
                            </div>
                        </div>
                        <small class="text-muted fze main-font d-block mb-3">Leave a document field empty to keep the file already on record. Profile photo, Aadhaar and the academic documents update independently — you can change one, two or all of them.</small>
                    </form>
                </div>
            </div>

            <div class="modal-footer" style="background-color: #FFF9F9; border-top: 1px solid #ffcbc8; padding: 1rem 1.5rem;">
                <button type="button" class="btn fze main-font shadow-none" data-bs-dismiss="modal"
                    style="background-color: #6c757d; color:white; padding: 0.5rem 1.5rem;">
                    <i class="bi bi-x-lg me-1"></i>Cancel
                </button>
                <button type="submit" class="btn fze main-font shadow-none" id="inst-s226-edit-student-submit-btn"
                    form="inst-s226-edit-student-form"
                    style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); color:white; padding:0.5rem 1.5rem; border: none; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                    <i class="bi bi-check-lg me-1"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>
