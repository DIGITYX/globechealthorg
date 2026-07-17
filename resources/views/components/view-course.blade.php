<div class="view-admin-courses h-100">
    <div class="card border-0 shadow bg-light w-100 overflow-auto">
        <div class="card-body" style="width: 120vw;">
            <select class="form-select shadow-none fze main-font text-capitalize mb-3 department-choose-for-course-view">
                <option>Select Department</option>
                @forelse($departmentView as $department)
                <option value="{{ $department->academic_department_name }}">{{ $department->academic_department_name }}</option>
                @empty
                <option value="">No Department added</option>
                @endforelse
            </select>
            <div class="show-result-view-admin-courses"></div>
            <table class="table table-bordered table-hover table-striped table-responsive">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize main-font fze text-start">sl. no.</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">department name</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">course name</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">short name</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">eligibility</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">duration</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">semester/year</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">semester/year count</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">admission fees</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">registration fees</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">semester/yearly fees</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">total fees</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">action</th>
                    </tr>
                </thead>
                <tbody id="view-courses-table">
                    <tr>
                        <td colspan="13" class="text-capitalize main-font fze">please choose the department first</td>
                    </tr>
                </tbody>
            </table>
            <div class="course-pagination-wrapper"></div>
        </div>
    </div>
</div>