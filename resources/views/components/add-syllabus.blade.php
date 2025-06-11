<div class="add-syllabus-view h-100">
    <form>
        <div class="mb-3">
            <select class="form-select shadow-none text-capitalize main-font" id="choose-syllabus-department" name="choose-syllabus-department">
                <option value="">Choose Department</option>
                @forelse($allDepartments as $department)
                <option value="{{ $department->academic_department_name }}" class="text-capitalize main-font fze">{{ $department->academic_department_name }}</option>
                @empty
                <option value="" class="text-capitalize main-font fze">no department found</option>
                @endforelse
            </select>
        </div>
        <div class="mb-3">
            <select class="form-select shadow-none text-capitalize main-font" id="choose-syllabus-course" name="choose-syllabus-course">
                <option value="">Choose Course</option>
                @forelse($allDepartments as $department)
                <option value="{{ $department->academic_department_name }}" class="text-capitalize main-font fze">{{ $department->academic_department_name }}</option>
                @empty
                <option value="" class="text-capitalize main-font fze">no department found</option>
                @endforelse
            </select>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="exampleCheck1">
            <label class="form-check-label" for="exampleCheck1">Check me out</label>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>