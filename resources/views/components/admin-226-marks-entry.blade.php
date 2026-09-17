<div class="nav-admin-226-marksentry-view h-100">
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
                        <th scope="col" class="text-capitalize fze main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody id="admin-226-marks-entry-tbody">
                    @forelse($newoldStudents as $student)
                    <tr>
                        <th scope="row" class="text-capitalize fze main-font">{{ $loop->iteration }}</th>
                        <td class="text-capitalize fze main-font text-center">{{ $student->enrollment_no }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->old_name }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->old_course }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->year ?: '-' }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->old_months ?: '-' }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->old_centre }}</td>
                        <td class="text-capitalize fze main-font text-center">
                            <a href="{{ route('admin-226-marksheet-edit', $student->enrollment_no) }}" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer" title="Enter Marks (Auto-Approved)"><i class="fa-solid fa-file-invoice me-1"></i>Enter Marks</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted fze py-4">No 22-26 students pending marks entry — all marksheets approved.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
