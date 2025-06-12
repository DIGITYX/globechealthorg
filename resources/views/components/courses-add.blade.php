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
                    <option class="text-capitalize main-font fze">Choose Eligibility</option>
                    <option value="10th Plus or Equivalent" class="text-capitalize main-font fze">10th Plus or Equivalent</option>
                    <option value="12th Plus or Equivalent" class="text-capitalize main-font fze">12th Plus or Equivalent</option>
                    <option value="Diploma in a Relevant Field" class="text-capitalize main-font fze">Diploma in a Relevant Field</option>
                </select>
            </div>
            <div class="col-md-6 mb-2 ps-1">
                <select class="form-select shadow-none text-capitalize main-font fze" id="choose-duration" name="choose-duration">
                    <option value="" class="text-capitalize main-font fze">Choose Duration</option>
                    <option value="1 Month" class="text-capitalize fze web-font-2">1 Month</option>
                    <option value="3 Months" class="text-capitalize fze web-font-2">3 Months</option>
                    <option value="6 Months" class="text-capitalize fze web-font-2">6 Months</option>
                    <option value="1 Year" class="text-capitalize fze web-font-2">1 Year</option>
                    <option value="2 Years" class="text-capitalize fze web-font-2">2 Years</option>
                    <option value="3 Years" class="text-capitalize fze web-font-2">3 Years</option>
                    <option value="4 Years" class="text-capitalize fze web-font-2">4 Years</option>
                    <option value="5 Years" class="text-capitalize fze web-font-2">5 Years</option>
                    <option value="6 Years" class="text-capitalize fze web-font-2">6 Years</option>
                </select>
            </div>
            <div class="col-md-6 mb-2 pe-1">
                <select class="form-select shadow-none text-capitalize main-font fze" id="choose-sem-or-year" name="choose-sem-or-year">
                    <option value="" class="text-capitalize main-font fze">Choose Semester or Year</option>
                    <option value="Semester" class="web-font-2 font-500 fze">Semester</option>
                    <option value="Year" class="web-font-2 font-500 fze">Year</option>
                    <option value="Default" class="web-font-2 font-500 fze">Default</option>
                </select>
            </div>
            <div class="col-md-6 mb-2 ps-1">
                <select class="form-select shadow-none text-capitalize main-font fze" id="choose-sem-or-year-count" name="choose-sem-or-year-count">
                    <option value="" class="text-capitalize main-font fze">Semester/Year Count</option>
                    <option value="1" class="web-font-2 font-500 fze">One</option>
                    <option value="2" class="web-font-2 font-500 fze">Two</option>
                    <option value="3" class="web-font-2 font-500 fze">Three</option>
                    <option value="4" class="web-font-2 font-500 fze">Four</option>
                    <option value="5" class="web-font-2 font-500 fze">Five</option>
                    <option value="6" class="web-font-2 font-500 fze">Six</option>
                    <option value="7" class="web-font-2 font-500 fze">Seven</option>
                    <option value="8" class="web-font-2 font-500 fze">Eight</option>
                    <option value="9" class="web-font-2 font-500 fze">Nine</option>
                    <option value="10" class="web-font-2 font-500 fze">Ten</option>
                    <option value="11" class="web-font-2 font-500 fze">Eleven</option>
                    <option value="12" class="web-font-2 font-500 fze">Twelve</option>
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