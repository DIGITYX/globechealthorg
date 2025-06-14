<x-DefaultLayout subheading="Edit Marksheet">
    <main class="container-fluid p-5 h-100" style="background-color: #FFF9F9;">
        <div class="card border-0 shadow h-100 w-100">
            <div class="card-body">
                <h2 class="text-center fze-4 fw-bold main-font text-uppercase mb-5">edit marksheet</h2>
                <table class="table table-bordered table-hover table-striped table-responsive">
                    <thead>
                        <tr>
                            <th scope="col" class="text-capitalize main-font fze text-center">enrollment no</th>
                            <th scope="col" class="text-capitalize main-font fze text-center">name</th>
                            <th scope="col" class="text-capitalize main-font fze text-center">father's/husband's name</th>
                            <th scope="col" class="text-capitalize main-font fze text-center">course name</th>
                            <th scope="col" class="text-capitalize main-font fze text-center">institute name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" class="shadow-none fze main-font form-control text-center" value="{{ $data->applicant_enrollment_no }}" readonly></td>
                            <td><input type="text" class="form-control shadow-none fze main-font text-center" value="{{ $data->applicant_first_name . ' ' . $data->applicant_last_name  }}" readonly></td>
                            <td><input type="text" class="shadow-none fze main-font form-control text-center" value="{{ $data->applicant_father_name }}" readonly></td>
                            <td><input type="text" class="shadow-none fze main-font form-control text-center" value="{{ $data->applicant_course }}" readonly></td>
                            <td><input type="text" class="shadow-none fze main-font form-control text-center" value="{{ $data->institute_name }}" readonly></td>
                        </tr>
                    </tbody>
                </table>
                @forelse($course as $semester)
                hello world
                @empty
                <h2 class="text-center fze-1 fw-bold main-font text-capitalize mt-5">no semester present for this course</h2>
                @endforelse
            </div>
        </div>
    </main>
</x-DefaultLayout>