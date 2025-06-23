<div class="nav-institute-old-student-all-download-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-body">
            <div class="view-result-old-students-from-centre"></div>
            <table class="table table-bordered table-hover table-striped table-responsive old-application-student-table">
                <thead>
                    <tr>
                        <th scope="col" class="fze text-capitalize main-font text-center">sl. no.</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">admission number</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">enrollment number</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">name</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">course</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">session</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">month</th>
                        <th scope="col" class="fze text-capitalize main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($newOldstudents as $oldStudent)
                    @if($oldStudent->status == 'approved')
                    <tr>
                        <th scope="row" class="fze text-capitalize main-font text-center">{{ $loop->iteration }}</th>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->serial_no }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->enrollment_no }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->old_name }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->old_course }}</td>
                        <td class="fze text-capitalize main-font text-center">{{ $oldStudent->old_session }}</td>
                        <td class="fze text-capitalize main-font text-center text-center">{{ $oldStudent->old_months }}</td>
                        <td class="fze text-capitalize main-font text-center">
                            <a href="{{ route('old-marksheet-show', $oldStudent->enrollment_no ) }}" target="_blank" class="btn btn-outline-primary fze rounded-0 w-100"><i class="fa-solid fa-sheet-plastic"></i></a>
                            <a href="{{ route('old-certificate', $oldStudent->enrollment_no ) }}" target="_blank" class="btn btn-outline-secondary ms-2 fze rounded-0 w-100"><i class="fa-solid fa-sheet-plastic"></i></a>
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>