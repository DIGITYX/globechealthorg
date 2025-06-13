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
                        @forelse($data as $item)
                        <tr>
                            <td><input type="number" class="shadow-none fze main-font" value="{{ $item->applicant_enrollment_no }}"></td>
                            <td><input type="text" class="shadow-none fze main-font" value="{{ $item->applicant_first_name . ' ' . $item->applicant_last_name  }}"></td>
                            <td><input type="number" class="shadow-none fze main-font" value="{{ $item->applicant_father_name }}"></td>
                            <td><input type="number" class="shadow-none fze main-font" value="{{ $item->applicant_course }}"></td>
                            <td><input type="number" class="shadow-none fze main-font" value=""></td>
                        </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</x-DefaultLayout>