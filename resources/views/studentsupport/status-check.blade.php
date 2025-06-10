<x-online-admission pgheading="Online Admission - Status Check">
    <form method="POST">
        <div class="mb-3">
            <label for="student-application-no" class="form-label text-capitalize main-font fze">application number</label>
            <input type="email" class="form-control" id="student-application-no">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" class="form-control" id="exampleInputPassword1">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="exampleCheck1">
            <label class="form-check-label" for="exampleCheck1">Check me out</label>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</x-online-admission>