<div class="view-admin-syllabus h-100">
    <div class="card border-0 shadow bg-light w-100 overflow-auto">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <select class="form-select shadow-none fze main-font text-capitalize department-choose-for-syllabus-view">
                        <option value="">Select Department</option>
                        @forelse($viewSyllabuses->pluck('department')->unique()->sort()->values() as $dept)
                        <option value="{{ $dept }}">{{ $dept }}</option>
                        @empty
                        <option value="">No departments found</option>
                        @endforelse
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select shadow-none fze main-font text-capitalize" id="syllabus-course-filter">
                        <option value="">Select Department First</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn shadow-none fze" id="syllabus-download-all-btn" style="background-color:#7a0202;color:#fff;display:none;" disabled>
                        <i class="fa-solid fa-file-pdf me-1"></i> Download All Syllabus
                    </button>
                </div>
            </div>
            <div class="show-result-view-admin-syllabus"></div>
            <table class="table table-bordered table-hover table-striped table-responsive table-sm mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize main-font fze text-start">sl. no.</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">department</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">course name</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">subject code</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">subject</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">action</th>
                    </tr>
                </thead>
                <tbody id="view-syllabus-table">
                    <tr>
                        <td colspan="6" class="text-capitalize main-font fze">please choose the department first</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
