<div class="academics-datesheet-view-data">

    {{-- Header --}}
    <div class="px-3 py-3 mb-3 rounded shadow-sm d-flex justify-content-between align-items-center" style="background-color:{{ brand('primary', '#7a0202') }};">
        <div>
            <h5 class="fw-bold mb-0 text-white text-capitalize">
                <i class="bi bi-calendar2-week me-2"></i>Datesheet
            </h5>
            <small class="fze text-white opacity-75">Create and manage exam datesheets per semester / year</small>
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
                    <select id="ds-department" class="form-select shadow-none fze main-font" required>
                        <option value="">Choose Department</option>
                        @forelse($departmentView as $dept)
                            @if($dept->has_syllabus)
                            <option value="{{ $dept->academic_department_name }}" class="text-capitalize">
                                {{ $dept->academic_department_name }}
                            </option>
                            @endif
                        @empty
                        @endforelse
                    </select>
                </div>

                {{-- Course --}}
                <div class="col-md-3">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Course <span class="text-danger">*</span>
                    </label>
                    <select id="ds-course" class="form-select shadow-none fze main-font" required>
                        <option value="">Choose Course</option>
                    </select>
                </div>

                {{-- Year / Semester --}}
                <div class="col-md-2">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Year / Semester
                    </label>
                    <select id="ds-year-sem" class="form-select shadow-none fze main-font" disabled>
                        <option value="">Choose Year / Sem</option>
                    </select>
                </div>

                {{-- Session --}}
                <div class="col-md-2">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Session <span class="text-danger">*</span>
                    </label>
                    <select id="ds-session" class="form-select shadow-none fze main-font" required>
                        <option value="">Choose Session</option>
                        @foreach(\App\Models\AcademicSession::where('status','active')->orderByDesc('id')->get() as $sess)
                            <option value="{{ $sess->session_name }}">{{ $sess->session_name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Year (parsed from session) --}}
                <div class="col-md-2">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Year <span class="text-danger">*</span>
                    </label>
                    <select id="ds-cal-year" class="form-select shadow-none fze main-font" disabled>
                        <option value="">Choose Year</option>
                    </select>
                </div>

                {{-- Batch --}}
                <div class="col-md-2">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Batch <span class="text-danger">*</span>
                    </label>
                    <select id="ds-batch" class="form-select shadow-none fze main-font" required>
                        <option value="">Choose Batch</option>
                    </select>
                </div>

                {{-- Exam Held (mm/yyyy) --}}
                <div class="col-md-2">
                    <label class="form-label fze main-font fw-semibold text-capitalize">
                        Exam Held <span class="text-danger">*</span>
                        <small class="text-muted">(mm/yyyy)</small>
                    </label>
                    <input type="month" id="ds-exam-held" class="form-control shadow-none fze main-font" required>
                </div>

            </div>
            <div id="ds-filter-msg" class="mt-2"></div>
        </div>
    </div>

    {{-- Entry Table (shown when filters are complete) --}}
    <div id="ds-entry-section" style="display:none;" class="card border-0 shadow-sm mb-3">
        <div class="px-3 py-2 d-flex align-items-center justify-content-between" style="background-color:{{ brand('primary', '#7a0202') }};">
            <span class="fze fw-semibold text-white">
                <i class="bi bi-pencil-square me-2"></i>Fill Exam Schedule
            </span>
            <span id="ds-entry-label" class="fze" style="color:{{ brand('accent', '#FBD13A') }};"></span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0" id="ds-entry-table">
                    <thead style="background-color:#ffcbc8; border-bottom:2px solid {{ brand('primary', '#7a0202') }};">
                        <tr>
                            <th class="fze fw-bold main-font py-2 text-center" style="border-bottom:2px solid {{ brand('primary', '#7a0202') }}; width:4%;">#</th>
                            <th class="fze fw-bold main-font py-2" style="border-bottom:2px solid {{ brand('primary', '#7a0202') }};">Subject</th>
                            <th class="fze fw-bold main-font py-2 text-center" style="border-bottom:2px solid {{ brand('primary', '#7a0202') }}; width:10%;">Year / Sem</th>            <th class="fze fw-bold main-font py-2" style="border-bottom:2px solid {{ brand('primary', '#7a0202') }};">Exam Date <span class="text-danger">*</span></th>
            <th class="fze fw-bold main-font py-2" style="border-bottom:2px solid {{ brand('primary', '#7a0202') }};">Start Time <span class="text-danger">*</span></th>
            <th class="fze fw-bold main-font py-2" style="border-bottom:2px solid {{ brand('primary', '#7a0202') }};">End Time <span class="text-danger">*</span></th>
            <th class="fze fw-bold main-font py-2 text-center" style="border-bottom:2px solid {{ brand('primary', '#7a0202') }}; width:8%;">Max Hours</th>
                        </tr>
                    </thead>
                    <tbody id="ds-entry-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Save Button (always visible) --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body" style="background-color:#FFF9F9;">
            <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
                <button id="ds-save-btn" class="btn web-btn-3 fze shadow-none px-4 text-capitalize">
                    <i class="bi bi-save me-1"></i>Save Datesheet
                </button>
            </div>
            <div id="ds-save-msg" class="mb-3"></div>
        </div>
    </div>

    {{-- Saved Records Table (always visible) --}}
    <div class="card border-0 shadow-sm">
        <div class="px-3 py-2 d-flex align-items-center justify-content-between" style="background-color:{{ brand('primary', '#7a0202') }};">
            <span class="fze fw-semibold text-white">
                <i class="bi bi-table me-2"></i>Saved Datesheets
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
                            <th class="fze fw-bold main-font py-2">Batch</th>
                            <th class="fze fw-bold main-font py-2 text-center">Exam Held</th>
                            <th class="fze fw-bold main-font py-2 text-center">Subjects</th>
                            <th class="fze fw-bold main-font py-2 text-center" colspan="2">Exam Period</th>
                            <th class="fze fw-bold main-font py-2 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="ds-saved-tbody">
                        <tr><td colspan="12" class="text-center fze text-muted py-3">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- Edit Datesheet Modal --}}
<div class="modal fade" id="edit-datesheet-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                <h5 class="modal-title fze fw-semibold text-white" id="edit-datesheet-modalLabel">
                    <i class="bi bi-pencil-square me-1"></i>Edit Datesheet Entry
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="edit-datesheet-form">
                <input type="hidden" id="ds-edit-id">
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label fze main-font fw-semibold">Subject</label>
                            <input type="text" id="ds-edit-subject" class="form-control fze main-font" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fze main-font fw-semibold">Exam Held</label>
                            <input type="text" id="ds-edit-exam-held" class="form-control fze main-font" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fze main-font fw-semibold">Exam Date</label>
                            <input type="date" id="ds-edit-exam-date" class="form-control fze main-font">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fze main-font fw-semibold">Start Time</label>
                            <input type="time" id="ds-edit-start-time" class="form-control fze main-font">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fze main-font fw-semibold">End Time</label>
                            <input type="time" id="ds-edit-end-time" class="form-control fze main-font">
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