<x-DefaultLayout>
    <x-Navbar />
    <div class="container-fluid mt-5">
    <div class="container mt-4">
    <h4 class="text-center bg-primary text-white p-2">Sample Application</h4>

    <div class="border p-3">
        <h5 class="text-primary">Application for employment</h5>

        <div class="mb-3">
            <label class="form-label">Date:</label>
            <input type="date" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Full names:</label>
            <input type="text" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Address:</label>
            <textarea class="form-control" rows="2"></textarea>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label class="form-label">Telephone:</label>
                <input type="text" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Fax:</label>
                <input type="text" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Position applied for:</label>
            <input type="text" class="form-control">
        </div>

        <div class="row">
            <div class="col-md-6">
                <label class="form-label">Expected salary:</label>
                <input type="text" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Age:</label>
                <input type="number" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">How many hours per week are you willing to work?</label>
            <input type="text" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Can you work nights?</label>
            <select class="form-select">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Type of employment desired:</label> <br>
            <input type="checkbox"> Full time
            <input type="checkbox"> Part time
            <input type="checkbox"> Any
        </div>

        <div class="mb-3">
            <label class="form-label">When are you available to begin working?</label>
            <div class="row">
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Date">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Month">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Year">
                </div>
            </div>
        </div>

        <h5 class="text-primary mt-4">Academic Qualifications</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Year</th>
                    <th>Institution attended</th>
                    <th>Degree attained</th>
                    <th>Specialization</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" class="form-control"></td>
                    <td><input type="text" class="form-control"></td>
                    <td><input type="text" class="form-control"></td>
                    <td><input type="text" class="form-control"></td>
                </tr>
            </tbody>
        </table>

        <h5 class="text-primary mt-4">Experience</h5>
        <div class="mb-3">
            <label class="form-label">Give details of previous employment history:</label>
            <textarea class="form-control" rows="3"></textarea>
        </div>

        <button class="btn btn-primary w-100">Submit Application</button>
    </div>
    </div>
    <x-Footer />
</x-DefaultLayout>