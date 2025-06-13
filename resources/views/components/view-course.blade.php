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
                <tbody>
                    @forelse($coursesView as $course)
                    <tr>
                        <th scope="row" class="text-capitalize main-font fze text-start">{{ $loop->iteration }}</th>
                        <td class="text-capitalize main-font fze">{{ $course->choose_course }}</td>
                        <td class="text-capitalize main-font fze">{{ $course->academic_course_name }}</td>
                        <td class="text-capitalize main-font fze">{{ $course->academic_course_short_name }}</td>
                        <td class="text-capitalize main-font fze">{{ $course->choose_eligibility }}</td>
                        <td class="text-capitalize main-font fze">{{ $course->choose_duration }}</td>
                        <td class="text-capitalize main-font fze">{{ $course->choose_sem_or_year }}</td>
                        <td class="text-capitalize main-font fze">{{ $course->choose_sem_or_year_count }}</td>
                        <td class="text-capitalize main-font fze">{{ $course->academic_admission_fees }}</td>
                        <td class="text-capitalize main-font fze">{{ $course->academic_registration_fees }}</td>
                        <td class="text-capitalize main-font fze">{{ $course->academic_semoryearly_fees }}</td>
                        <td class="text-capitalize main-font fze">{{ $course->academic_total_fees }}</td>
                        <td class="text-capitalize main-font fze"></td>
                    </tr>
                    @empty
                    <tr>
                        <th scope="row" class="text-capitalize main-font fze text-start">null</th>
                        <td class="text-capitalize main-font fze">null</td>
                        <td class="text-capitalize main-font fze">null</td>
                        <td class="text-capitalize main-font fze">null</td>
                        <td class="text-capitalize main-font fze">null</td>
                        <td class="text-capitalize main-font fze">null</td>
                        <td class="text-capitalize main-font fze">null</td>
                        <td class="text-capitalize main-font fze">null</td>
                        <td class="text-capitalize main-font fze">null</td>
                        <td class="text-capitalize main-font fze">null</td>
                        <td class="text-capitalize main-font fze">null</td>
                        <td class="text-capitalize main-font fze">null</td>
                        <td class="text-capitalize main-font fze"></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>