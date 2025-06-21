<div class="nav-new-old-students-old-download-view h-100">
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
                    @foreach($newoldStudentsview as $oldStudent)
                    <tr>
                        <th scope="row" class="fze text-capitalize main-font text-center">{{ $loop->iteration }}</th>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->serial_no }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->enrollment_no }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->old_name }}</td>
                        <td class="fze text-capitalize main-font d-flex justify-content-center">
                            <a href="{{ route('old-marksheet-show', $oldStudent->enrollment_no) }}" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="View Marksheet" target="_blank" class="btn btn-outline-primary w-100 shadow-none no-radius fze"><i class="fa-solid fa-sheet-plastic"></i></a>
                            <a href="{{ route('old-certificate', $oldStudent->enrollment_no) }}" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="View Certificate" target="_blank" class="btn btn-outline-secondary w-100 shadow-none no-radius fze ms-2"><i class="fa-solid fa-sheet-plastic"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>