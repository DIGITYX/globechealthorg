<div class="nav-institute-all-download-view h-100">
    <div class="card border-0 bg-light shadow w-100">
        <div class="card-body">
            <table class="table table-bordered table-hover table-striped table-responsive p-2 institute-all-download-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize fze main-font">sl. no.</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">application no</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">enrollment no</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">name</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instituteStudents as $student)
                    @if($student->status == 'approved')
                    <tr>
                        <th scope="row" class="text-capitalize fze main-font">{{ $loop->iteration }}</th>
                        <td class="text-capitalize fze main-font text-center">{{ $student->application_no }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_enrollment_no }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}</td>
                        <td class="text-capitalize fze main-font d-flex justify-content-center align-items-center">
                            <a href="{{ route('marksheet-show-institute-view', $student->applicant_enrollment_no) }}" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="View Marksheet First" target="_blank" class="btn btn-outline-primary shadow-none no-radius fze"><i class="fa-solid fa-sheet-plastic"></i></a>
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
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>