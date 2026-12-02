<x-DefaultLayout>
    <section id="student-portal" class="vh-100">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="main-font fw-bold fze-4">Student Portal</h2>
                <a href="{{ route('online-exam') }}" class="btn btn-sm fw-semibold mb-2" style="background:{{ brand('primary', '#7a0202') }};color:{{ brand('accent', '#FBD13A') }};"><i class="bi bi-laptop me-1"></i>Online Exam Portal</a>
                <div>
                    <span class="main-font fze me-3">Welcome, <strong>{{ session('student_name') }}</strong></span>
                    <form method="POST" action="{{ route('student-logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm main-font fze">Logout</button>
                    </form>
                </div>
            </div>

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>{{ session('success') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="row">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm mb-4" style="background-color: {{ brand('accent', '#fbd13a') }};">
                        <div class="card-body text-center">
                            @php
                                $profileImg = '';
                                if ($studentType === 'online') {
                                    $profileImg = $student->online_applicant_profile ?? '';
                                } else {
                                    $profileImg = $student->applicant_profile ?? '';
                                }
                            @endphp
                            <img src="{{ $profileImg ? asset('storage/' . $profileImg) : asset('assets/images/placeholder.jpg') }}" class="rounded-circle mb-3" style="height: 120px; width: 120px; object-fit: cover; border: 3px solid {{ brand('primary', '#7a0202') }};" alt="Student Photo">
                            <h5 class="main-font fw-bold">{{ $student->applicant_first_name ?? $student->online_applicant_name ?? '' }} {{ $student->applicant_last_name ?? '' }}</h5>
                            <p class="main-font fze mb-1">{{ $student->applicant_course ?? $student->online_applicant_chcourse ?? '' }}</p>
                            <p class="main-font fze">{{ $student->institute_name ?? $student->applicant_institute ?? 'Online' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="main-font fw-bold mb-0">Student Status</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $admissionStatus = $student->status ?? 'pending';
                            @endphp
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <p class="main-font fze mb-1"><strong>Enrollment No:</strong></p>
                                    @if($admissionStatus == 'approved')
                                        <p class="main-font fze">{{ session('student_enrollment') }}</p>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="main-font fze mb-1"><strong>Admission Status:</strong></p>
                                    @if($admissionStatus == 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($admissionStatus == 'reject')
                                        <span class="badge bg-danger">Rejected</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="main-font fze mb-1"><strong>Passout Status:</strong></p>
                                    @if($passout)
                                        @if($passout->status == 'approved')
                                            <span class="badge bg-success">Passout Approved</span>
                                        @elseif($passout->status == 'pending')
                                            <span class="badge bg-warning">Passout Pending</span>
                                        @else
                                            <span class="badge bg-danger">Passout Rejected</span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">Not Applied</span>
                                    @endif
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="main-font fze mb-1"><strong>Passout Date:</strong></p>
                                    <p class="main-font fze">{{ $passout && $passout->passout_date ? date('d-m-Y', strtotime($passout->passout_date)) : 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($passout && $passout->status == 'approved')
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="main-font fw-bold mb-0">Download Documents</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('consolidated-marksheet', session('student_enrollment')) }}" target="_blank" class="btn btn-primary main-font fze">
                                    <i class="fa-solid fa-file-lines me-2"></i>Consolidated Marksheet
                                </a>
                                <a href="{{ route('passout-migration', session('student_enrollment')) }}" target="_blank" class="btn btn-info main-font fze">
                                    <i class="fa-solid fa-passport me-2"></i>Migration Card
                                </a>
                                <a href="{{ route('passout-transcript', session('student_enrollment')) }}" target="_blank" class="btn btn-secondary main-font fze">
                                    <i class="fa-solid fa-file-invoice me-2"></i>Transcript
                                </a>
                                <a href="{{ route('passout-certificate', session('student_enrollment')) }}" target="_blank" class="btn btn-warning main-font fze">
                                    <i class="fa-solid fa-certificate me-2"></i>Certificate
                                </a>
                            </div>
                            <div class="mt-3">
                                <p class="main-font fze text-muted mb-1"><strong>Document Numbers:</strong></p>
                                <p class="main-font fze mb-1">Marksheet No: <strong>{{ $passout->consolidated_marksheet_no ?? 'N/A' }}</strong></p>
                                <p class="main-font fze mb-1">Migration No: <strong>{{ $passout->migration_no ?? 'N/A' }}</strong></p>
                                <p class="main-font fze mb-1">Transcript No: <strong>{{ $passout->transcript_no ?? 'N/A' }}</strong></p>
                                <p class="main-font fze mb-0">Certificate No: <strong>{{ $passout->certificate_no ?? 'N/A' }}</strong></p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #student-portal {
            background-color: {{ brand('soft', '#F9EFC8') }};
            min-height: 100vh;
        }
    </style>
    @endsection
</x-DefaultLayout>
