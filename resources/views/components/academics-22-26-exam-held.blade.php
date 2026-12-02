<div class="academics-22-26-exam-held-view h-100">

    {{-- Header --}}
    <div class="px-3 py-3 mb-3 rounded shadow-sm d-flex justify-content-between align-items-center" style="background-color:{{ brand('primary', '#7a0202') }};">
        <div>
            <h5 class="fw-bold mb-0 text-white text-capitalize">
                <i class="bi bi-calendar-check me-2"></i>Exam Held (22-26)
            </h5>
            <small class="fze text-white opacity-75">Record exam held, publication and issue dates per batch</small>
        </div>
    </div>

    {{-- Filter Form --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body" style="background-color:#FFF9F9;">
            <div class="row g-2 align-items-end">

                {{-- Department --}}
                <div class="col-md-3">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Department <span class="text-danger">*</span>
                    </label>
                    <select id="academics-22-26-eh-dept" class="form-select shadow-none fze main-font" required>
                        <option value="">Choose Department</option>
                        @foreach(\App\Models\ClgDepartment226::where('deleted', 0)->get() as $dept)
                            <option value="{{ $dept->department }}" class="text-capitalize">{{ $dept->department }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Course --}}
                <div class="col-md-3">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Course <span class="text-danger">*</span>
                    </label>
                    <select id="academics-22-26-eh-course" class="form-select shadow-none fze main-font" required>
                        <option value="">Choose Course</option>
                    </select>
                </div>

                {{-- Year / Semester --}}
                <div class="col-md-2">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Year / Semester
                    </label>
                    <select id="academics-22-26-eh-year-sem" class="form-select shadow-none fze main-font" disabled required>
                        <option value="">Choose Year / Sem</option>
                    </select>
                </div>

                {{-- Session --}}
                <div class="col-md-2">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Session <span class="text-danger">*</span>
                    </label>
                    <select id="academics-22-26-eh-session" class="form-select shadow-none fze main-font" required>
                        <option value="">Choose Session</option>
                        @foreach(\App\Models\ClgSession226::where('status', 'active')->orderBy('session_name')->get() as $sess)
                            <option value="{{ $sess->session_name }}">{{ $sess->session_name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Year (calendar year from session — same as occupied menu) --}}
                <div class="col-md-2">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Year
                    </label>
                    <select id="academics-22-26-eh-year" class="form-select shadow-none fze main-font">
                        <option value="">Select Session First</option>
                    </select>
                </div>

                {{-- Batch --}}
                <div class="col-md-2">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Batch <span class="text-danger">*</span>
                    </label>
                    <select id="academics-22-26-eh-batch" class="form-select shadow-none fze main-font" required>
                        <option value="">Choose Batch</option>
                    </select>
                </div>

                {{-- Exam Held (mm/yyyy) --}}
                <div class="col-md-2">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Exam Held <span class="text-danger">*</span>
                        <small class="text-muted">(mm/yyyy)</small>
                    </label>
                    <input type="month" id="academics-22-26-eh-exam-held" class="form-control shadow-none fze main-font" required>
                </div>

                {{-- Date of Publication --}}
                <div class="col-md-2">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Date of Publication <span class="text-danger">*</span>
                    </label>
                    <input type="date" id="academics-22-26-eh-date-publication" class="form-control shadow-none fze main-font" required>
                </div>

                {{-- Date of Issue --}}
                <div class="col-md-2">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Date of Issue <span class="text-danger">*</span>
                    </label>
                    <input type="date" id="academics-22-26-eh-date-issue" class="form-control shadow-none fze main-font" required>
                </div>

            </div>
            <div id="academics-22-26-eh-filter-msg" class="mt-2"></div>
        </div>
    </div>

    {{-- Save Button --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body" style="background-color:#FFF9F9;">
            <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
                <button id="academics-22-26-eh-save-btn" class="btn web-btn-3 fze shadow-none px-4 text-capitalize">
                    <i class="bi bi-save me-1"></i>Save Exam Held
                </button>
            </div>
            <div id="academics-22-26-eh-save-msg" class="mb-3"></div>
        </div>
    </div>

    {{-- Saved Records Table --}}
    <div class="card border-0 shadow-sm">
        <div class="px-3 py-2 d-flex align-items-center justify-content-between" style="background-color:{{ brand('primary', '#7a0202') }};">
            <span class="fze fw-semibold text-white">
                <i class="bi bi-table me-2"></i>Saved Records
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead style="background-color:#ffcbc8; border-bottom:2px solid {{ brand('primary', '#7a0202') }};">
                        <tr>
                            <th class="fze fw-bold main-font py-2 text-center">#</th>
                            <th class="fze fw-bold main-font py-2">Department</th>
                            <th class="fze fw-bold main-font py-2">Course</th>
                            <th class="fze fw-bold main-font py-2">Year/Sem</th>
                            <th class="fze fw-bold main-font py-2">Session</th>
                            <th class="fze fw-bold main-font py-2">Year</th>
                            <th class="fze fw-bold main-font py-2">Batch</th>
                            <th class="fze fw-bold main-font py-2 text-center">Exam Held</th>
                            <th class="fze fw-bold main-font py-2 text-center">Publication</th>
                            <th class="fze fw-bold main-font py-2 text-center">Issue</th>
                            <th class="fze fw-bold main-font py-2 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="academics-22-26-eh-saved-tbody">
                        <tr><td colspan="11" class="text-center fze text-muted py-3">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
            <div id="academics-22-26-eh-empty" class="text-center text-muted fze py-4" style="display:none;">
                <i class="bi bi-info-circle me-2"></i>No records found.
            </div>
        </div>
    </div>

</div>

{{-- Edit Exam Held Modal --}}
<div class="modal fade" id="academics-22-26-eh-edit-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                <h5 class="modal-title fze fw-semibold text-white">
                    <i class="bi bi-pencil-square me-1"></i>Edit Exam Held
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="academics-22-26-eh-edit-form">
                @csrf
                <input type="hidden" id="academics-22-26-eh-edit-id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fze main-font fw-semibold">Exam Held</label>
                        <input type="text" id="academics-22-26-eh-edit-exam-held" class="form-control fze main-font" readonly>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label fze main-font fw-semibold">Date of Publication</label>
                            <input type="date" id="academics-22-26-eh-edit-date-publication" class="form-control fze main-font">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fze main-font fw-semibold">Date of Issue</label>
                            <input type="date" id="academics-22-26-eh-edit-date-issue" class="form-control fze main-font">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary fze px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn web-btn-3 fze px-4">
                        <i class="bi bi-check-lg me-1"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
