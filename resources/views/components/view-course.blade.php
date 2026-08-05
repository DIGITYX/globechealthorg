<div class="view-admin-courses h-100">
    <div class="card border-0 shadow bg-light w-100">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row gap-2 mb-3">
                <select class="form-select shadow-none fze main-font text-capitalize department-choose-for-course-view">
                    <option>Select Department</option>
                    @forelse($departmentView as $department)
                    <option value="{{ $department->academic_department_name }}">{{ $department->academic_department_name }}</option>
                    @empty
                    <option value="">No Department added</option>
                    @endforelse
                </select>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 fze"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control shadow-none fze main-font course-search-input border-start-0" placeholder="Search by course name, short name or eligibility..." aria-label="Search courses" />
                </div>
            </div>
            <div class="show-result-view-admin-courses"></div>
            <table class="table table-bordered table-hover table-striped">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize main-font fze text-start">sl. no.</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">course name</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">short name</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">eligibility</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">duration</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">duration (hours)</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">semester/year</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">semester/year count</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">total fees</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">action</th>
                    </tr>
                </thead>
                <tbody id="view-courses-table">
                    <tr>
                        <td colspan="10" class="text-capitalize main-font fze">please choose the department first</td>
                    </tr>
                </tbody>
            </table>
            <div class="course-pagination-wrapper"></div>
        </div>
    </div>
</div>