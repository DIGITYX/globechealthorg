<x-online-admission pgheading="Online Admission - Status Check" :paymentSubmitted="$paymentSubmitted">
    @if(session('success'))
    <div class="alert alert-success fze alert-dismissible fade show" role="alert">
        <strong>{{ session('success') }}</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
        <strong>{{ session('error') }}</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if(session('rejected'))
    <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
        <strong>{{ session('rejected') }} & Due to: {{ session('dueto') }}.</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if(session('approved'))
    <div class="alert alert-success fze alert-dismissible fade show" role="alert">
        <strong>{{ session('approved') }}</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if(session('pending'))
    <div class="alert alert-warning fze alert-dismissible fade show" role="alert">
        <strong>{{ session('pending') }}</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if(session('can_resume'))
    <div class="card border-0 shadow-sm mb-3" style="background-color: #fff3cd;">
        <div class="card-body text-center">
            <h6 class="main-font fw-bold mb-2">Finish your application</h6>
            <p class="fze main-font text-muted mb-3">Your personal details were saved, but the academic details were never submitted. Continue from where you left off.</p>
            <a href="{{ route('online-application-resume') }}" class="btn web-btn-2 main-font fze px-4"><i class="bi bi-arrow-right-circle me-2"></i>Continue my application</a>
        </div>
    </div>
    @endif

    @if(session('pdf_generated'))
    <div class="alert alert-info fze alert-dismissible fade show" role="alert">
        <strong>{{ session('pdf_generated') }}</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('checked_application_no'))
    <div class="card border-0 shadow-sm mb-3" style="background-color: #f9f0c9;">
        <div class="card-body text-center">
            <h6 class="main-font fw-bold mb-2">Your Admission Form</h6>
            <p class="fze main-font text-muted mb-3">Download the filled-in application form for application no. {{ session('checked_application_no') }}.</p>
            <a href="{{ route('download-admission-pdf', session('checked_application_no')) }}" class="btn web-btn-2 main-font fze px-4"><i class="bi bi-file-earmark-pdf me-2"></i>Download Admission Form (PDF)</a>
        </div>
    </div>
    @else
    <p class="fze main-font text-muted mb-3"><i class="bi bi-info-circle me-1"></i>Enter your details below to see your status and download your admission form.</p>
    @endif

    <form method="POST" action="{{ route('status-check-admission') }}">
        @csrf
        <div class="mb-3">
            <label for="student-application-no" class="form-label text-capitalize main-font fze">application number</label>
            <input type="number" class="form-control main-font fze shadow-none" id="student-application-no" name="student-application-no">
            @error('student-application-no')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label for="student-dob" class="form-label text-capitalize main-font fze">dob</label>
            <input type="date" class="form-control main-font fze shadow-none" id="student-dob" name="student-dob">
            @error('student-dob')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label for="applicant-institute" class="form-label main-font fze">Institute <small class="text-muted">(leave blank for courses awarded online, e.g. Fellowship)</small></label>
            <select aria-label="Institute" class="form-select main-font fze shadow-none" id="applicant-institute" name="applicant-institute">
                <option value="">Not applicable / applied online</option>
                @forelse($allInstitute ?? [] as $institute)
                <option value="{{ $institute->institute_name }}" {{ old('applicant-institute') == $institute->institute_name ? 'selected' : '' }}>
                    {{ $institute->institute_name }}
                </option>
                @empty
                <option value="">No institute found</option>
                @endforelse
            </select>
            @error('applicant-institute')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn btn-outline-success fze w-100 mt-3">Submit</button>
    </form>

</x-online-admission>
