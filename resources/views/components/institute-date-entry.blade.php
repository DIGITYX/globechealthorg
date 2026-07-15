<div class="nav-institute-approve-view h-100">
    <div class="card border-0 bg-light shadow w-100 overflow-auto">
        <div class="card-body" style="width: 100vw;">
            <table class="table table-bordered table-hover table-striped table-responsive p-2 institute-date-entry-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize fze main-font">sl. no.</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">application no</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">enrollment no</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">name</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">institute name</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">department</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">course</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">applied month</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">session</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">marksheet status</th>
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
                        <td class="text-capitalize fze main-font text-center">{{ $student->institute_name }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_department }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_month }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_session }}</td>
                        <td class="text-capitalize fze main-font text-center">
                            @if($student->marksheet_status === 'submitted')
                                <span class="badge bg-warning text-dark">Awaiting Review</span>
                            @elseif($student->marksheet_status === 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($student->marksheet_status === 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-secondary">Pending</span>
                            @endif
                        </td>
                        <td class="text-capitalize fze main-font text-center">
                            @if($student->marksheet_status === 'pending' || $student->marksheet_status === null)
                                {{-- Show Enter Marks button for pending marksheets --}}
                                <a href="{{ route('date-entry-marksheet-edit-institute', $student->applicant_enrollment_no) }}" class="btn btn-outline-info shadow-none fze btn-sm" target="_blank" rel="noopener noreferrer" title="Enter Marks">
                                    <i class="fa-solid fa-file-invoice me-1"></i>Enter Marks
                                </a>
                            @elseif($student->marksheet_status === 'submitted')
                                {{-- Show Awaiting Review badge (disabled) --}}
                                <span class="badge bg-warning text-dark fze">
                                    <i class="bi bi-hourglass-split me-1"></i>Awaiting Review
                                </span>
                            @elseif($student->marksheet_status === 'approved')
                                {{-- Show Approved badge (no edit) --}}
                                <span class="badge bg-success fze">
                                    <i class="bi bi-check-circle me-1"></i>Approved
                                </span>
                            @elseif($student->marksheet_status === 'rejected')
                                {{-- Show Edit & Resubmit button --}}
                                <a href="{{ route('date-entry-marksheet-edit-institute', $student->applicant_enrollment_no) }}" class="btn btn-outline-danger shadow-none fze btn-sm" target="_blank" rel="noopener noreferrer" title="Edit & Resubmit">
                                    <i class="fa-solid fa-pen me-1"></i>Edit & Resubmit
                                </a>
                            @endif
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
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>