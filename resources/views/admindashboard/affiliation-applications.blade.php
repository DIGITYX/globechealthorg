{{-- Online affiliation applications (Admin Panel → Institute Zone → online
     affiliation → form). Loaded into the admin content pane by admin-js, which
     also fills the table, the tabs and the detail panel through the
     affiliation-* endpoints. Approving an application creates the institute,
     so the approved institute appears under View Institute. --}}
<style>
    /* One line: pending · approved · rejected side by side. */
    .aff-admin .aff-tabs {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .aff-admin .aff-tabs .nav-link {
        display: inline-block;
        border: 1.5px solid #ffcbc8;
        color: {{ brand('primary', '#7a0202') }};
        background: #fff;
        font-family: "Montserrat", serif;
        font-weight: 600;
        font-size: 13px;
        border-radius: 30px;
        padding: 7px 16px;
        flex: 0 0 auto;
    }

    .aff-admin .aff-tabs .nav-link:hover {
        background: #fff4f4;
    }

    /* `#dashboard .nav-link { color: {{ brand('primary', '#7a0202') }} !important }` in the shell would
       otherwise paint the selected tab's label in the same maroon as its
       background and make it disappear. */
    #dashboard .aff-admin .aff-tabs .nav-link.active,
    #dashboard .aff-admin .aff-tabs .nav-link.active:hover {
        background: {{ brand('primary', '#7a0202') }} !important;
        border-color: {{ brand('primary', '#7a0202') }} !important;
        color: #fff !important;
    }

    #dashboard .aff-admin .aff-tabs .nav-link.active .badge {
        background: #fff !important;
        color: {{ brand('primary', '#7a0202') }} !important;
    }

    .aff-admin .aff-tabs .badge {
        font-size: 10.5px;
        vertical-align: middle;
    }

    .aff-admin .aff-panel {
        background: #fff;
        border: 1px solid #ffcbc8;
        border-radius: 12px;
        padding: 18px;
    }

    .aff-admin .aff-detail-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 1px dashed #f1dcd6;
        padding: 5px 0;
        font-size: 13px;
    }

    .aff-admin .aff-detail-row b {
        color: {{ brand('primary', '#7a0202') }};
        min-width: 210px;
        font-weight: 600;
    }

    .aff-admin .aff-detail-row span {
        flex: 1 1 240px;
        word-break: break-word;
    }

    .aff-admin .aff-section {
        background: #fffaf7;
        border: 1px solid #f1dcd6;
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 12px;
    }

    .aff-admin .aff-section h6 {
        color: {{ brand('primary', '#7a0202') }};
        font-family: "Montserrat", serif;
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 8px;
    }

    .aff-admin .aff-unread {
        font-weight: 700;
    }
</style>

<div class="aff-admin container-fluid">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h5 class="main-font fw-bold fze text-capitalize mb-0"><i class="bi bi-buildings me-2"></i>online affiliation — form</h5>
            <small class="text-muted fze">Applications submitted from the website. Approving one adds the institute, so it appears in View Institute.</small>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary fze" id="aff-refresh"><i class="bi bi-arrow-clockwise me-1"></i>refresh</button>
    </div>

    <div class="aff-tabs mb-3" id="aff-tabs">
        @foreach($statuses as $affStatusKey => $affStatusLabel)
        <button type="button" class="nav-link{{ $affStatusKey === 'pending' ? ' active' : '' }}" data-aff-tab="{{ $affStatusKey }}">
            {{ $affStatusLabel }} <span class="badge bg-secondary" data-aff-count="{{ $affStatusKey }}">0</span>
        </button>
        @endforeach
    </div>

    <div class="mb-3">
        <input type="search" class="form-control shadow-none fze main-font" id="aff-search" placeholder="Search by reference, institute, email or phone">
    </div>

    <div class="table-responsive aff-panel p-0">
        <table class="table table-bordered table-striped table-hover mb-0 align-middle">
            <thead style="background-color:#ffcbc8;">
                <tr>
                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};width:56px;">Sr. No.</th>
                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Reference</th>
                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Contact</th>
                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Submitted</th>
                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};width:190px;">Action</th>
                </tr>
            </thead>
            <tbody id="aff-rows">
                <tr><td colspan="7" class="text-center fze text-muted py-4">Loading…</td></tr>
            </tbody>
        </table>
    </div>

    <div id="aff-detail" class="mt-4"></div>
</div>
