<table class="table table-hover table-striped table-bordered table-responsive department-view-table">
    <thead>
        <tr>
            <th scope="col" class="text-capitalize main-font fze text-start">sl. no.</th>
            <th scope="col" class="text-capitalize main-font fze text-center">department name</th>
            <th scope="col" class="text-capitalize main-font fze text-center">description</th>
            <th scope="col" class="text-capitalize main-font fze text-center">action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($departments as $department)
        <tr>
            <th scope="row" class="text-capitalize main-font fze text-start">{{ $loop->iteration }}</th>
            <td class="text-capitalize main-font fze text-center">{{ $department->academic_department_name }}</td>
            <td class="text-capitalize main-font fze">{{ $department->academic_department_content }}</td>
            <td class="d-flex justify-content-center align-items-center">
                <button type="button" data-id="{{ $department->id }}" class="btn btn-info shadow-none border-0 me-2 edit-department" data-bs-toggle="modal" data-bs-target="#edit-department"><i class="fa-solid fa-pen-to-square"></i></button>
                <button type="button" class="btn btn-danger shadow-none border-0 delete-department" data-id="{{ $department->id }}"><i class="fa-solid fa-trash"></i></button>
            </td>
        </tr>
        @empty
        <tr>
            <th scope="row" class="text-capitalize main-font fze">1</th>
            <td class="text-capitalize main-font fze text-center">null</td>
            <td class="text-capitalize main-font fze text-center">null</td>
            <td class="text-capitalize main-font fze text-center">null</td>
        </tr>
        @endforelse
    </tbody>
</table>
