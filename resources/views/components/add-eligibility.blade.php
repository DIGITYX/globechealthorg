<div class="add-eligibility-view h-100">
    <form class="p-3 shadow-sm bg-light" id="add-eligibility-admin">
        @csrf
        <div class="result-eligibility-add mb-2"></div>
        <div class="row">
            <div class="col-md-6 mb-2 pe-1">
                <label class="form-label text-capitalize main-font fze">eligibility name</label>
                <input type="text" class="form-control main-font fze shadow-none" id="eligibility-name" name="name" placeholder="e.g. 10th Pass Or Equivalent">
            </div>
            <div class="col-md-3 mb-2 px-1">
                <label class="form-label text-capitalize main-font fze">qualification level <small class="text-danger">*</small></label>
                <select class="form-select shadow-none main-font fze" id="eligibility-level" name="qualification_level" required>
                    <option value="">Choose Level</option>
                    <option value="1">Level 1 — 10th Only</option>
                    <option value="2">Level 2 — 10th + 12th</option>
                    <option value="3">Level 3 — 10th + 12th + Diploma/Graduate</option>
                    <option value="4">Level 4 — 10th + Diploma (skip 12th)</option>
                </select>
                <small class="text-muted fze">Determines which academic fields appear in admission forms.</small>
            </div>
            <div class="col-md-3 mb-2 ps-1">
                <label class="form-label text-capitalize main-font fze">duration <small class="text-muted">(optional)</small></label>
                <input type="text" class="form-control main-font fze shadow-none" id="eligibility-duration" name="duration" placeholder="e.g. 2 Years">
            </div>
        </div>
        <button type="submit" class="btn btn-success fze px-4 py-2 mt-2">
            <i class="bi bi-plus-circle me-1"></i> Add Eligibility
        </button>
    </form>
</div>
