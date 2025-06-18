<div class="nav-new-old-students-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-body">
            <table class="table table-bordered table-hover table-striped table-responsive old-application-student-table">
                <thead>
                    <tr>
                        <th scope="col" class="fze text-capitalize main-font text-center">sl. no.</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">admission number</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">enrollment number</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">profile</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">name</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">mobile no.</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">email</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($newoldStudentsview as $oldStudent)
                    <tr>
                        <th scope="row" class="fze text-capitalize main-font text-center">{{ $loop->iteration }}</th>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->serial_no }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->enrollment_no }}</td>
                        <td class="fze text-capitalize main-font text-center">
                            <a href="{{ url('storage/app/public'). '/' . $oldStudent->old_profile_img }}" target="_blank"><i class="bi bi-person-square"></i></a>
                        </td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->old_name }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->old_mobile_number }}</td>
                        <td class="fze main-font text-center">{{ $oldStudent->old_email }}</td>
                        <td class="fze text-capitalize main-font text-center">
                            <button type="button" class="btn btn-outline-primary shadow-none rounded-0 fze" data-bs-toggle="modal" data-bs-target="#show-{{ $oldStudent->enrollment_no }}">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @foreach($newoldStudentsview as $oldStudent)
    <div class="modal fade" id="show-{{ $oldStudent->enrollment_no }}" tabindex="-1" aria-labelledby="show-{{ $oldStudent->enrollment_no }}Label" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 main-font text-uppercase" id="show-{{ $oldStudent->enrollment_no }}Label">{{ $oldStudent->old_name }}</h1>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row border p-2">
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            enrollment no: {{ $oldStudent->enrollment_no }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            password: {{ $oldStudent->password }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            father name: {{ $oldStudent->old_fathername }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            mother name: {{ $oldStudent->old_mothername }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            aadhaar number: {{ $oldStudent->old_aadhaar_no }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            category: {{ $oldStudent->old_caste }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            gender: {{ $oldStudent->old_gender }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            religion: {{ $oldStudent->old_religion }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            physicallychallenged?: {{ $oldStudent->old_physicallychallenged }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            blood group: {{ $oldStudent->old_blood_grp }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            course department: {{ $oldStudent->old_course_department }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            course: {{ $oldStudent->old_course }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            session: {{ $oldStudent->old_session }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            months: {{ $oldStudent->old_months }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            nationality: {{ $oldStudent->old_nationality }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            institute name: {{ $oldStudent->old_centre }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            DOB: {{ $oldStudent->old_dob }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            Village: {{ $oldStudent->old_village }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            post: {{ $oldStudent->old_post }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            city: {{ $oldStudent->old_city }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            district: {{ $oldStudent->old_district }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            pincode: {{ $oldStudent->old_zip }}
                        </div>
                        <div class="col-md-6 d-flex align-items-center text-capitalize main-font fze mb-2 border">
                            state: {{ $oldStudent->old_state }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>