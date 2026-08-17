<div class="add-syllabus-view h-100">
    <form id="add-syllabus-admin">
        @csrf
        <div class="show-result-of-syllabus mb-2"></div>
        <div class="row mb-3">
            <div class="col-md-6 pe-1">
                <select class="form-select shadow-none text-capitalize main-font fze" id="choose-syllabus-department" name="choose-syllabus-department">
                    <option value="">Choose Department</option>
                    @forelse($departmentView as $department)
                    @if($department->has_syllabus)
                    <option value="{{ $department->academic_department_name }}" class="text-capitalize main-font fze">{{ $department->academic_department_name }}</option>
                    @endif
                    @empty
                    <option value="" class="text-capitalize main-font fze">no department found</option>
                    @endforelse
                </select>
            </div>
            <div class="col-md-6 ps-1">
                <select class="form-select shadow-none text-capitalize main-font fze" id="choose-syllabus-course" name="choose-syllabus-course">
                    <option value="">Choose Course First</option>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4 pe-1">
                <label class="form-label text-capitalize main-font fze">course duration</label>
                <input type="text" class="form-control main-font fze shadow-none bg-light" id="choose-course-duration" name="choose-course-duration" readonly>
            </div>
            <div class="col-md-4 px-1">
                <label class="form-label text-capitalize main-font fze">course duration (hours)</label>
                <input type="text" class="form-control main-font fze shadow-none bg-light" id="choose-course-hours" name="choose-course-hours" readonly>
            </div>
            <div class="col-md-4 ps-1">
                <label class="form-label text-capitalize main-font fze">course year/semester type</label>
                <input type="text" class="form-control main-font fze shadow-none bg-light" id="choose-course-yearorsemester" name="choose-course-yearorsemester" readonly>
            </div>
        </div>
        <div class="row choose-syllabus-details mt-2"></div>
        <div class="syllabus-hours-summary d-none mb-2">
            <div class="alert fze py-2 mb-0" id="syllabus-hours-summary" role="alert"></div>
        </div>
        <div class="choose-syllabus-submit-row d-none mt-3">
            <button type="submit" class="btn btn-success px-4 py-2 fze shadow-none border-0">
                <i class="bi bi-check-circle me-1"></i> Submit Syllabus
            </button>
        </div>
    </form>
</div>