<div class="nav-institute-old-student-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-body">
            <div class="view-result-old-students-from-centre"></div>
            <table class="table table-bordered table-hover table-striped table-responsive old-application-student-table">
                <thead>
                    <tr>
                        <th scope="col" class="fze text-capitalize main-font text-center">sl. no.</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">admission number</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">enrollment number</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">profile</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">name</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">mobile no.</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">email</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($newOldstudents as $oldStudent)
                    <tr>
                        <th scope="row" class="fze text-capitalize main-font text-center">{{ $loop->iteration }}</th>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->serial_no }}</td>
                        <td class="fze text-capitalize main-font text-center">
                            @if($oldStudent->status == 'approved')
                            {{ $oldStudent->enrollment_no }}
                            @elseif($oldStudent->status == 'reject')
                            <span class="badge text-bg-danger text-capitalize">rejected</span>
                            @else
                            <span class="badge text-bg-primary text-capitalize">Approved pending!</span>
                            @endif
                        </td>
                        <td class="fze text-capitalize main-font text-center">
                            <a href="{{ url('storage/app/public'). '/' . $oldStudent->old_profile_img }}" target="_blank"><i class="bi bi-person-square"></i></a>
                        </td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->old_name }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->old_mobile_number }}</td>
                        <td class="fze main-font text-center">{{ $oldStudent->old_email }}</td>
                        <td class="fze text-capitalize main-font text-center">
                            <button type="button" class="btn btn-outline-primary shadow-none rounded-0 fze" data-bs-toggle="modal" data-bs-target="#show-{{ $oldStudent->enrollment_no }}">
                                <i class="bi bi-eye" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="View Student Details"></i>
                            </button>
                            <button type="button" class="btn btn-outline-success rounded-0 fze shadow-none approve-institute-old-students" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Approve Student" data-enrollmentno="{{ $oldStudent->enrollment_no }}"><i class="bi bi-check-lg"></i></button>
                            <button type="button" class="btn btn-outline-warning rounded-0 fze shadow-none reject-institute-old-students"  data-enrollmentno="{{ $oldStudent->enrollment_no }}" data-bs-toggle="modal" data-bs-target="#reject-institute-old-studentmodal"><i class="bi bi-x-lg" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Reject Student"></i></button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @foreach($newOldstudents as $oldStudent)
    <div class="modal fade" id="show-{{ $oldStudent->enrollment_no }}" tabindex="-1" aria-labelledby="show-{{ $oldStudent->enrollment_no }}Label" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 main-font text-uppercase" id="show-{{ $oldStudent->enrollment_no }}Label">{{ $oldStudent->old_name }}</h1>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row border p-2">
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            enrollment no: {{ $oldStudent->enrollment_no }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            password: {{ $oldStudent->password }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            father name: {{ $oldStudent->old_fathername }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            mother name: {{ $oldStudent->old_mothername }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            aadhaar number: {{ $oldStudent->old_aadhaar_no }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            category: {{ $oldStudent->old_caste }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            gender: {{ $oldStudent->old_gender }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            religion: {{ $oldStudent->old_religion }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            physicallychallenged?: {{ $oldStudent->old_physicallychallenged }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            blood group: {{ $oldStudent->old_blood_grp }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            course department: {{ $oldStudent->old_course_department }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            course: {{ $oldStudent->old_course }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            session: {{ $oldStudent->old_session }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            months: {{ $oldStudent->old_months }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            nationality: {{ $oldStudent->old_nationality }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            institute name: {{ $oldStudent->old_centre }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            DOB: {{ $oldStudent->old_dob }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            Village: {{ $oldStudent->old_village }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            post: {{ $oldStudent->old_post }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            city: {{ $oldStudent->old_city }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            district: {{ $oldStudent->old_district }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            pincode: {{ $oldStudent->old_zip }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border px-2">
                            state: {{ $oldStudent->old_state }}
                        </div>
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-center text-capitalize main-font fze">class 10th school/institution</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">class 10th board/council</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">class 10th full marks</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">class 10th marks obtained</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center text-capitalize main-font fze">{{ $oldStudent->old_class_tenschoolorinstitution }}</td>
                                        <td class="text-center text-capitalize main-font fze">{{ $oldStudent->old_class_tenboardorcouncil }}</td>
                                        <td class="text-center text-capitalize main-font fze">{{ $oldStudent->old_class_tenfullmarks }}</td>
                                        <td class="text-center text-capitalize main-font fze">{{ $oldStudent->old_class_tenmarksobtained }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-center text-capitalize main-font fze">class 12th school/institution</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">class 12th board/council</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">class 12th full marks</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">class 12th marks obtained</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center text-capitalize main-font fze">{{ $oldStudent->old_class_twschoolinstitution }}</td>
                                        <td class="text-center text-capitalize main-font fze">{{ $oldStudent->old_class_twboardorcouncil }}</td>
                                        <td class="text-center text-capitalize main-font fze">{{ $oldStudent->old_class_twfullmarks }}</td>
                                        <td class="text-center text-capitalize main-font fze">{{ $oldStudent->old_class_twmarksobtained }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-center text-capitalize main-font fze">graduation/professional college/institution</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">graduation/professional university/board/council</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">graduation/professional full marks</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">graduation/professional marks obtained</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center text-capitalize main-font fze">{{ $oldStudent->old_class_professionalinstitution }}</td>
                                        <td class="text-center text-capitalize main-font fze">{{ $oldStudent->old_class_professionalboard }}</td>
                                        <td class="text-center text-capitalize main-font fze">{{ $oldStudent->old_class_professionalfullmarks }}</td>
                                        <td class="text-center text-capitalize main-font fze">{{ $oldStudent->old_class_professionalmarksobtained }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-center text-capitalize main-font fze">aadhaar</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">class 10th document</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">class 12th document</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">graduation/professional document</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">online tranaction</th>
                                        <th scope="col" class="text-center text-capitalize main-font fze">offline tranaction</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center text-capitalize main-font fze">
                                            <a href="{{ url('storage/app/public'). '/' . $oldStudent->old_aadhaar_img }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i></a>
                                        </td>
                                        <td class="text-center text-capitalize main-font fze">
                                            <a href="{{ url('storage/app/public'). '/' . $oldStudent->old_class_tensupporteddocument }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i></a>
                                        </td>
                                        <td class="text-center text-capitalize main-font fze">
                                            <a href="{{ url('storage/app/public'). '/' . $oldStudent->old_class_twsupporteddocument }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i></a>
                                        </td>
                                        <td class="text-center text-capitalize main-font fze">
                                            <a href="{{ url('storage/app/public'). '/' . $oldStudent->old_class_professionalsupporteddocument }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i></a>
                                        </td>
                                        <td class="text-center text-capitalize main-font fze">
                                            <a href="{{ url('storage/app/public'). '/' . $oldStudent->applicant_transaction_supported_document }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i></a>
                                        </td>
                                        <td class="text-center text-capitalize main-font fze">
                                            <a href="{{ url('storage/app/public'). '/' . $oldStudent->applicant_transaction_supported_document_offline }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i></a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>