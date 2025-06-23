<div class="h-100 nav-online-application-all-download-view">
    <div class="card border-0 shadow bg-white">
        <div class="card-body">
            <table class="table table-bordered table-striped table-hover table-responsive online-all-download-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize main-font fze text-center">sl. no.</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">enrollment no</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">name</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($onlineApplications as $application)
                    @if($application->status == 'approved')
                    <tr>
                        <th scope="row" class="text-capitalize main-font fze text-center">{{ $loop->iteration }}</th>
                        <td class="text-capitalize main-font fze text-center">{{ $application->online_applicant_enrollment_no }}</td>
                        <td class="text-capitalize main-font fze text-center">{{ $application->online_applicant_name }}</td>
                        <td class="text-capitalize main-font fze d-flex align-items-center">
                            @if(in_array($application->online_applicant_enrollment_no, $submissonMarks))
                            <a href="{{ route('marksheet-show', $application->online_applicant_enrollment_no) }}"
                                data-bs-toggle="tooltip"
                                data-bs-placement="left"
                                data-bs-title="View Marksheet"
                                target="_blank"
                                class="btn btn-outline-primary w-100 shadow-none no-radius fze">
                                <i class="fa-solid fa-sheet-plastic"></i>
                            </a>
                            @endif
                            <a href="{{ route('student-id-card', $application->online_applicant_applicstion_no) }}" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="View Id Card" target="_blank" class="btn btn-outline-success w-100 shadow-none no-radius fze mx-2"><i class="fa-solid fa-id-card-clip"></i></a>
                            @php
                            $enrollment = $application->online_applicant_enrollment_no;
                            $marksheet = $submissonMarks[$enrollment] ?? null;
                            @endphp
                            @if($marksheet && $marksheet->main_dateofissue && $marksheet->main_examheld)
                            <a href="{{ route('certificate-view', $application->online_applicant_enrollment_no) }}" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="View Certificate" target="_blank" class="btn btn-outline-dark w-100 shadow-none no-radius fze"><i class="bi bi-file-plus"></i></a>
                            @endif
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>