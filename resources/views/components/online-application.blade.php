<div class="online-application-from-website-view h-100">
    <div class="row">
        <div class="result-of-online-application"></div>
        @forelse($onlineApplication as $data)
        <div class="col-md-12 p-2">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <img src="{{ url('storage/app/public'). '/' . $data->online_applicant_profile }}" alt="{{ $data->online_applicant_name }}" style="height: 10vh; width: 10vh;" class="me-3">
                        <h5 class="card-title fze font-500 text-capitalize main-font me-5">{{ $data->online_applicant_name }}</h5>
                        <a href="tel:{{ $data->online_applicant_mobile_no }}" class="text-capitalize main-font d-block mb-1 me-2"><i class="fa-solid fa-phone me-2"></i>{{ $data->online_applicant_mobile_no }}</a>
                        <a href="mailto:{{ $data->online_applicant_email_id }}" class="main-font d-block"><i class="fa-solid fa-envelope-open-text me-2"></i>{{ $data->online_applicant_email_id }}</a>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal-{{ $data->online_applicant_applicstion_no }}" class="btn btn-outline-info shadow-none no-radius w-100 fze me-2"><i class="fa-solid fa-eye"></i></a>
                        <a href="javascript:void(0)" data-id="{{ $data->id }}" class="btn web-btn-2 shadow-none border-0 no-radius w-100 fze me-2 approved-btn"><i class="fa-solid fa-check"></i></a>
                        <a href="javascript:void(0)" data-id="{{ $data->id }}" data-bs-toggle="modal" data-bs-target="#reject-online-studentmodal" class="btn btn-outline-warning shadow-none no-radius w-100 fze me-2 reject-btn"><i class="fa-solid fa-xmark"></i></a>
                        <a href="javascript:void(0)" data-id="{{ $data->id }}" class="btn btn-outline-danger shadow-none no-radius w-100 fze delete-btn"><i class="fa-solid fa-trash"></i></a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-sm-3 p-2">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fze font-500 text-capitalize main-font">student name</h5>
                    <div class="mb-2">
                        <a href="tel:+91 9163715179" class="text-capitalize main-font d-block mb-1"><i class="fa-solid fa-phone me-2"></i>+91 9163715179</a>
                        <a href="mailto:example@gmail.com" class="main-font d-block"><i class="fa-solid fa-envelope-open-text me-2"></i>exampl@gmail.com</a>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="javascript:void(0)" class="btn btn-outline-info shadow-none no-radius w-100 fze me-2"><i class="fa-solid fa-eye"></i></a>
                        <a href="javascript:void(0)" class="btn web-btn-2 shadow-none border-0 no-radius w-100 fze me-2"><i class="fa-solid fa-check"></i></a>
                        <a href="javascript:void(0)" class="btn btn-outline-danger shadow-none no-radius w-100 fze"><i class="fa-solid fa-trash"></i></a>
                    </div>
                </div>
            </div>
        </div>
        @endforelse
    </div>
    @forelse($onlineApplication as $data)
    <div class="modal fade" id="modal-{{ $data->online_applicant_applicstion_no }}" tabindex="-1" aria-labelledby="modal-{{ $data->online_applicant_applicstion_no }}Label" aria-hidden="true">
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