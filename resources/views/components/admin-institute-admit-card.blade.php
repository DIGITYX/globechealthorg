@props(['allSessions' => [], 'institutesdata' => [], 'allDepartments' => []])
<div class="nav-admin-institute-admit-card-view" style="display:none;">
    <div class="container-fluid">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-person-vcard me-2"></i>Admit Card Management</h5>
            </div>
        </div>

        {{-- Filters Row — cascading department/course/session/year/batch --}}
        <div class="row g-2 mb-3">
            <div class="col-md-2">
                <label class="form-label fze main-font text-capitalize">department</label>
                <select class="form-select shadow-none fze main-font" id="admit-card-dept-filter">
                    <option value="">-- All Departments --</option>
                    @forelse($allDepartments ?? [] as $dept)
                    @if($dept->has_syllabus)
                    <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>
                    @endif
                    @empty
                    @endforelse
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fze main-font text-capitalize">course</label>
                <select class="form-select shadow-none fze main-font" id="admit-card-course-filter" disabled>
                    <option value="">-- Select Department First --</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fze main-font text-capitalize">session</label>
                <select class="form-select shadow-none fze main-font" id="admit-card-session-filter" disabled>
                    <option value="">-- Select Course First --</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fze main-font text-capitalize">year/semester</label>
                <select class="form-select shadow-none fze main-font" id="admit-card-year-filter" disabled>
                    <option value="">-- Select Session First --</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fze main-font text-capitalize">batch</label>
                <select class="form-select shadow-none fze main-font" id="admit-card-batch-filter" disabled>
                    <option value="">-- Select Year/Semester First --</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fze main-font text-capitalize">institute</label>
                <select class="form-select shadow-none fze main-font" id="admit-card-institute-filter">
                    <option value="">-- All Institutes --</option>
                    @foreach($institutesdata as $inst)
                    <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Filters Row 2 --}}
        <div class="row g-2 mb-3">
            <div class="col-md-4">
                <label class="form-label fze main-font text-capitalize">search by enrollment / name</label>
                <input type="text" class="form-control shadow-none fze main-font" id="admit-card-search-input" placeholder="Enter enrollment no or student name...">
            </div>
            <div class="col-md-8 d-flex align-items-end justify-content-end">
                <button class="btn web-btn-2 fze" id="admit-card-approve-all-btn"><i class="bi bi-check-all me-1"></i>Approve All</button>
            </div>
        </div>

        {{-- Results Table --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover mb-0" id="admit-card-table">
                <thead style="background-color:#ffcbc8;">
                    <tr>
                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:5%;">Sr.</th>
                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Roll No</th>
                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Session</th>
                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>
                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:12%;">Hold</th>
                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:12%;">Action</th>
                    </tr>
                </thead>
                <tbody id="admit-card-tbody">
                    <tr><td colspan="10" class="text-center fze text-muted py-4">Select filters to load data...</td></tr>
                </tbody>
            </table>
        </div>
        <div id="admit-card-empty" class="text-center text-muted fze py-4" style="display:none;">
            <i class="bi bi-info-circle me-2"></i>No admit card records found.
        </div>

        {{-- Loading overlay --}}
        <div id="admit-card-loading-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.3); z-index:9999; align-items:center; justify-content:center;">
            <div class="bg-white rounded-3 shadow p-4 text-center">
                <div class="spinner-border text-primary mb-2" role="status"></div>
                <p class="fze main-font mb-0">Generating Admit Card...</p>
            </div>
        </div>
    </div>
</div>
