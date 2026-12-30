{{--
    Public result check. A student enters an enrollment number and date of
    birth and sees the marksheets the Council has already approved.

    Shows name, father's name, course, centre and marks only — no address,
    phone, e-mail, Aadhaar or photograph. This is an information copy, so the
    page carries no print or download button; the study centre issues the
    official marksheet.
--}}
<x-DefaultLayout subheading="Check Your Result">
    <x-Navbar />
    <section id="public-result" class="py-5">
        <div class="container-fluid p-5 pt-0 py-3">
            <div class="card border-0 py-2 shadow-sm mt-5" style="background-color: {{ brand('primary', '#7a0202') }}; margin-bottom: 4vh;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h1 class="fw-bold fze-4 second-font text-capitalize mb-0">check your result</h1>
                        <a href="{{ url('/') }}" class="btn web-btn-2 fze font-500"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to Home</a>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="main-font fze mb-4">Enter the enrollment number printed on your admission slip or identity card, and your date of birth exactly as recorded at admission.</p>

                            <form method="POST" action="{{ route('public-result-check') }}" class="row g-3 align-items-end">
                                @csrf
                                <div class="col-md-5">
                                    <label for="result-enrollment" class="form-label text-capitalize fze main-font font-500">enrollment number</label>
                                    <input type="text" class="form-control shadow-none fze main-font @error('enrollment_no') is-invalid @enderror"
                                        id="result-enrollment" name="enrollment_no" value="{{ old('enrollment_no', $enrollment) }}"
                                        maxlength="60" required autocomplete="off" placeholder="e.g. R202210001">
                                    @error('enrollment_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="result-dob" class="form-label text-capitalize fze main-font font-500">date of birth</label>
                                    <input type="date" class="form-control shadow-none fze main-font @error('dob') is-invalid @enderror"
                                        id="result-dob" name="dob" value="{{ old('dob', $dob) }}" required max="{{ now()->toDateString() }}">
                                    @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-3 d-grid">
                                    <button type="submit" class="btn web-btn fze font-500 py-2"><i class="bi bi-search me-1" aria-hidden="true"></i>View Result</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if($searched && $error === 'no-match')
                        <div class="alert alert-danger main-font fze" role="alert">
                            <i class="bi bi-x-octagon me-1" aria-hidden="true"></i>
                            <strong>No result found.</strong> The enrollment number and date of birth do not match any record with a published result. Check both, or ask your study centre.
                        </div>
                    @endif

                    @if($searched && $student)
                        <div class="card border-0 shadow-sm mb-4" style="background-color: #fff3e3;">
                            <div class="card-body p-4">
                                <h2 class="main-font fw-bold fze-2 text-capitalize mb-3"><i class="bi bi-person-badge me-2" aria-hidden="true"></i>student</h2>
                                <dl class="row mb-0 main-font fze">
                                    <dt class="col-sm-4 col-lg-3">Name</dt><dd class="col-sm-8 col-lg-9 fw-semibold">{{ $student['name'] ?? '—' }}</dd>
                                    @if($student['father'])<dt class="col-sm-4 col-lg-3">Father's name</dt><dd class="col-sm-8 col-lg-9">{{ $student['father'] }}</dd>@endif
                                    <dt class="col-sm-4 col-lg-3">Enrollment no.</dt><dd class="col-sm-8 col-lg-9">{{ $student['enrollment'] }}</dd>
                                    @if($student['course'])<dt class="col-sm-4 col-lg-3">Course</dt><dd class="col-sm-8 col-lg-9">{{ $student['course'] }}</dd>@endif
                                    @if($student['department'])<dt class="col-sm-4 col-lg-3">Department</dt><dd class="col-sm-8 col-lg-9">{{ $student['department'] }}</dd>@endif
                                    @if($student['centre'])<dt class="col-sm-4 col-lg-3">Study centre</dt><dd class="col-sm-8 col-lg-9">{{ $student['centre'] }}</dd>@endif
                                    @if($student['session'])<dt class="col-sm-4 col-lg-3">Session</dt><dd class="col-sm-8 col-lg-9">{{ $student['session'] }}</dd>@endif
                                </dl>
                            </div>
                        </div>
                    @endif

                    @if($searched && $error === 'not-published')
                        <div class="alert alert-warning main-font fze" role="alert">
                            <i class="bi bi-hourglass-split me-1" aria-hidden="true"></i>
                            <strong>Result not published yet.</strong> No marksheet has been approved for this enrollment number so far. Please check again later or ask your study centre.
                        </div>
                    @endif

                    @foreach($semesters as $semester)
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header border-0 d-flex justify-content-between align-items-center flex-wrap gap-2" style="background-color: {{ brand('primary', '#7a0202') }};">
                                <h2 class="main-font fw-bold fze-1 mb-0 text-white">{{ $semester['label'] }}</h2>
                                @if($semester['exam_held'])
                                    <span class="main-font fze text-white">Examination held: {{ \Illuminate\Support\Carbon::parse($semester['exam_held'])->format('F Y') }}</span>
                                @endif
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0 main-font fze">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="col-small">Code</th>
                                                <th scope="col">Subject</th>
                                                <th scope="col" class="text-end col-small">Max</th>
                                                <th scope="col" class="text-end col-secondary">Theory</th>
                                                <th scope="col" class="text-end col-secondary">Practical</th>
                                                <th scope="col" class="text-end">Total</th>
                                                <th scope="col">Grade</th>
                                                <th scope="col">Result</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($semester['rows'] as $row)
                                                <tr>
                                                    <td class="col-small">{{ $row->subject_code ?: '—' }}</td>
                                                    <td>{{ $row->subject_name }}</td>
                                                    <td class="text-end col-small">{{ (int) $row->theory_max_marks + (int) $row->practical_max_marks }}</td>
                                                    <td class="text-end col-secondary">{{ $row->theory_marks }}</td>
                                                    <td class="text-end col-secondary">{{ $row->practical_marks }}</td>
                                                    <td class="text-end fw-semibold">{{ $row->total_marks }}</td>
                                                    <td>{{ $row->grade ?: '—' }}</td>
                                                    <td>{{ $row->result ?: '—' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="fw-bold">
                                                <td class="col-small">&nbsp;</td>
                                                <td>Total</td>
                                                <td class="text-end col-small">{{ (int) $semester['max_total'] }}</td>
                                                <td class="col-secondary"></td>
                                                <td class="col-secondary"></td>
                                                <td class="text-end">{{ (int) $semester['obtained'] }}</td>
                                                <td colspan="2">
                                                    @if($semester['percentage'] !== null){{ $semester['percentage'] }}%@endif
                                                    @if($semester['all_pass'])<span class="badge text-bg-success ms-1">Pass</span>@endif
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            @if($semester['published_on'])
                                <div class="card-footer bg-white border-0 main-font fze text-muted">
                                    Published on {{ \Illuminate\Support\Carbon::parse($semester['published_on'])->format('d M Y') }}
                                </div>
                            @endif
                        </div>
                    @endforeach

                    @if($searched && $semesters->isNotEmpty())
                        <div class="alert alert-secondary main-font fze" role="note">
                            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                            This is an information copy for your own reference. The official marksheet is issued by your study centre. If anything here is wrong, contact your study centre.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #public-result { background-color: {{ brand('soft', '#F9EFC8') }}; min-height: 100vh; }
        #public-result .form-control, #public-result .btn { min-height: 44px; }
        /* On a phone the eight-column marksheet is cut back to what a student
           actually reads: subject, total, grade and result. */
        @media (max-width: 767.98px) {
            #public-result .col-secondary { display: none; }
        }
        @media (max-width: 575.98px) {
            #public-result .container-fluid { padding: 1rem !important; }
            #public-result .col-small { display: none; }
            #public-result table { font-size: .82rem; }
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>
