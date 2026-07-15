<div class="nav-institute-marksentry-view h-100">
    <div class="card border-0 bg-light shadow w-100 overflow-auto">
        <div class="card-body" style="width: 100vw;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="main-font fw-bold fze mb-0 text-capitalize"><i class="bi bi-file-invoice me-2"></i>Institute Marksheet Entry</h5>
                <small class="text-muted fze main-font">Marks entered here are auto-approved — no review needed</small>
            </div>
            <table class="table table-bordered table-hover table-striped table-responsive p-2 admin-institute-marksentry-table">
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
                        <th scope="col" class="text-capitalize fze main-font text-center">semester statuses</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instituteStudents as $student)
                    @if($student->status == 'approved')
                    @php
                        $semStatuses = $student->semesterStatuses;
                    @endphp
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
                            @if($semStatuses->isNotEmpty())
                                @foreach($semStatuses as $sem)
                                    @php
                                        $semBadge = match($sem->marksheet_status) {
                                            'saved' => 'bg-info text-dark',
                                            'submitted' => 'bg-warning text-dark',
                                            'approved' => 'bg-success',
                                            'rejected' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                        $semIcon = match($sem->marksheet_status) {
                                            'saved' => 'bi-save',
                                            'submitted' => 'bi-hourglass-split',
                                            'approved' => 'bi-check-circle',
                                            'rejected' => 'bi-x-circle',
                                            default => 'bi-clock'
                                        };
                                    @endphp
                                    <span class="badge {{ $semBadge }} fze me-1 mb-1" title="{{ $sem->marksheet_status }}">
                                        <i class="bi {{ $semIcon }} me-1"></i>{{ $sem->syllabus_year }}
                                    </span>
                                @endforeach
                            @else
                                <span class="badge bg-secondary fze">No semesters yet</span>
                            @endif
                        </td>
                        <td class="text-capitalize fze main-font text-center">
                            <a href="{{ route('admin-institute-marksheet-edit', $student->applicant_enrollment_no) }}" class="btn btn-outline-info shadow-none fze btn-sm" target="_blank" rel="noopener noreferrer" title="Enter Marks">
                                <i class="fa-solid fa-file-invoice me-1"></i>Enter Marks
                            </a>
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted fze py-4">No approved students found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
