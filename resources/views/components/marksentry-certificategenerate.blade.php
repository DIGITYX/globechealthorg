<div class="nav-admin-marksentry-view h-100">
    <div class="card border-0 bg-light shadow w-100 overflow-auto">
        <div class="card-body p-0" style="width: 120vw;">
            <table class="table table-bordered table-hover table-striped table-responsive p-2 admin-application-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize fze main-font">sl. no.</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">application no</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">enrollment no</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">name</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">father name</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">mother name</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">mobile no</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">department</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">course</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">applied month</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">session</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adminStudents as $student)
                    @if($student->status == 'approved')
                    <tr>
                        <th scope="row" class="text-capitalize fze main-font">{{ $loop->iteration }}</th>
                        <td class="text-capitalize fze main-font text-center">{{ $student->application_no }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_enrollment_no }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_father_name }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_mother_name }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_mobile_no }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_department }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_month }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_session }}</td>
                        <td class="text-capitalize fze main-font text-center">
                            <a href="{{ route('marksheet-edit', $student->applicant_enrollment_no) }}" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-file-invoice"></i></a>
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr>
                        <th scope="row" class="text-capitalize fze main-font">null</th>
                        <td class="text-capitalize fze main-font">null</td>
                        <td class="text-capitalize fze main-font">null</td>
                        <td class="text-capitalize fze main-font">null</td>
                        <td class="text-capitalize fze main-font">null</td>
                        <td class="text-capitalize fze main-font">null</td>
                        <td class="text-capitalize fze main-font">null</td>
                        <td class="text-capitalize fze main-font">null</td>
                        <td class="text-capitalize fze main-font">null</td>
                        <td class="text-capitalize fze main-font">null</td>
                        <td class="text-capitalize fze main-font">null</td>
                        <td class="text-capitalize fze main-font">null</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>