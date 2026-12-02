<div class="nav-student-226-syllabus-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
            <h5 class="main-font fw-bold mb-0 fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">
                <i class="bi bi-journal-text me-2"></i>Syllabus — Student 22-26
            </h5>
            <button type="button" class="btn fze text-white shadow-none" id="s226-syllabus-add-btn" data-bs-toggle="modal" data-bs-target="#s226-syllabus-add-modal" style="background-color:{{ brand('primary', '#7a0202') }};">
                <i class="bi bi-plus-lg me-1"></i>Add Syllabus
            </button>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label fze main-font text-capitalize">search by subject name</label>
                    <input id="s226-subject-search" type="text" class="form-control shadow-none fze main-font" placeholder="Search subject...">
                </div>
                <div class="col-md-3">
                    <label class="form-label fze main-font text-capitalize">filter by department</label>
                    <select id="s226-subject-dept-filter" class="form-select shadow-none fze main-font">
                        <option value="">-- All Departments --</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fze main-font text-capitalize">filter by course</label>
                    <select id="s226-subject-course-filter" class="form-select shadow-none fze main-font" disabled>
                        <option value="">-- Select Department First --</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fze main-font text-capitalize">filter by term</label>
                    <select id="s226-subject-term-filter" class="form-select shadow-none fze main-font">
                        <option value="">-- All Terms --</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped mb-0">
                    <thead style="background-color:#ffcbc8;">
                        <tr>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};width:60px;">ID</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Subject</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Subject Code</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Department</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course Name</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Duration</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Term</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                        </tr>
                    </thead>
                    <tbody id="s226-subjects-tbody">
                        <tr><td colspan="8" class="text-center fze text-muted py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>
                    </tbody>
                </table>
            </div>
            <div id="s226-subjects-pagination" class="d-flex justify-content-center mt-3"></div>
            <div id="s226-subjects-empty" class="text-center text-muted fze py-4" style="display:none;">
                <i class="bi bi-info-circle me-2"></i>No subjects found.
            </div>
        </div>
    </div>
</div>

{{-- Add Syllabus Modal --}}
<div class="modal fade" id="s226-syllabus-add-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                <h5 class="modal-title fze fw-semibold text-white"><i class="bi bi-plus-circle me-2"></i>Add Syllabus Subject</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="s226-syllabus-add-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 s226-syllabus-add-result"></div>
                        <div class="col-md-6">
                            <label class="form-label fze main-font text-capitalize">department <span class="text-danger">*</span></label>
                            <select id="s226-syllabus-dept" name="department" class="form-select shadow-none fze main-font">
                                <option value="">-- Select Department --</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fze main-font text-capitalize">course <span class="text-danger">*</span></label>
                            <select id="s226-syllabus-course" name="course" class="form-select shadow-none fze main-font" disabled>
                                <option value="">-- Select Department First --</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fze main-font text-capitalize">subject name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control shadow-none fze" name="subject" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fze main-font text-capitalize">subject code</label>
                            <input type="text" class="form-control shadow-none fze" name="subject_code">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">term <span class="text-danger">*</span></label>
                            <select class="form-select shadow-none fze" name="term" required>
                                <option value="">-- Select Term --</option>
                                @foreach(['1st Semester','2nd Semester','3rd Semester','4th Semester','5th Semester','6th Semester','1st Year','2nd Year','3rd Year'] as $term)
                                <option value="{{ $term }}">{{ $term }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">duration</label>
                            <input type="text" class="form-control shadow-none fze" name="duration" placeholder="e.g. 3 Months">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">years</label>
                            <input type="text" class="form-control shadow-none fze" name="years" placeholder="e.g. 1st Year">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fze main-font text-capitalize">theory max marks</label>
                            <input type="number" min="0" class="form-control shadow-none fze" name="theory_maximum_marks">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fze main-font text-capitalize">practical max marks</label>
                            <input type="number" min="0" class="form-control shadow-none fze" name="practical_maximum_marks">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fze main-font text-capitalize">theory hours</label>
                            <input type="number" min="0" class="form-control shadow-none fze" name="theory_maximum_hours">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fze main-font text-capitalize">practical hours</label>
                            <input type="number" min="0" class="form-control shadow-none fze" name="practical_maximum_hours">
                        </div>
                        <div class="col-12">
                            <label class="form-label fze main-font text-capitalize">topic / syllabus content</label>
                            <textarea class="form-control shadow-none fze" name="topic" rows="4" placeholder="Topic details, hours breakdown..."></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn fze text-white" id="s226-syllabus-save-btn" style="background-color:{{ brand('primary', '#7a0202') }};">
                    <i class="bi bi-check-circle me-1"></i>Save Subject
                </button>
            </div>
        </div>
    </div>
</div>

{{-- View Subject (topic) Modal --}}
<div class="modal fade" id="s226-subject-topic-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                <h5 class="modal-title fze fw-semibold text-white"><i class="bi bi-journal-text me-2"></i>Subject Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="s226-subject-topic-body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
