<div class="department-add-view h-100">
    <div class="department-result-view"></div>
    <form id="add-department-admin" class="p-3 shadow-sm bg-light">
        @csrf
        <div class="mb-3">
            <label for="academic-department-name" class="form-label text-capitalize main-font fze">department name</label>
            <input type="text" class="form-control main-font fze shadow-none" id="academic-department-name" name="academic-department-name">
        </div>
        <div class="mb-3">
            <label for="academic-department-content" class="form-label text-capitalize main-font fze">department description</label>
            <textarea class="form-control main-font fze shadow-none" id="academic-department-content" name="academic-department-content" style="height: 150px;"></textarea>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input shadow-none" id="academic-department-has-syllabus" name="academic-department-has-syllabus" value="1" checked>
            <label class="form-check-label main-font fze text-capitalize" for="academic-department-has-syllabus">
                <i class="bi bi-journal-bookmark me-1"></i> Will have Syllabus
            </label>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input shadow-none" id="academic-department-visibility" name="academic-department-visibility" value="1" checked>
            <label class="form-check-label main-font fze text-capitalize" for="academic-department-visibility">
                <i class="bi bi-eye me-1"></i> Show to Institutes
            </label>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input shadow-none" id="academic-department-requires-centre" name="academic-department-requires-centre" value="1" checked>
            <label class="form-check-label main-font fze text-capitalize" for="academic-department-requires-centre">
                <i class="bi bi-geo-alt me-1"></i> Needs a Study Centre <small class="text-muted fze">(untick for courses awarded online, e.g. Fellowship — the Study Centre field is then hidden on the admission form)</small>
            </label>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input shadow-none" id="academic-department-full-payment" name="academic-department-full-payment" value="1">
            <label class="form-check-label main-font fze text-capitalize" for="academic-department-full-payment">
                <i class="bi bi-cash-coin me-1"></i> Full Payment Only <small class="text-muted fze">(online admission: pay full course fee upfront, no post-approval payment)</small>
            </label>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input shadow-none" id="academic-department-no-marksheet" name="academic-department-no-marksheet" value="1">
            <label class="form-check-label main-font fze text-capitalize" for="academic-department-no-marksheet">
                <i class="bi bi-file-earmark-x me-1"></i> No Marksheet — different certificate <small class="text-muted fze">(institutes cannot submit marksheets for this department's courses)</small>
            </label>
        </div>
        <button type="submit" class="btn btn-success px-4 py-2 shadow-none border-0">Submit</button>
    </form>
    <div class="card border-0 bg-light shadow-sm mt-2">
        <div class="card-body">
            <x-department-table :departments="$departmentView" />
        </div>
    </div>
</div>