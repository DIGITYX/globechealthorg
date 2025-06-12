<div class="add-syllabus-view h-100">
    <form id="add-syllabus-admin">
        @csrf
        <div class="show-result-of-syllabus"></div>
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
            
        </div>
        <button type="submit" class="btn btn-success px-4 py-2 fze mt-4">Submit</button>
    </form>
</div>