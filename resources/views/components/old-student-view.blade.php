<div class="nav-old-students-view h-100">
    @if(isset($oldStudentsConnectionError) && $oldStudentsConnectionError)
    <div class="alert alert-warning fze" role="alert">
        <strong>Legacy database connection is not configured.</strong> The old student records cannot be loaded. Please set <code>OLD_DB_DATABASE</code> in <code>.env</code> if this feature is needed.
    </div>
    @endif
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
                    @foreach($oldStudentsview as $oldStudent)
                    <tr>
                        <th scope="row" class="fze text-capitalize main-font text-center">{{ $loop->iteration }}</th>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->admission_no }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->enrollment_number }}</td>
                        <td class="fze text-capitalize main-font text-center">
                            <a href="{{ 'https://globechealth.ac.in/assets/img/student/' . $oldStudent->profile }}" target="_blank"><i class="bi bi-person-square"></i></a>
                        </td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->name }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->mobile_no }}</td>
                        <td class="fze main-font text-center">{{ $oldStudent->email_id }}</td>
                        <td class="fze text-capitalize main-font text-center"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>