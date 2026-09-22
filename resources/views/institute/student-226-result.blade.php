<div class="nav-student-226-result-view h-100">
    <div class="container-fluid py-3">
        <div class="card border-0 bg-light shadow w-100">
            <div class="card-body">
                <table class="table table-bordered table-hover table-striped table-responsive p-2 old-application-student-table">
                    <thead>
                        <tr>
                            <th scope="col" class="text-capitalize fze main-font">sl. no.</th>
                            <th scope="col" class="text-capitalize fze main-font text-center">enrollment no</th>
                            <th scope="col" class="text-capitalize fze main-font text-center">name</th>
                            <th scope="col" class="text-capitalize fze main-font text-center">course</th>
                            <th scope="col" class="text-capitalize fze main-font text-center">year</th>
                            <th scope="col" class="text-capitalize fze main-font text-center">batch</th>
                            <th scope="col" class="text-capitalize fze main-font text-center">semester marksheets</th>
                        </tr>
                    </thead>
                    <tbody id="inst-s226-result-tbody">
                        @forelse($student226ResultStudents as $oldStu)
                        @php
                            $semStatuses = $oldStu->semesterStatuses226;
                        @endphp
                        <tr>
                            <th scope="row" class="text-capitalize fze main-font">{{ $loop->iteration }}</th>
                            <td class="text-capitalize fze main-font text-center">{{ $oldStu->enrollment_no }}</td>
                            <td class="text-capitalize fze main-font text-center">{{ $oldStu->old_name }}</td>
                            <td class="text-capitalize fze main-font text-center">{{ $oldStu->old_course }}</td>
                            <td class="text-capitalize fze main-font text-center">{{ $oldStu->year }}</td>
                            <td class="text-capitalize fze main-font text-center">{{ $oldStu->old_months ?? '-' }}</td>
                            <td class="text-capitalize fze main-font text-center">
                                @if($semStatuses->isNotEmpty())
                                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    @foreach($semStatuses as $sem)
                                        @if($sem->marksheet_status === 'approved')
                                        <a href="{{ route('226-marksheet-show-institute-semester', ['enrollmentno' => $oldStu->enrollment_no, 'syllabus_year' => $sem->syllabus_year]) }}"
                                           target="_blank"
                                           class="btn btn-success shadow-none fze no-radius"
                                           data-bs-toggle="tooltip"
                                           data-bs-placement="top"
                                           title="STATEMENT OF MARKS — {{ $sem->syllabus_year }}">
                                            <i class="bi bi-file-text me-1"></i> View Result — {{ $sem->syllabus_year }}
                                        </a>
                                        @else
                                        <span class="btn btn-outline-secondary shadow-none fze no-radius disabled" data-bs-toggle="tooltip" title="Not available">
                                            <i class="bi bi-lock me-1"></i> {{ $sem->syllabus_year }}
                                        </span>
                                        @endif
                                    @endforeach
                                    </div>
                                @else
                                    <span class="text-muted fze">No marksheets yet</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted fze py-4">No approved 22-26 students found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
