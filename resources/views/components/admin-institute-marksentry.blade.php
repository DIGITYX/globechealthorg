<div class="nav-institute-marksentry-view h-100">
    <div class="card border-0 bg-light shadow w-100">
        <div class="card-body">
            <table class="table table-bordered table-hover table-striped table-responsive p-2 old-admin-application-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize fze main-font">sl. no.</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">enrollment no</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">name</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">course</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">year</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">month</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">institute</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">semester statuses</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody id="admin-institute-marks-entry-tbody">
                    @forelse($instituteStudents as $student)
                    @if($student->status == 'approved')
                    @php
                        $semStatuses = $student->semesterStatuses;
                    @endphp
                    <tr>
                        <th scope="row" class="text-capitalize fze main-font">{{ $loop->iteration }}</th>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_enrollment_no }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}@if($student->is_online ?? false) <span class="badge bg-info" style="font-size:0.6em;">online</span>@endif</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_year ?: '-' }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_month ?: '-' }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->institute_name }}</td>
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
                            {{-- An approved student with no enrollment number threw
                                 "Missing required parameter" out of route() and took the
                                 whole admin dashboard down with a 500. One bad row must
                                 not cost the office every other page, so the row says
                                 what is wrong instead. --}}
                            @if(trim((string) $student->applicant_enrollment_no) !== '')
                                <a href="{{ route('admin-institute-marksheet-edit', $student->applicant_enrollment_no) }}" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer" title="Enter Marks (Auto-Approved)">
                                    <i class="fa-solid fa-file-invoice me-1"></i>Enter Marks
                                </a>
                            @else
                                <span class="badge bg-warning text-dark fze" title="Approved but no enrollment number — give one in Admission Approved before marks can be entered.">No enrollment number</span>
                            @endif
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted fze py-4">No approved students found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
