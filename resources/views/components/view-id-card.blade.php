<div class="id-card-view-data h-100">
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
                    <tr>
                        <th scope="row" class="text-capitalize fze main-font">{{ $loop->iteration }}</th>
                        <td class="text-capitalize fze main-font text-center">{{ $student->application_no }}</td>
                        <td class="text-capitalize fze main-font text-center">
                            @if($student->status == 'approved')
                            {{ $student->applicant_enrollment_no }}
                            @elseif($student->status == 'reject')
                            <span class="badge text-bg-danger text-capitalize">rejected</span>
                            @else
                            <span class="badge text-bg-primary text-capitalize">Approved pending!</span>
                            @endif
                        </td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_father_name }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_mother_name }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_mobile_no }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_department }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_month }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_session }}</td>
                        <td class="text-capitalize fze main-font text-center d-flex justify-content-center align-items-center">
                            <a href="javascript:void(0)" data-id="{{ $student->application_no }}" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Approve Student" class="btn web-btn-2 shadow-none border-0 no-radius w-100 fze me-2 approved-btn"><i class="fa-solid fa-check"></i></a>
                            <a href="javascript:void(0)" data-id="{{ $student->application_no }}" data-bs-toggle="modal" data-bs-target="#reject-online-studentmodal" class="btn btn-outline-warning shadow-none no-radius w-100 fze me-2 reject-btn"><i class="fa-solid fa-xmark" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Reject Student"></i></a>
                            <a href="javascript:void(0)" data-id="{{ $student->application_no }}" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Delete Student" class="btn btn-outline-danger shadow-none no-radius w-100 fze delete-btn"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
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