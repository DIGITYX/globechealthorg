<div class="nav-admin-id-card-generate-view h-100">
    <div class="card border-0 bg-light shadow w-100 overflow-auto">
        <div class="card-body">
            <h5 class="text-capitalize main-font fze fw-bold mb-3" style="color:{{ brand('primary', '#7a0202') }}">
                <i class="bi bi-person-vcard me-2"></i>admit card
            </h5>
            <table class="table table-bordered table-hover table-striped p-2">
                <thead>
                    <tr>
                        <th class="text-capitalize fze main-font">#</th>
                        <th class="text-capitalize fze main-font text-center">enrollment no</th>
                        <th class="text-capitalize fze main-font text-center">name</th>
                        <th class="text-capitalize fze main-font text-center">course</th>
                        <th class="text-capitalize fze main-font text-center">session</th>
                        <th class="text-capitalize fze main-font text-center">institute</th>
                        <th class="text-capitalize fze main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adminStudents as $student)
                    @if($student->status == 'approved')
                    <tr>
                        <th class="fze main-font">{{ $loop->iteration }}</th>
                        <td class="fze main-font text-center">{{ $student->applicant_enrollment_no }}</td>
                        <td class="fze main-font text-center text-capitalize">{{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}</td>
                        <td class="fze main-font text-center text-capitalize">{{ $student->applicant_course }}</td>
                        <td class="fze main-font text-center">{{ $student->applicant_course_session }}</td>
                        <td class="fze main-font text-center text-capitalize">{{ $student->institute_name }}</td>
                        <td class="fze main-font text-center">
                            <a href="{{ route('student-id-card', $student->application_no) }}" target="_blank"
                               class="btn web-btn-2 shadow-none fze"
                               data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Generate Admit Card">
                                <i class="bi bi-person-vcard"></i> Generate
                            </a>
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr><td colspan="7" class="text-center fze main-font">No approved students found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
