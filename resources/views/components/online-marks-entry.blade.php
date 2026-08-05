<div class="h-100 nav-online-application-marks-entry-view">
    <div class="card border-0 shadow bg-white">
        <div class="card-body">
            <table class="table table-bordered table-striped table-hover table-responsive online-marks-entry-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize main-font fze text-center">sl. no.</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">enrollment no</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">name</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">deparment</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">course</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">session</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">months</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($onlinemarksentryApplications as $application)
                    @if($application->status == 'approved')
                    <tr>
                        <th scope="row" class="text-capitalize main-font fze text-center">{{ $loop->iteration }}</th>
                        <td class="text-capitalize main-font fze text-center">{{ $application->online_applicant_enrollment_no }}</td>
                        <td class="text-capitalize main-font fze text-center">{{ $application->online_applicant_name }}</td>
                        <td class="text-capitalize main-font fze text-center">{{ $application->online_applicant_cd }}</td>
                        <td class="text-capitalize main-font fze text-center">{{ $application->online_applicant_chcourse }}</td>
                        <td class="text-capitalize main-font fze text-center">{{ $application->online_applicant_csession }}</td>
                        <td class="text-capitalize main-font fze text-center">{{ $application->online_applicant_chmonths }}</td>
                        <td class="text-capitalize main-font fze text-center">
                            @if($application->online_applicant_enrollment_no)
                            <a href="{{ route('marksheet-edit', $application->online_applicant_enrollment_no) }}" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-file-invoice"></i></a>
                            @else
                            <span class="text-muted fze" title="No enrollment number generated yet">—</span>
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