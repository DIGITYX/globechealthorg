<div class="nav-institute-old-student-date-entry-view h-100">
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
                            <button type="button" class="btn btn-outline-warning rounded-0 fze shadow-none reject-institute-old-students" data-id="{{ $oldStudent->enrollment_no }}" data-bs-toggle="modal" data-bs-target="#reject-institute-old-studentmodal"><i class="bi bi-x-lg" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Reject Student"></i></button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>