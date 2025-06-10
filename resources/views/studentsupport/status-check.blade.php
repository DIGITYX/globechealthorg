<x-online-admission pgheading="Online Admission - Status Check">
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
            <label for="student-dob" class="form-labell text-capitalize main-font fze">dob</label>
            <input type="date" class="form-control main-font fze shadow-none" id="student-dob" name="student-dob">
            @error('student-dob')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn btn-outline-success fze w-100 mt-3">Submit</button>
    </form>
</x-online-admission>