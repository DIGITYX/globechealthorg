<!-- Institute Student Edit Modal -->
<div class="modal fade" id="instStudentEditModal" tabindex="-1" aria-labelledby="instStudentEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
            <!-- Header -->
            <div class="modal-header" style="background: linear-gradient(135deg, {{ brand('primary', '#7a0202') }} 0%, #5a0101 100%); border-bottom: none; padding: 1.2rem 1.5rem;">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-pencil-square" style="color: {{ brand('primary', '#7a0202') }}; font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fze main-font fw-bold mb-0" id="instStudentEditModalLabel" style="color: #fff !important;">Edit Student Application</h5>
                        <small class="fze text-white" id="inst-edit-modal-subtitle">Pending Application</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" style="background-color: #FFF9F9; padding: 1.5rem;">
                <!-- Loading Spinner -->
                <div id="inst-edit-modal-loading" class="text-center py-5" style="display: none;">
                    <div class="spinner-border" style="color: {{ brand('primary', '#7a0202') }}; width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="fze main-font text-muted mt-2 mb-0">Loading student details...</p>
                </div>
                <div id="inst-edit-modal-body-content" style="display:none;">
                    <div class="edit-student-result mb-3"></div>
                    <form id="inst-edit-student-form" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="edit-student-id" id="inst-edit-student-id">

                        <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-person me-2"></i>personal details</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">first name</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-edit-first-name" name="edit-first-name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">last name</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-edit-last-name" name="edit-last-name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">father's name</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-edit-father-name" name="edit-father-name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">mother's name</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-edit-mother-name" name="edit-mother-name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">mobile no</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-edit-mobile" name="edit-mobile">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">email</label>
                                <input type="email" class="form-control shadow-none fze main-font" id="inst-edit-email" name="edit-email">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">date of birth</label>
                                <input type="date" class="form-control shadow-none fze main-font" id="inst-edit-dob" name="edit-dob">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">caste</label>
                                <select class="form-select shadow-none fze main-font" id="inst-edit-caste" name="edit-caste">
                                    <option value="">Select</option>
                                    <option value="Unreversed">Unreversed</option>
                                    <option value="SC">SC</option>
                                    <option value="ST">ST</option>
                                    <option value="OBC">OBC</option>
                                    <option value="Economically Weaker Section">EWS</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">gender</label>
                                <select class="form-select shadow-none fze main-font" id="inst-edit-gender" name="edit-gender">
                                    <option value="">Select</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">aadhaar no</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-edit-aadhaar-no" name="edit-aadhaar-no">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">religion</label>
                                <select class="form-select shadow-none fze main-font" id="inst-edit-religion" name="edit-religion">
                                    <option value="">Select</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Muslim">Muslim</option>
                                    <option value="Chirstan">Chirstan</option>
                                    <option value="Christian">Christian</option>
                                    <option value="Sikh">Sikh</option>
                                    <option value="Jain">Jain</option>
                                    <option value="Buddhist">Buddhist</option>
                                    <option value="Parsi">Parsi</option>
                                    <option value="Jews">Jews</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">physically challenged</label>
                                <select class="form-select shadow-none fze main-font" id="inst-edit-physicallychallenged" name="edit-physicallychallenged">
                                    <option value="">Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">blood group</label>
                                <select class="form-select shadow-none fze main-font" id="inst-edit-blood-grp" name="edit-blood-grp">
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
                                <label class="form-label fze main-font text-capitalize">nationality</label>
                                <select class="form-select shadow-none fze main-font" id="inst-edit-nationality" name="edit-nationality">
                                    <option value="">Select</option>
                                    <option value="Indian">Indian</option>
                                    <option value="Nepal">Nepal</option>
                                    <option value="Bangladesh">Bangladesh</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                        </div>

                        {{-- Course & Department Section --}}
                        <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:#F59B29;"><i class="bi bi-book me-2"></i>course &amp; department details</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">department</label>
                                <select class="form-select shadow-none fze main-font" id="inst-edit-department" name="edit-department">
                                    <option value="">Select Department</option>
                                    @forelse($allDepartments as $dept)
                                    <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">course</label>
                                <select class="form-select shadow-none fze main-font" id="inst-edit-course" name="edit-course">
                                    <option value="">Select Department First</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">session</label>
                                <select class="form-select shadow-none fze main-font" id="inst-edit-session" name="edit-session">
                                    <option value="">Select Session</option>
                                    @forelse($allSessions as $sess)
                                    <option value="{{ $sess->session_name }}">{{ $sess->session_name }}</option>
                                    @empty
                                    @endforelse
                                </select>
                                {{-- Fee Preview --}}
                                <div id="inst-edit-fee-preview" class="mt-2" style="display:none;">
                                    <div class="alert mb-0 py-2 px-3 fze main-font" id="inst-edit-fee-preview-alert" role="alert">
                                        <i class="bi bi-currency-rupee me-1"></i>
                                        <strong>Course Fee: </strong>
                                        <span id="inst-edit-fee-preview-amount"></span>
                                        <span class="ms-1 text-muted small" id="inst-edit-fee-preview-label"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">year</label>
                                <select class="form-select shadow-none fze main-font" id="inst-edit-year" name="edit-year">
                                    <option value="">Select Year</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">batch month</label>
                                <select class="form-select shadow-none fze main-font" id="inst-edit-batch" name="edit-batch">
                                    <option value="">Select Batch</option>
                                </select>
                            </div>
                        </div>

                        <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:#F59B29;"><i class="bi bi-geo-alt me-2"></i>address details</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">village</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-edit-village" name="edit-village">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">post</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-edit-post" name="edit-post">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">city</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-edit-city" name="edit-city">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fze main-font text-capitalize">district</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-edit-district" name="edit-district">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">state</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-edit-state" name="edit-state">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">zip code</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="inst-edit-zip" name="edit-zip">
                            </div>
                        </div>

                        {{-- ═══ ACADEMIC DETAILS SECTION (EDIT) ═══ --}}
                        <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:#0d6efd;"><i class="bi bi-mortarboard me-2"></i>academic details</h6>
                        <div class="row g-3 mb-3">
                            <input type="hidden" id="inst-edit-enrollment-no" name="edit-student-enrollment-no">
                            <input type="hidden" id="inst-edit-course-eligibility" name="edit-course-eligibility">
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">last qualification</label>
                                <select class="form-select shadow-none fze main-font" id="inst-edit-last-qualification" name="edit-last-qualification">
                                    <option value="">Choose Your Last Qualification</option>
                                    @forelse(\App\Models\Eligibility::orderBy('name')->get() as $eligibility)
                                    <option value="{{ $eligibility->name }}">{{ $eligibility->name }}</option>
                                    @empty
                                    <option value="">No eligibility found</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div id="inst-edit-academic-eligibility-error" class="alert alert-danger fze small mt-4" style="display:none;"></div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-3 edit-class-tenthdetails-form">
                            <div class="card-body">
                                <h6 class="fze fw-bold mb-3">Class 10 Details</h6>
                                <div class="row mb-2">
                                    <div class="col-md-6 pe-1">
                                        <label class="form-label fze main-font text-capitalize">School/Institution</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-class-ten-school" name="edit-class-ten-school">
                                    </div>
                                    <div class="col-md-6 ps-1">
                                        <label class="form-label fze main-font text-capitalize">Board/Council</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-class-ten-board" name="edit-class-ten-board">
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-6 pe-1">
                                        <label class="form-label fze main-font text-capitalize">Full Marks</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-class-ten-fullmarks" name="edit-class-ten-fullmarks">
                                    </div>
                                    <div class="col-md-6 ps-1">
                                        <label class="form-label fze main-font text-capitalize">Marks Obtained</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-class-ten-marksobtained" name="edit-class-ten-marksobtained">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="form-label fze main-font text-capitalize">Supported Document</label>
                                        <input accept=".pdf,.jpg,.jpeg,.png" type="file" class="form-control shadow-none" id="inst-edit-class-ten-doc" name="edit-class-ten-doc">
                                        <small class="text-muted fze" id="inst-edit-current-ten-doc" style="display:none;"></small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-3 edit-class-twelvethdetails-form">
                            <div class="card-body">
                                <h6 class="fze fw-bold mb-3">Class 12 Details</h6>
                                <div class="row mb-2">
                                    <div class="col-md-6 pe-1">
                                        <label class="form-label fze main-font text-capitalize">School/Institution</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-class-twelve-school" name="edit-class-twelve-school">
                                    </div>
                                    <div class="col-md-6 ps-1">
                                        <label class="form-label fze main-font text-capitalize">Board/Council</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-class-twelve-board" name="edit-class-twelve-board">
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-6 pe-1">
                                        <label class="form-label fze main-font text-capitalize">Full Marks</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-class-twelve-fullmarks" name="edit-class-twelve-fullmarks">
                                    </div>
                                    <div class="col-md-6 ps-1">
                                        <label class="form-label fze main-font text-capitalize">Marks Obtained</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-class-twelve-marksobtained" name="edit-class-twelve-marksobtained">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="form-label fze main-font text-capitalize">Supported Document</label>
                                        <input accept=".pdf,.jpg,.jpeg,.png" type="file" class="form-control shadow-none" id="inst-edit-class-twelve-doc" name="edit-class-twelve-doc">
                                        <small class="text-muted fze" id="inst-edit-current-twelve-doc" style="display:none;"></small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-3 edit-professional-course-form">
                            <div class="card-body">
                                <h6 class="fze fw-bold mb-3" id="inst-edit-professional-heading">Diploma / Professional Details</h6>
                                <div class="row mb-2">
                                    <div class="col-md-6 pe-1">
                                        <label class="form-label fze main-font text-capitalize">College/Institution</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-professional-institution" name="edit-professional-institution">
                                    </div>
                                    <div class="col-md-6 ps-1">
                                        <label class="form-label fze main-font text-capitalize">University/Board/Council</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-professional-board" name="edit-professional-board">
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-6 pe-1">
                                        <label class="form-label fze main-font text-capitalize">Full Marks</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-professional-fullmarks" name="edit-professional-fullmarks">
                                    </div>
                                    <div class="col-md-6 ps-1">
                                        <label class="form-label fze main-font text-capitalize">Marks Obtained</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-professional-marksobtained" name="edit-professional-marksobtained">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="form-label fze main-font text-capitalize">Supported Document</label>
                                        <input type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control shadow-none" id="inst-edit-professional-doc" name="edit-professional-doc">
                                        <small class="text-muted fze" id="inst-edit-current-professional-doc" style="display:none;"></small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-3 edit-master-course-form" style="display:none;">
                            <div class="card-body">
                                <h6 class="fze fw-bold mb-3">Master Details</h6>
                                <div class="row mb-2">
                                    <div class="col-md-6 pe-1">
                                        <label class="form-label fze main-font text-capitalize">College/Institution</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-master-institution" name="edit-master-institution">
                                    </div>
                                    <div class="col-md-6 ps-1">
                                        <label class="form-label fze main-font text-capitalize">University/Board/Council</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-master-board" name="edit-master-board">
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-6 pe-1">
                                        <label class="form-label fze main-font text-capitalize">Full Marks</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-master-fullmarks" name="edit-master-fullmarks">
                                    </div>
                                    <div class="col-md-6 ps-1">
                                        <label class="form-label fze main-font text-capitalize">Marks Obtained</label>
                                        <input type="text" class="form-control shadow-none" id="inst-edit-master-marksobtained" name="edit-master-marksobtained">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="form-label fze main-font text-capitalize">Supported Document</label>
                                        <input type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control shadow-none" id="inst-edit-master-doc" name="edit-master-doc">
                                        <small class="text-muted fze" id="inst-edit-current-master-doc" style="display:none;"></small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:#28a745;"><i class="bi bi-file-earmark me-2"></i>upload new documents (optional)</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">profile photo</label>
                                <input type="file" class="form-control shadow-none fze main-font" name="edit-profile-img" accept=".jpg,.jpeg,.png,.gif">
                                <small class="text-muted fze" id="inst-edit-current-profile" style="display:none;"></small>
                                <small class="text-muted fze small mt-1">Allowed: JPG, PNG, GIF | Max: 100KB</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">aadhaar (PDF)</label>
                                <input type="file" class="form-control shadow-none fze main-font" name="edit-aadhaar-img" accept=".pdf">
                                <small class="text-muted fze" id="inst-edit-current-aadhaar" style="display:none;"></small>
                                <small class="text-muted fze small mt-1">Allowed: PDF | Max: 300KB</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fze main-font text-capitalize">signature</label>
                                <input type="file" class="form-control shadow-none fze main-font" name="edit-signature-img" accept=".jpg,.jpeg,.png">
                                <small class="text-muted fze" id="inst-edit-current-signature" style="display:none;"></small>
                                <small class="text-muted fze small mt-1">Allowed: JPG, PNG | Max: 50KB</small>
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
                <button type="submit" class="btn fze main-font shadow-none" id="inst-edit-student-submit-btn"
                    form="inst-edit-student-form"
                    style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); color:white; padding:0.5rem 1.5rem; border: none; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                    <i class="bi bi-check-lg me-1"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>
