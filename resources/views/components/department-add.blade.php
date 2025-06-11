<div class="department-add-view h-100">
    <div class="department-result-view"></div>
    <form id="add-department-admin" class="p-3 shadow-sm bg-light">
        @csrf
        <div class="mb-3">
            <label for="academic-department-name" class="form-label text-capitalize main-font fze">department name</label>
            <input type="text" class="form-control main-font fze shadow-none" id="academic-department-name" name="academic-department-name">
        </div>
        <div class="mb-3">
            <label for="academic-department-content" class="form-label text-capitalize main-font fze">department description</label>
            <textarea class="form-control main-font fze shadow-none" id="academic-department-content" name="academic-department-content" style="height: 150px;"></textarea>
        </div>
        <button type="submit" class="btn btn-success px-4 py-2 shadow-none border-0">Submit</button>
    </form>
    <div class="card border-0 bg-light shadow-sm mt-2">
        <div class="card-body">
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
                    @forelse($departmentView as $department)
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
        </div>
    </div>
</div>