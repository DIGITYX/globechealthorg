<x-online-admission pgheading="Online Admission - Status Check">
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
            <input type="date" class="form-control main-font fze shadow-none" id="student-dob">
            @error('student-dob')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn btn-outline-success fze w-100 mt-3">Submit</button>
    </form>
</x-online-admission>