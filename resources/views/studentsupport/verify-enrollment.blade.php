<x-DefaultLayout>
    <section id="verify-enrollment">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm" style="background-color: {{ brand('accent', '#fbd13a') }};">
                        <div class="card-body p-4">
                            <h3 class="main-font fw-bold text-center mb-4">Enrollment Verification</h3>
                            <p class="main-font fze text-center mb-4">Verify your enrollment status and documents without login.</p>

                            @if(session('failed'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>{{ session('failed') }}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            @endif

                            @if(session('verified'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Student verified successfully!</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold">{{ session('student_name') }}</h5>
                                    <p class="main-font fze mb-1"><strong>Course:</strong> {{ session('student_course') }}</p>
                                    <p class="main-font fze mb-1"><strong>Institute:</strong> {{ session('student_institute') }}</p>
                                    <p class="main-font fze mb-1"><strong>Enrollment No:</strong> {{ session('enrollment_no') }}</p>
                                    <p class="main-font fze mb-1"><strong>Admission Status:</strong>
                                        @if(session('student_status') == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif(session('student_status') == 'reject')
                                            <span class="badge bg-danger">Rejected</span>
                                        @else
                                            <span class="badge bg-warning">Pending</span>
                                        @endif
                                    </p>
                                    <p class="main-font fze mb-1"><strong>Passout Status:</strong>
                                        @if(session('passout_status') == 'approved')
                                            <span class="badge bg-success">Passout Approved</span>
                                        @elseif(session('passout_status') == 'pending')
                                            <span class="badge bg-warning">Passout Pending</span>
                                        @elseif(session('passout_status') == 'rejected')
                                            <span class="badge bg-danger">Passout Rejected</span>
                                        @else
                                            <span class="badge bg-secondary">Not Applied</span>
                                        @endif
                                    </p>
                                    @if(session('passout_status') == 'approved')
                                    <div class="mt-3">
                                        <p class="main-font fze fw-bold">Documents:</p>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <a href="{{ route('consolidated-marksheet', session('enrollment_no')) }}" target="_blank" class="btn btn-primary btn-sm main-font fze">Marksheet</a>
                                            <a href="{{ route('passout-migration', session('enrollment_no')) }}" target="_blank" class="btn btn-info btn-sm main-font fze">Migration</a>
                                            <a href="{{ route('passout-transcript', session('enrollment_no')) }}" target="_blank" class="btn btn-secondary btn-sm main-font fze">Transcript</a>
                                            <a href="{{ route('passout-certificate', session('enrollment_no')) }}" target="_blank" class="btn btn-warning btn-sm main-font fze">Certificate</a>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif

                            <form method="POST" action="{{ route('verify-enrollment-check') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="enrollment-no" class="form-label main-font fze">Enrollment Number</label>
                                    <input type="text" class="form-control shadow-none" id="enrollment-no" name="enrollment-no" value="{{ old('enrollment-no') }}" placeholder="Enter Enrollment Number">
                                    @error('enrollment-no')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="dob" class="form-label main-font fze">Date of Birth</label>
                                    <input type="date" class="form-control shadow-none" id="dob" name="dob" value="{{ old('dob') }}">
                                    @error('dob')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="d-flex justify-content-center gap-2">
                                    <button type="submit" class="btn web-btn-3 px-4 py-2 fze font-500">Verify</button>
                                    <a href="{{ url('/') }}" class="btn btn-outline-secondary px-4 py-2 fze font-500">Back</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #verify-enrollment {
            min-height: 100vh;
            background-color: {{ brand('soft', '#F9EFC8') }};
        }
    </style>
    @endsection
</x-DefaultLayout>
