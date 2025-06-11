<div class="course-add-view h-100">
    <form class="p-3 shadow-sm bg-light" id="add-course-admin">
        @csrf
        <div class="result-course-add"></div>
        <select class="form-select shadow-none text-capitalize main-font fze" id="choose-course" name="choose-course">
            <option value="" class="text-capitalize main-font fze">Choose Course Department</option>
            @forelse($departmentView as $department)
            <option value="{{ $department->academic_department_name }}" class="text-capitalize main-font fze">{{ $department->academic_department_name }}</option>
            @empty
            <option value="" class="text-capitalize main-font fze">no department found</option>
            @endforelse
        </select>
        <div class="my-2">
            <label for="academic-course-name" class="form-label text-capitalize main-font fze">course name</label>
            <input type="text" class="form-control main-font fze shadow-none" id="academic-course-name" name="academic-course-name">
        </div>
        <div class="row">
            <div class="col-md-12 mb-2">
                <label for="academic-course-short-name" class="form-label text-capitalize main-font fze">course short name</label>
                <input type="text" class="form-control main-font fze shadow-none" id="academic-course-short-name" name="academic-course-short-name">
            </div>
            <div class="col-md-6 mb-2 pe-1">
                <select class="form-select shadow-none text-capitalize main-font fze" id="choose-eligibility" name="choose-eligibility">
                    <option value="" class="text-capitalize main-font fze">Choose Eligibility</option>
                    <option value="1" class="text-capitalize main-font fze">One</option>
                    <option value="2" class="text-capitalize main-font fze">Two</option>
                    <option value="3" class="text-capitalize main-font fze">Three</option>
                </select>
            </div>
            <div class="col-md-6 mb-2 ps-1">
                <select class="form-select shadow-none text-capitalize main-font fze" id="choose-duration" name="choose-duration">
                    <option value="" class="text-capitalize main-font fze">Choose Duration</option>
                    <option value="1" class="text-capitalize main-font fze">One</option>
                    <option value="2" class="text-capitalize main-font fze">Two</option>
                    <option value="3" class="text-capitalize main-font fze">Three</option>
                </select>
            </div>
            <div class="col-md-6 mb-2 pe-1">
                <select class="form-select shadow-none text-capitalize main-font fze" id="choose-sem-or-year" name="choose-sem-or-year">
                    <option value="" class="text-capitalize main-font fze">Choose Semester or Year</option>
                    <option value="1" class="text-capitalize main-font fze">One</option>
                    <option value="2" class="text-capitalize main-font fze">Two</option>
                    <option value="3" class="text-capitalize main-font fze">Three</option>
                </select>
            </div>
            <div class="col-md-6 mb-2 ps-1">
                <select class="form-select shadow-none text-capitalize main-font fze" id="choose-sem-or-year-count" name="choose-sem-or-year-count">
                    <option value="" class="text-capitalize main-font fze">Semester/Year Count</option>
                    <option value="1" class="text-capitalize main-font fze">One</option>
                    <option value="2" class="text-capitalize main-font fze">Two</option>
                    <option value="3" class="text-capitalize main-font fze">Three</option>
                </select>
            </div>
            <div class="col-md-12 mb-2">
                <label for="academic-admission-fees" class="form-label text-capitalize main-font fze">admission fees</label>
                <input type="text" class="form-control main-font fze shadow-none" id="academic-admission-fees" name="academic-admission-fees">
            </div>
            <div class="col-md-6 mb-2 pe-1">
                <label for="academic-registration-fees" class="form-label text-capitalize main-font fze">registration fees</label>
                <input type="text" class="form-control main-font fze shadow-none" id="academic-registration-fees" name="academic-registration-fees">
            </div>
            <div class="col-md-6 mb-2 ps-1">
                <label for="academic-semoryearly-fees" class="form-label text-capitalize main-font fze">semester/yearly fees</label>
                <input type="text" class="form-control main-font fze shadow-none" id="academic-semoryearly-fees" name="academic-semoryearly-fees">
            </div>
            <div class="col-md-12 mb-2">
                <label for="academic-total-fees" class="form-label text-capitalize main-font fze">total fees</label>
                <input type="text" class="form-control main-font fze shadow-none" id="academic-total-fees" name="academic-total-fees">
            </div>
        </div>
        <button type="submit" class="btn btn-success fze px-4 py-2 mt-3">Submit</button>
    </form>
</div>