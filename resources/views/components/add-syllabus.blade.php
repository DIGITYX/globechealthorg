<div class="add-syllabus-view h-100">
    <form id="add-syllabus-admin">
        @csrf
        <div class="mb-3">
            <select class="form-select shadow-none text-capitalize main-font fze" id="choose-syllabus-department" name="choose-syllabus-department">
                <option value="">Choose Department</option>
                @forelse($departmentView as $department)
                <option value="{{ $department->academic_department_name }}" class="text-capitalize main-font fze">{{ $department->academic_department_name }}</option>
                @empty
                <option value="" class="text-capitalize main-font fze">no department found</option>
                @endforelse
            </select>
        </div>
        <div class="mb-3">
            <select class="form-select shadow-none text-capitalize main-font fze" id="choose-syllabus-course" name="choose-syllabus-course">
                <option value="">Choose Course</option>
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 pe-1">
                <label for="choose-course-duration" class="form-label text-capitalize main-font fze">course duration</label>
                <input type="text" class="form-control main-font fze shadow-none" id="choose-course-duration" name="choose-course-duration">
            </div>
            <div class="col-md-6 ps-1">
                <label for="choose-course-yearorsemester" class="form-label text-capitalize main-font fze">course year/semester</label>
                <input type="text" class="form-control main-font fze shadow-none" id="choose-course-yearorsemester" name="choose-course-yearorsemester">
            </div>
        </div>
        <div class="row choose-syllabus-details mt-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <select class="form-select shadow-none text-capitalize main-font fze">
                        <option value="">Choose Year</option>
                        <option value="1st Year">1st Year</option>
                    </select>
                    <div class="row mt-3">
                        <div class="col-md-12 mb-2">
                            <label for="choose-course-subject-name" class="form-label text-capitalize main-font fze">subject name</label>
                            <input type="text" class="form-control main-font fze shadow-none" id="choose-course-subject-name" name="choose-course-subject-name">
                        </div>
                        <div class="col-md-6 mb-2 pe-1">
                            <label for="choose-course-theory-maximum-marks" class="form-label text-capitalize main-font fze">theory maximum marks</label>
                            <input type="text" class="form-control main-font fze shadow-none" id="choose-course-theory-maximum-marks" name="choose-course-theory-maximum-marks">
                        </div>
                        <div class="col-md-6 mb-2 ps-1">
                            <label for="choose-course-theory-maximum-hours" class="form-label text-capitalize main-font fze">theory maximum hours</label>
                            <input type="text" class="form-control main-font fze shadow-none" id="choose-course-theory-maximum-hours" name="choose-course-theory-maximum-hours">
                        </div>
                        <div class="col-md-6 mb-2 pe-1">
                            <label for="choose-course-practical-maximum-marks" class="form-label text-capitalize main-font fze">practical maximum marks</label>
                            <input type="text" class="form-control main-font fze shadow-none" id="choose-course-practical-maximum-marks" name="choose-course-practical-maximum-marks">
                        </div>
                        <div class="col-md-6 mb-2 ps-1">
                            <label for="choose-course-practical-maximum-hours" class="form-label text-capitalize main-font fze">practical maximum hours</label>
                            <input type="text" class="form-control main-font fze shadow-none" id="choose-course-practical-maximum-hours" name="choose-course-practical-maximum-hours">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label for="choose-course-topics" class="form-label text-capitalize main-font fze">topic</label>
                            <textarea class="form-control main-font fze shadow-none" id="choose-course-topics" name="choose-course-topics" style="height: 150px;"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-success px-4 py-2 fze mt-4">Submit</button>
    </form>
</div>