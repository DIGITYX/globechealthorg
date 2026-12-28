<table class="table table-hover table-striped table-bordered table-responsive department-view-table">
    <thead>
        <tr>
            <th scope="col" class="text-capitalize main-font fze text-start">sl. no.</th>
            <th scope="col" class="text-capitalize main-font fze text-center">department name</th>
            <th scope="col" class="text-capitalize main-font fze text-center">description</th>
            <th scope="col" class="text-capitalize main-font fze text-center">syllabus</th>
            <th scope="col" class="text-capitalize main-font fze text-center">status</th>
            <th scope="col" class="text-capitalize main-font fze text-center">action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($departments as $department)
        <tr>
            <th scope="row" class="text-capitalize main-font fze text-start">{{ $loop->iteration }}</th>
            <td class="text-capitalize main-font fze text-center">{{ $department->academic_department_name }}</td>
            <td class="text-capitalize main-font fze">{{ $department->academic_department_content }}</td>
            <td class="text-center main-font fze">
                @if($department->has_syllabus)
                    <span class="badge bg-primary"><i class="bi bi-journal-bookmark me-1"></i>Will have Syllabus</span>
                @else
                    <span class="badge bg-secondary"><i class="bi bi-journal-x me-1"></i>No Syllabus</span>
                @endif
            </td>
            <td class="text-center main-font fze">
                @if($department->is_visible)
                    <span class="badge bg-success"><i class="bi bi-eye me-1"></i>Visible</span>
                @else
                    <span class="badge bg-secondary"><i class="bi bi-eye-slash me-1"></i>Hidden</span>
                @endif
                @if(!$department->requires_centre)
                    <span class="badge bg-info text-dark"><i class="bi bi-geo-alt-fill me-1"></i>No Study Centre</span>
                @endif
                @if($department->full_payment)
                    <span class="badge bg-warning text-dark"><i class="bi bi-cash-coin me-1"></i>Full Payment</span>
                @endif
                @if($department->no_marksheet)
                    <span class="badge bg-danger"><i class="bi bi-file-earmark-x me-1"></i>No Marksheet</span>
                @endif
            </td>
            <td class="d-flex justify-content-center align-items-center">
                <button type="button" data-id="{{ $department->id }}" data-visible="{{ $department->is_visible ? 1 : 0 }}" data-requires-centre="{{ $department->requires_centre ? 1 : 0 }}" data-has-syllabus="{{ $department->has_syllabus ? 1 : 0 }}" data-full-payment="{{ $department->full_payment ? 1 : 0 }}" data-no-marksheet="{{ $department->no_marksheet ? 1 : 0 }}" class="btn btn-info shadow-none border-0 me-2 edit-department" data-bs-toggle="modal" data-bs-target="#edit-department"><i class="fa-solid fa-pen-to-square"></i></button>
                <button type="button" class="btn btn-danger shadow-none border-0 delete-department" data-id="{{ $department->id }}"><i class="fa-solid fa-trash"></i></button>
            </td>
        </tr>
        @empty
        <tr>
            <th scope="row" class="text-capitalize main-font fze">1</th>
            <td class="text-capitalize main-font fze text-center">null</td>
            <td class="text-capitalize main-font fze text-center">null</td>
            <td class="text-capitalize main-font fze text-center">null</td>
            <td class="text-capitalize main-font fze text-center">null</td>
            <td class="text-capitalize main-font fze text-center">null</td>
        </tr>
        @endforelse
    </tbody>
</table>
