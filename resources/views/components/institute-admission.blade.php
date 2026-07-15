@props(['institutes'])

<div class="nav-institute-addmission-view h-100">
    <div class="card border-0 bg-light shadow w-100 overflow-auto">
        <div class="card-body" style="width: 120vw;">
            <div class="result-centre-admission-table"></div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                    <select id="admin-institute-admission-filter" class="form-select shadow-none fze main-font">
                        <option value="">-- All Institutes --</option>
                        @foreach($institutes as $institute)
                        <option value="{{ $institute->institute_name }}">{{ $institute->institute_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fze main-font text-capitalize">search application / enrollment</label>
                    <input id="admin-institute-admission-search" type="text" class="form-control shadow-none fze main-font" placeholder="Application no or Enrollment no">
                </div>
            </div>
            <table class="table table-bordered table-hover table-striped table-responsive p-2 institute-admission-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize fze main-font">sl. no.</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">application no</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">enrollment no</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">profile</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">name</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">institute name</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">father name</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">mother name</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">mobile no</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">department</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">course</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">applied month</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">session</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody id="institute-admission-tbody">
                    <tr id="institute-admission-loading">
                        <td colspan="14" class="text-center fze main-font py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>