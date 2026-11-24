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
    @if(session('pdf_generated'))
    <div class="alert alert-info fze alert-dismissible fade show" role="alert">
        <strong>{{ session('pdf_generated') }}</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card border-0 shadow-sm mb-3" style="background-color: #f9f0c9;">
        <div class="card-body">
            <h6 class="main-font fw-bold text-center mb-3">Download Admission Form PDF</h6>
            <div class="input-group">
                <input type="text" class="form-control main-font fze shadow-none" id="pdf-application-no" placeholder="Enter Application Number">
                <a href="javascript:void(0)" class="btn web-btn-2 main-font fze" id="download-pdf-btn">Download PDF</a>
            </div>
        </div>
    </div>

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
            <label for="applicant-institute" class="form-label text-capitalize main-font fze">institute</label>
            <select aria-label="Institute" class="form-select main-font fze shadow-none" id="applicant-institute" name="applicant-institute">
                <option value="">Choose Institute</option>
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

    @section('extrajs')
    <script>
        document.getElementById('download-pdf-btn').addEventListener('click', function() {
            const appNo = document.getElementById('pdf-application-no').value.trim();
            if (!appNo) {
                alert('Please enter your application number');
                return;
            }
            window.open('{{ url("download-admission-pdf") }}/' + appNo, '_blank');
        });
    </script>
    @endsection
</x-online-admission>
