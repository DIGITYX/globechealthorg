<div class="view-admin-syllabus h-100">
    <div class="card border-0 shadow bg-light w-100 overflow-auto">
        <div class="card-body" style="width: 120vw;">
            <select class="form-select shadow-none fze main-font text-capitalize mb-3 department-choose-for-syllabus-view">
                <option value="">Select Department</option>
                @forelse($viewSyllabuses->pluck('department')->unique()->sort()->values() as $dept)
                <option value="{{ $dept }}">{{ $dept }}</option>
                @empty
                <option value="">No departments found</option>
                @endforelse
            </select>
            <div class="show-result-view-admin-syllabus"></div>
            <table class="table table-bordered table-hover table-striped table-responsive">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize main-font fze text-start">sl. no.</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">department</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">course name</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">semester</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">subject</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">theory max marks</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">theory max hours</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">practical max marks</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">practical max hours</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">action</th>
                    </tr>
                </thead>
                <tbody id="view-syllabus-table">
                    <tr>
                        <td colspan="10" class="text-capitalize main-font fze">please choose the department first</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
