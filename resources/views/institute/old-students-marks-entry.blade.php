<div class="nav-new-old-students-marks-entry-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-body">
            <table class="table table-bordered table-hover table-striped table-responsive old-application-student-table">
                <thead>
                    <tr>
                        <th scope="col" class="fze text-capitalize main-font text-center">sl. no.</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">admission number</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">enrollment number</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">name</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($newoldStudents as $oldStudent)
                    @if($oldStudent->status == 'approved')
                    <tr>
                        <th scope="row" class="fze text-capitalize main-font text-center">{{ $loop->iteration }}</th>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->serial_no }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->enrollment_no }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->old_name }}</td>
                        <td class="fze text-capitalize main-font text-center">
                            <a href="{{ route('institute-old-marksheet-edit', $oldStudent->enrollment_no ) }}" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-file-invoice"></i></a>
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>