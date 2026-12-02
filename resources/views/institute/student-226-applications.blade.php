<div class="container-fluid py-3">
    <ul class="nav nav-pills mb-3" id="inst-s226-app-tabs" role="tablist">
        <li class="nav-item me-1">
            <button class="nav-link active fze main-font text-capitalize" id="inst-s226-app-pending-tab" data-bs-toggle="pill" data-bs-target="#inst-s226-app-pending" type="button"><i class="bi bi-hourglass-split me-1"></i>Pending <span class="badge bg-warning text-dark ms-1" id="inst-s226-pending-count">0</span></button>
        </li>
        <li class="nav-item me-1">
            <button class="nav-link fze main-font text-capitalize" id="inst-s226-app-approved-tab" data-bs-toggle="pill" data-bs-target="#inst-s226-app-approved" type="button"><i class="bi bi-check-circle me-1"></i>Approved <span class="badge bg-success ms-1" id="inst-s226-approved-count">0</span></button>
        </li>
        <li class="nav-item">
            <button class="nav-link fze main-font text-capitalize" id="inst-s226-app-rejected-tab" data-bs-toggle="pill" data-bs-target="#inst-s226-app-rejected" type="button"><i class="bi bi-x-circle me-1"></i>Rejected <span class="badge bg-danger ms-1" id="inst-s226-rejected-count">0</span></button>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="inst-s226-app-pending">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0 old-application-student-table">
                    <thead style="background-color:#ffcbc8;">
                        <tr>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">App No</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Name</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Duration</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Session</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                        </tr>
                    </thead>
                    <tbody id="inst-s226-pending-tbody"><tr><td colspan="9" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="inst-s226-app-approved">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0 old-application-student-table">
                    <thead style="background-color:#d1e7dd;">
                        <tr>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Sl. No.</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Photo</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Name</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Father's Name</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">DOB</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Session</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Month</th>
                            <th class="fze text-capitalize text-center" style="width:10%;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="inst-s226-approved-tbody"><tr><td colspan="11" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="inst-s226-app-rejected">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0 old-application-student-table">
                    <thead style="background-color:#f8d7da;">
                        <tr>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">App No</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Name</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Session</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Reason</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                        </tr>
                    </thead>
                    <tbody id="inst-s226-rejected-tbody"><tr><td colspan="8" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
