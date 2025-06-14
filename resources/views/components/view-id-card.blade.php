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
                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal-{{ $student->application_no }}" class="btn btn-outline-info shadow-none no-radius w-100 fze me-2"><i class="fa-solid fa-eye" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="View Details"></i></a>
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
    @forelse($adminStudents as $data)
    <div class="modal fade rounded-0" id="modal-{{ $data->application_no }}" tabindex="-1" aria-labelledby="modal-{{ $data->application_no }}Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fze fw-semibold main-font text-capitalize" id="modal-{{ $data->application_no }}Label">View details of {{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}</h1>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered table-hover table-striped table-responsive">
                        <tbody>
                            <tr>
                                <td class="text-capitalize main-font fze">aadhaar no: {{ $data->applicant_aadhaar_no }}</td>
                                <td class="text-capitalize main-font fze">caste: {{ $data->applicant_caste }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">gender: {{ $data->applicant_gender }}</td>
                                <td class="text-capitalize main-font fze">religion: {{ $data->applicant_religion }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">physical challenged?</td>
                                <td class="text-capitalize main-font fze">{{ $data->applicant_physicallychallenged }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">blood group</td>
                                <td class="text-capitalize main-font fze">{{ $data->applicant_blood_grp }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">department</td>
                                <td class="text-capitalize main-font fze">{{ $data->applicant_course_department }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">course name</td>
                                <td class="text-capitalize main-font fze">{{ $data->applicant_course }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">session</td>
                                <td class="text-capitalize main-font fze">{{ $data->applicant_course_session }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">month</td>
                                <td class="text-capitalize main-font fze">{{ $data->applicant_course_month }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">nationality</td>
                                <td class="text-capitalize main-font fze">{{ $data->applicant_nationality }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">DOB</td>
                                <td class="text-capitalize main-font fze">{{ $data->applicant_dob }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">village</td>
                                <td class="text-capitalize main-font fze">{{ $data->applicant_village }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">post</td>
                                <td class="text-capitalize main-font fze">{{ $data->applicant_post }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">city</td>
                                <td class="text-capitalize main-font fze">{{ $data->applicant_city }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">district</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_district }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">pincode</td>
                                <td class="text-capitalize main-font fze">{{ $data->applicant_zip }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">state</td>
                                <td class="text-capitalize main-font fze">{{ $data->applicant_state }}</td>
                            </tr>
                             <tr>
                                <td class="text-capitalize main-font fze">institute name</td>
                                <td class="text-capitalize main-font fze">{{ $data->institute_name }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">last qualification</td>
                                <td class="text-capitalize main-font fze">
                                    {{ $data->academicDetails->last_qualification }}
                                    <div class="d-flex align-items-center">
                                        <a href="{{ url('storage/app/public'). '/' . $data->academicDetails->diploma }}" target="_blank" class="btn btn-primary rounded-0 px-4 py-2 text-capitalize shadow-none border-0 me-2">Diploma or Equivalent</a>
                                        <a href="{{ url('storage/app/public'). '/' . $data->academicDetails->class_twelveth }}" target="_blank" class="btn btn-primary rounded-0 px-4 py-2 text-capitalize shadow-none border-0 me-2">class 12th</a>
                                        <a href="{{ url('storage/app/public'). '/' . $data->academicDetails->class_tenth }}" target="_blank" class="btn btn-primary rounded-0 px-4 py-2 text-capitalize shadow-none border-0">class 10th</a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="modal fade" id="modal-demo" tabindex="-1" aria-labelledby="modal-demoLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modal-demoLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </div>
    @endforelse
</div>