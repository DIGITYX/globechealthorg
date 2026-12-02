@props(['viewSyllabuses' => [], 'departments' => []])

<div class="view-admin-syllabus h-100">
    <div class="card border-0 shadow bg-light w-100 overflow-auto">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <select class="form-select shadow-none fze main-font text-capitalize department-choose-for-syllabus-view">
                        <option value="">Select Department</option>
                        {{-- Filter from the real department master list (not the syllabus table,
                            which can contain stray/test department strings). Departments with no
                            syllabuses still appear and show "No syllabuses found". --}}
                        @forelse($departments as $dept)
                        @if($dept->has_syllabus)
                        <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>
                        @endif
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
                    <button class="btn shadow-none fze" id="syllabus-download-all-btn" style="background-color:{{ brand('primary', '#7a0202') }};color:#fff;display:none;" disabled>
                        <i class="fa-solid fa-file-pdf me-1"></i> Download All Syllabus
                    </button>
                </div>
            </div>
            <div class="show-result-view-admin-syllabus"></div>
            {{-- Inline editor for manually setting each subject's theory/practical hours --}}
            <div id="syllabus-hours-editor" class="d-none"></div>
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
            {{-- Client-side pagination bar (10 rows/page) — populated by admin-js --}}
            <div id="syllabus-pagination" class="d-flex justify-content-center align-items-center flex-wrap mt-3"></div>
        </div>
    </div>
</div>
