<div class="view-admin-syllabus h-100">
    <div class="card border-0 shadow bg-light w-100 overflow-auto">
        <div class="card-body" style="width: 120vw;">
            <table class="table table-hover table-bordered table-striped syllabus-view-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize fze main-font text-center">sl. no.</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">department</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">course name</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">year</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">semester</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">subject</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">theory-maximum-marks</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">theory-maximum-hours</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">practical-maximum-marks</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">practical-maximum-hours</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">description</th>
                        <th scope="col" class="text-capitalize fze main-font text-center">action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($viewSyllabuses as $syllabus)
                    <tr>
                        <th scope="row" class="text-capitalize fze main-font text-center">{{ $loop->iteration }}</th>
                        <td class="text-capitalize fze main-font text-center">{{ $syllabus->department }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $syllabus->course }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $syllabus->year }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $syllabus->semester }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $syllabus->subject_name }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $syllabus->theory_max_marks }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $syllabus->theory_max_hours }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $syllabus->practical_max_marks }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $syllabus->practical_max_hours }}</td>
                        <td class="text-capitalize fze main-font text-center">{{ $syllabus->topic }}</td>
                        <td class="text-capitalize fze main-font text-center"></td>
                    </tr>
                    @empty
                    <tr>
                        <th scope="row" class="text-capitalize fze main-font text-center">{{ $loop->iteration }}</th>
                        <td class="text-capitalize fze main-font text-center"></td>
                        <td class="text-capitalize fze main-font text-center"></td>
                        <td class="text-capitalize fze main-font text-center"></td>
                        <td class="text-capitalize fze main-font text-center"></td>
                        <td class="text-capitalize fze main-font text-center"></td>
                        <td class="text-capitalize fze main-font text-center"></td>
                        <td class="text-capitalize fze main-font text-center"></td>
                        <td class="text-capitalize fze main-font text-center"></td>
                        <td class="text-capitalize fze main-font text-center"></td>
                        <td class="text-capitalize fze main-font text-center"></td>
                        <td class="text-capitalize fze main-font text-center"></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>