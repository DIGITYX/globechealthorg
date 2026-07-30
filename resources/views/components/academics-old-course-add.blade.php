<div class="academics-old-course-add-view h-100">
    <form id="academics-old-add-course-form" class="p-3 shadow-sm bg-light rounded-2">
        @csrf
        <div class="academics-old-add-course-result mb-3"></div>
        <div class="mb-3">
            <label for="academics-old-course-short-name" class="form-label text-capitalize main-font fze">course short name</label>
            <input type="text" class="form-control main-font fze shadow-none" id="academics-old-course-short-name" name="short_name" placeholder="e.g. DMLT">
        </div>
        <div class="mb-3">
            <label for="academics-old-course-name" class="form-label text-capitalize main-font fze">course full name</label>
            <input type="text" class="form-control main-font fze shadow-none" id="academics-old-course-name" name="course" placeholder="e.g. Diploma in Medical Laboratory Technology">
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="academics-old-course-duration" class="form-label text-capitalize main-font fze">duration</label>
                <input type="text" class="form-control main-font fze shadow-none" id="academics-old-course-duration" name="duration" placeholder="e.g. 1 Year">
            </div>
            <div class="col-md-4">
                <label for="academics-old-course-eligibility" class="form-label text-capitalize main-font fze">eligibility</label>
                <input type="text" class="form-control main-font fze shadow-none" id="academics-old-course-eligibility" name="eligibility" placeholder="e.g. 10+2">
            </div>
            <div class="col-md-4">
                <label for="academics-old-course-cert-body" class="form-label text-capitalize main-font fze">certification body</label>
                <select class="form-select shadow-none main-font fze" id="academics-old-course-cert-body" name="certification_body">
                    <option value="">-- Select --</option>
                    <option value="GHSC">GHSC</option>
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label for="academics-old-course-fees" class="form-label text-capitalize main-font fze">student fees (optional)</label>
            <input type="number" class="form-control main-font fze shadow-none" id="academics-old-course-fees" name="student_fees" placeholder="Enter fees amount">
        </div>
        <button type="submit" class="btn web-btn-2 px-4 py-2 shadow-none border-0 fze">Submit</button>
    </form>
</div>
