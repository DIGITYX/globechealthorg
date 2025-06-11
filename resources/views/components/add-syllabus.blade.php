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
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>