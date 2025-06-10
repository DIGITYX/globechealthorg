<x-online-admission pgheading="Online Admission - Status Check">
    <form method="POST">
        <div class="mb-3">
            <label for="student-application-no" class="form-label text-capitalize main-font fze">application number</label>
            <input type="number" class="form-control main-font fze shadow-none" id="student-application-no" name="student-application-no">
        </div>
        <div class="mb-3">
            <label for="student-dob" class="form-labell text-capitalize main-font fze">dob</label>
            <input type="date" class="form-control main-font fze shadow-none" id="student-dob">
        </div>
        <button type="submit" class="btn btn-outline-success fze w-100 mt-3">Submit</button>
    </form>
</x-online-admission>