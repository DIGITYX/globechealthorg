<div class="online-application-from-website-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-body">
            <div class="result-online-application-from-website-view"></div>
            <table class="table table-bordered table-hover table-striped table-responsive online-application-student-table">
                <thead>
                    <tr>
                        <th scope="col" class="fze text-capitalize main-font">sl. no.</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">application number</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">profile</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">name</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">mobile no.</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">email</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">institute</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($onlineApplication as $data)
                    <tr>
                        <th scope="row" class="main-font fze text-center">{{ $loop->iteration }}</th>
                        <td class="text-capitalize main-font fze text-center">{{ $data->online_applicant_applicstion_no }}</td>
                        <td class="text-center">
                           <a href="{{ asset('storage/'. $data->online_applicant_profile) }}" target="_blank" class="main-font fze"><i class="bi bi-file-earmark-person-fill"></i></a>
                        </td>
                        <td class="text-capitalize main-font fze text-center">{{ $data->online_applicant_name }}</td>
                        <td class="text-capitalize main-font fze text-center">
                            <a href="tel:{{ $data->online_applicant_mobile_no }}" class="text-capitalize main-font"><i class="fa-solid fa-phone me-2"></i>{{ $data->online_applicant_mobile_no }}</a>
                        </td>
                        <td class="main-font fze text-center">
                            <a href="mailto:{{ $data->online_applicant_email_id }}" class="main-font d-block"><i class="fa-solid fa-envelope-open-text me-2"></i>{{ $data->online_applicant_email_id }}</a>
                        </td>
                        <td class="main-font fze text-center text-capitalize">{{ $data->applicant_institute }}</td>
                        <td>
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal-{{ $data->online_applicant_applicstion_no }}" class="btn btn-outline-info shadow-none no-radius w-100 fze me-2"><i class="fa-solid fa-eye" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="View Details"></i></a>
                                <a href="javascript:void(0)" data-id="{{ $data->online_applicant_applicstion_no }}" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Approve Student" class="btn web-btn-2 shadow-none border-0 no-radius w-100 fze me-2 approved-btn"><i class="fa-solid fa-check"></i></a>
                                <a href="javascript:void(0)" data-id="{{ $data->online_applicant_applicstion_no }}" data-bs-toggle="modal" data-bs-target="#reject-online-studentmodal" class="btn btn-outline-warning shadow-none no-radius w-100 fze me-2 reject-btn"><i class="fa-solid fa-xmark" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Reject Student"></i></a>
                                <a href="javascript:void(0)" data-id="{{ $data->online_applicant_applicstion_no }}" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Delete Student" class="btn btn-outline-danger shadow-none no-radius w-100 fze me-2 delete-btn"><i class="fa-solid fa-trash"></i></a>
                                <a href="{{ route('download-admission-pdf', $data->online_applicant_applicstion_no) }}" target="_blank" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Download PDF" class="btn btn-outline-primary shadow-none no-radius w-100 fze ms-2"><i class="fa-solid fa-file-pdf"></i></a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <th scope="row">1</th>
                        <td>Null</td>
                        <td>Null</td>
                        <td>Null</td>
                        <td>Null</td>
                        <td>Null</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @forelse($onlineApplication as $data)
    <div class="modal fade rounded-0" id="modal-{{ $data->online_applicant_applicstion_no }}" tabindex="-1" aria-labelledby="modal-{{ $data->online_applicant_applicstion_no }}Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fze fw-semibold main-font text-capitalize" id="modal-{{ $data->online_applicant_applicstion_no }}Label">View details of {{ $data->online_applicant_name }}</h1>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered table-hover table-striped table-responsive">
                        <tbody>
                            <tr>
                                <td class="text-capitalize main-font fze">enrollment no</td>
                                <td class="text-capitalize main-font fze">
                                    @if($data->status == 'approved')
                                    {{ $data->online_applicant_enrollment_no }}
                                    @else
                                    Not Approved Yet.
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">Father name: {{ $data->online_applicant_father_name }}</td>
                                <td class="text-capitalize main-font fze">Mother name: {{ $data->online_applicant_mother_name }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">aadhaar no: {{ $data->online_applicant_aadhaar }}</td>
                                <td class="text-capitalize main-font fze">caste: {{ $data->online_applicant_caste }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">gender: {{ $data->online_applicant_gender }}</td>
                                <td class="text-capitalize main-font fze">religion: {{ $data->online_applicant_religion }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">physical challenged?</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_physical_status }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">admission type / semester-year</td>
                                <td class="main-font fze">{{ $data->admission_type ?? 'N/A' }} / {{ $data->semester_applied ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">marital status</td>
                                <td class="main-font fze">{{ $data->marital_status ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">whatsapp</td>
                                <td class="main-font fze">{{ $data->whatsapp_no ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">experience</td>
                                <td class="main-font fze">{{ $data->experience ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">reference through</td>
                                <td class="main-font fze">{{ $data->reference_through ?? 'N/A' }}@if($data->reference_contact) ({{ $data->reference_contact }})@endif</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">blood group</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_bg }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">department</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_cd }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">course name</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_chcourse }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">session</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_csession }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">month</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_chmonths }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">nationality</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_nationality }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">DOB</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_dob }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">village</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_village }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">post</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_post }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">city</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_city }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">district</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_district }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">pincode</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_zip }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">state</td>
                                <td class="text-capitalize main-font fze">{{ $data->online_applicant_state }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">payment mode</td>
                                <td class="text-capitalize main-font fze">
                                    @if($data->payment_mode)
                                        @if($data->payment_mode === 'online')
                                            <span class="badge bg-success">Online (Razorpay) — confirmed</span>
                                        @elseif($data->payment_mode === 'qr')
                                            <span class="badge bg-info">QR Code / UPI</span>
                                        @else
                                            <span class="badge bg-primary">NEFT / RTGS / Bank Transfer</span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">Not Submitted</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">transaction id</td>
                                <td class="text-capitalize main-font fze">{{ $data->payment_transaction_id ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">payment date / bank / amount</td>
                                <td class="main-font fze">{{ $data->payment_date?->format('d-m-Y') ?? 'N/A' }} / {{ $data->payment_bank ?: 'N/A' }} / {{ $data->payment_amount ? '₹' . number_format($data->payment_amount, 2) : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">payment screenshot</td>
                                <td class="text-capitalize main-font fze">
                                    @if($data->payment_document)
                                        <a href="{{ asset('storage/' . $data->payment_document) }}" target="_blank" class="btn btn-primary rounded-0 px-3 py-1 text-capitalize shadow-none border-0 fze">
                                            <i class="bi bi-file-earmark-image me-1"></i>View Receipt
                                        </a>
                                    @else
                                        <span class="text-muted fze">No document uploaded</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">payment status</td>
                                <td class="text-capitalize main-font fze">
                                    @if($data->payment_status === 'submitted')
                                        <span class="badge bg-warning text-dark">Pending Approval</span>
                                    @elseif($data->payment_status === 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($data->payment_status === 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @else
                                        <span class="badge bg-secondary">Not Submitted</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-capitalize main-font fze">last qualification</td>
                                <td class="text-capitalize main-font fze">
                                    {{ $data->academicDetails?->last_qualification ?? 'N/A' }}
                                    @if($data->academicDetails && count($data->academicDetails->qualificationRows()))
                                    <div class="table-responsive my-2">
                                        <table class="table table-sm table-bordered mb-0 fze">
                                            <thead><tr><th>Exam</th><th>School / College</th><th>Board / University</th><th>Passing</th><th>Marks</th><th>%</th></tr></thead>
                                            <tbody>
                                            @foreach($data->academicDetails->qualificationRows() as $q)
                                                <tr><td>{{ $q['label'] }}@if($q['name']) ({{ $q['name'] }})@endif</td><td>{{ $q['school'] }}</td><td>{{ $q['board'] }}</td><td>{{ $q['passing'] }}</td><td>{{ $q['marks'] }}</td><td>{{ $q['percentage'] }}</td></tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @endif
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        @if($data->academicDetails?->professional_document)
                                        <a href="{{ asset('storage/'. $data->academicDetails->professional_document) }}" target="_blank" class="btn btn-primary rounded-0 px-4 py-2 text-capitalize shadow-none border-0">professional</a>
                                        @endif
                                        @if($data->academicDetails?->experience_document)
                                        <a href="{{ asset('storage/'. $data->academicDetails->experience_document) }}" target="_blank" class="btn btn-primary rounded-0 px-4 py-2 text-capitalize shadow-none border-0">experience</a>
                                        @endif
                                        <a href="{{ $data->academicDetails?->diploma ? asset('storage/'. $data->academicDetails->diploma) : 'javascript:void(0)' }}" target="_blank" class="btn btn-primary rounded-0 px-4 py-2 text-capitalize shadow-none border-0 me-2 {{ !$data->academicDetails?->diploma ? 'disabled opacity-50' : '' }}">Diploma or Equivalent</a>
                                        <a href="{{ $data->academicDetails?->class_twelveth ? asset('storage/'. $data->academicDetails->class_twelveth) : 'javascript:void(0)' }}" target="_blank" class="btn btn-primary rounded-0 px-4 py-2 text-capitalize shadow-none border-0 me-2 {{ !$data->academicDetails?->class_twelveth ? 'disabled opacity-50' : '' }}">class 12th</a>
                                        <a href="{{ $data->academicDetails?->class_tenth ? asset('storage/'. $data->academicDetails->class_tenth) : 'javascript:void(0)' }}" target="_blank" class="btn btn-primary rounded-0 px-4 py-2 text-capitalize shadow-none border-0 {{ !$data->academicDetails?->class_tenth ? 'disabled opacity-50' : '' }}">class 10th</a>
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