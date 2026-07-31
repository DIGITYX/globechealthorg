<div class="nav-admin-old-marksentry-view h-100">
    <div class="card border-0 bg-light shadow w-100 overflow-auto">
        <div class="card-body" style="width: 100vw;">
            <table class="table table-bordered table-hover table-striped table-responsive p-2 old-admin-application-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize fze main-font">sl. no.</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">enrollment no</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">name</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">course</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">institute</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($newoldStudents as $student)
                    @if($student->status == 'approved')
                    <tr>
                        <th scope="row" class="text-capitalize fze main-font">{{ $loop->iteration }}</th>
                        <td class="text-capitalize fze main-font text-center">{{ $student->enrollment_no }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->old_name }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->old_course }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $student->old_centre }}</td>
                        <td class="text-capitalize fze main-font text-center">
                            <a href="{{ route('admin-old-marksheet-edit', $student->enrollment_no) }}" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer" title="Enter Marks (Auto-Approved)"><i class="fa-solid fa-file-invoice me-1"></i>Enter Marks</a>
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