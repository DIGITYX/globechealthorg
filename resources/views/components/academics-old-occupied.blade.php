<div class="academics-old-occupied-view h-100">
    <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
        <div class="card-body">
            <h5 class="main-font fw-bold mb-0 fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">
                <i class="bi bi-people me-2"></i>Seat Configuration (Old)
            </h5>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-3">
        <form id="academics-old-add-occupied-form">
            @csrf
            <div class="academics-old-add-occupied-result mb-2"></div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fze main-font text-capitalize">department</label>
                    <select class="form-select shadow-none fze main-font" id="academics-old-occ-dept" name="department">
                        <option value="">Choose Department</option>
                        @foreach(\App\Models\ClgDepartmentOld::where('deleted', 0)->get() as $dept)
                        <option value="{{ $dept->department }}">{{ $dept->department }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fze main-font text-capitalize">course</label>
                    <select class="form-select shadow-none fze main-font" id="academics-old-occ-course" name="course">
                        <option value="">Choose Department First</option>
                    </select>
                    <small class="old-seat-availability-msg fze mt-1 d-block fw-bold"></small>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fze main-font text-capitalize">session</label>
                    <select class="form-select shadow-none fze main-font" id="academics-old-occ-session" name="session">
                        <option value="">Choose Department & Course First</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fze main-font text-capitalize">year</label>
                    <select class="form-select shadow-none fze main-font" id="academics-old-occ-year" name="year">
                        <option value="">Select Session First</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fze main-font text-capitalize">month</label>
                    <select class="form-select shadow-none fze main-font" id="academics-old-occ-month" name="month">
                        <option value="">Select Course & Session First</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fze main-font text-capitalize">total seats</label>
                    <input type="number" class="form-control shadow-none fze main-font" name="total_seats" id="academics-old-occ-total" placeholder="e.g. 60" min="0">
                    <small class="text-muted fze main-font">Enter 0 for no limit. A batch with no seat config here cannot accept a new admission.</small>
                </div>
            </div>
            <button type="submit" class="btn btn-success px-4 py-2 fze shadow-none border-0">
                <i class="bi bi-save me-1"></i> Save Seat Config
            </button>
        </form>

        <hr class="my-3">

        <div class="row align-items-end mb-3">
            <div class="col-md-4">
                <label class="form-label fze main-font text-capitalize">filter by department</label>
                <select class="form-select shadow-none fze main-font" id="academics-old-occ-dept-filter">
                    <option value="">All Departments</option>
                    @foreach(\App\Models\ClgDepartmentOld::where('deleted', 0)->get() as $dept)
                    <option value="{{ $dept->department }}">{{ $dept->department }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fze main-font text-capitalize">filter by session</label>
                <select class="form-select shadow-none fze main-font" id="academics-old-occ-session-filter">
                    <option value="">All Sessions</option>
                    @foreach(\App\Models\ClgSessionOld::orderBy('session_name')->get() as $s)
                    <option value="{{ $s->session_name }}">{{ $s->session_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button class="btn btn-outline-secondary fze px-3 py-2 shadow-none" id="academics-old-occ-refresh-btn">
                    <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead style="background-color:#ffcbc8;">
                    <tr>
                        <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }}">#</th>
                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">Department</th>
                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">Course</th>
                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">Session</th>
                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}">Year</th>
                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}">Month</th>
                        <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }}">Total Seats</th>
                        <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }}">Occupied</th>
                        <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }}">Available</th>
                        <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }}">Status</th>
                        <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};width:120px;">Action</th>
                    </tr>
                </thead>
                <tbody id="academics-old-occ-tbody">
                    <tr><td colspan="11" class="text-center fze main-font py-3">Select filters to view data</td></tr>
                </tbody>
            </table>
        </div>
        <div id="academics-old-occ-empty" class="text-center text-muted fze py-4" style="display:none;">
            <i class="bi bi-info-circle me-2"></i>No records found.
        </div>
    </div>

    {{-- Edit Occupied Modal --}}
    <div class="modal fade" id="edit-occupied-old-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background-color:#ffcbc8;">
                    <h5 class="modal-title main-font fw-bold fze" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-pencil-square me-2"></i>Edit Seat Config</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-occupied-old-form">
                        @csrf @method('PATCH')
                        <input type="hidden" id="edit-occupied-old-id" name="id">
                        <div class="edit-occupied-old-result mb-3"></div>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label fze main-font text-capitalize">department</label><input type="text" class="form-control shadow-none fze main-font" id="edit-occupied-old-dept" name="department" readonly></div>
                            <div class="col-md-6"><label class="form-label fze main-font text-capitalize">course</label><input type="text" class="form-control shadow-none fze main-font" id="edit-occupied-old-course" name="course" readonly></div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">session</label><input type="text" class="form-control shadow-none fze main-font" id="edit-occupied-old-session" name="session" readonly></div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">year</label><input type="text" class="form-control shadow-none fze main-font" id="edit-occupied-old-year" name="year"></div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">month</label>
                                <select class="form-select shadow-none fze main-font" id="edit-occupied-old-month" name="month">
                                    <option value="January">January</option><option value="February">February</option><option value="March">March</option><option value="April">April</option><option value="May">May</option><option value="June">June</option><option value="July">July</option><option value="August">August</option><option value="September">September</option><option value="October">October</option><option value="November">November</option><option value="December">December</option>
                                </select>
                            </div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">total seats</label><input type="number" class="form-control shadow-none fze main-font" id="edit-occupied-old-total" name="total_seats" min="0"></div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">filled seats</label><input type="number" class="form-control shadow-none fze main-font" id="edit-occupied-old-filled" name="filled_seats" min="0"></div>
                        </div>
                        <button type="submit" class="btn web-btn-2 px-4 py-2 mt-3 fze"><i class="bi bi-save me-1"></i>Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
