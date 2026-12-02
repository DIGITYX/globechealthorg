<div class="nav-admin-consolidated-marksheet-view h-100">
    <div class="card border-0 bg-light shadow w-100 overflow-auto">
        <div class="card-body">
            <h5 class="text-capitalize main-font fze fw-bold mb-3" style="color:{{ brand('primary', '#7a0202') }}">
                <i class="bi bi-file-earmark-text me-2"></i>consolidated marksheet
            </h5>
            <table class="table table-bordered table-hover table-striped p-2">
                <thead>
                    <tr>
                        <th class="text-capitalize fze main-font">#</th>
                        <th class="text-capitalize fze main-font text-center">enrollment no</th>
                        <th class="text-capitalize fze main-font text-center">name</th>
                        <th class="text-capitalize fze main-font text-center">father name</th>
                        <th class="text-capitalize fze main-font text-center">course</th>
                        <th class="text-capitalize fze main-font text-center">institute</th>
                        <th class="text-capitalize fze main-font text-center">passout date</th>
                        <th class="text-capitalize fze main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adminStudents as $student)
                    <tr>
                        <th class="fze main-font">{{ $loop->iteration }}</th>
                        <td class="fze main-font text-center">{{ $student->enrollment_no }}</td>
                        <td class="fze main-font text-center text-capitalize">{{ $student->student_name }}</td>
                        <td class="fze main-font text-center text-capitalize">{{ $student->father_name }}</td>
                        <td class="fze main-font text-center text-capitalize">{{ $student->course_name }}</td>
                        <td class="fze main-font text-center text-capitalize">{{ $student->institute_name }}</td>
                        <td class="fze main-font text-center">{{ $student->passout_date ? date('d-m-Y', strtotime($student->passout_date)) : 'N/A' }}</td>
                        <td class="fze main-font text-center">
                            <a href="{{ route('consolidated-marksheet', $student->enrollment_no) }}" target="_blank"
                               class="btn web-btn-2 shadow-none fze"
                               data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Generate Consolidated Marksheet">
                                <i class="bi bi-file-earmark-text"></i> Generate
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center fze main-font">No approved passout students found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
