<div class="nav-old-students-marks-entry-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-body">
            <table class="table table-bordered table-hover table-striped table-responsive old-application-student-table">
                <thead>
                    <tr>
                        <th scope="col" class="fze text-capitalize main-font text-center">sl. no.</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">enrollment no</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">name</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">course</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">semester statuses</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($newoldStudents as $oldStudent)
                    @if($oldStudent->status == 'approved')
                    @php
                        $semStatuses = $oldStudent->semesterStatuses;
                    @endphp
                    <tr>
                        <th scope="row" class="fze text-capitalize main-font text-center">{{ $loop->iteration }}</th>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->enrollment_no }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->old_name }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->old_course }}</td>
                        <td class="fze text-capitalize main-font text-center">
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
                        <td class="fze text-capitalize main-font text-center">
                            <a href="{{ route('institute-old-marksheet-edit', $oldStudent->enrollment_no ) }}" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer" title="Edit Marksheet"><i class="fa-solid fa-file-invoice"></i></a>
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted fze py-4">No approved old students found for marks entry.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>