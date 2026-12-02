{{-- Online exam form applications (Admin Panel → Navbar → student support →
     online exam form fill up → form). Loaded into the admin content pane by
     admin-js, which also fills the tabs, the table and the detail panel from
     the exam-form-application endpoints. These are the forms candidates submit
     on the public /exam-form page. --}}
<div class="ef-admin container-fluid">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h5 class="main-font fw-bold fze text-capitalize mb-0"><i class="bi bi-ui-checks me-2"></i>online exam form fill up — form</h5>
            <small class="text-muted fze">Forms submitted from the website's examination form page. Open one to see every answer, its documents, and to approve or reject it.</small>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary fze" id="ef-refresh"><i class="bi bi-arrow-clockwise me-1"></i>refresh</button>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2 mb-3" id="ef-tabs">
        @foreach($statuses as $efStatusKey => $efStatusLabel)
        <button type="button" class="btn btn-sm fze text-capitalize {{ $efStatusKey === 'pending' ? 'btn-danger' : 'btn-outline-danger' }}" data-ef-tab="{{ $efStatusKey }}">
            {{ $efStatusLabel }} <span class="badge bg-light text-dark" data-ef-count="{{ $efStatusKey }}">0</span>
        </button>
        @endforeach
    </div>

    <div class="mb-3">
        <input type="search" class="form-control shadow-none fze main-font" id="ef-search" placeholder="Search by reference, candidate, enrollment no., email, phone, department or course">
    </div>

    <div class="table-responsive border rounded-3">
        <table class="table table-bordered table-striped table-hover mb-0 align-middle">
            <thead style="background-color:#ffcbc8;">
                <tr>
                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};width:56px;">Sr. No.</th>
                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Reference</th>
                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Candidate</th>
                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Department / Course</th>
                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Submitted</th>
                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};width:190px;">Action</th>
                </tr>
            </thead>
            <tbody id="ef-rows">
                <tr><td colspan="7" class="text-center fze text-muted py-4">Loading…</td></tr>
            </tbody>
        </table>
    </div>

    <div id="ef-detail" class="mt-4"></div>
</div>
