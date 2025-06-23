<x-DefaultLayout subheading="Edit Marksheet">
    <main class="container-fluid p-5 h-100 w-100" style="background-color: #FFF9F9;">
        <form action="{{ route('marksheet-submit') }}" method="POST">
            @csrf
            <div class="card border-0 shadow h-100 w-100">
                <div class="card-body">
                    @if(session('success'))
                    <div class="alert alert-success fze text-center alert-dismissible fade show" role="alert">
                        <strong>{{ session('success') }}</strong>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif
                    @if(session('error'))
                    <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                        <strong>{{ session('error') }}</strong>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif
                    <h2 class="text-center fze-4 fw-bold main-font text-uppercase mb-5">edit marksheet</h2>
                    <table class="table table-bordered table-hover table-striped table-responsive">
                        <thead>
                            <tr>
                                <th scope="col" class="text-capitalize main-font fze text-center">enrollment no</th>
                                <th scope="col" class="text-capitalize main-font fze text-center">name</th>
                                <th scope="col" class="text-capitalize main-font fze text-center">father's/husband's name</th>
                                <th scope="col" class="text-capitalize main-font fze text-center">course name</th>
                                <th scope="col" class="text-capitalize main-font fze text-center">institute name</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" class="shadow-none fze main-font form-control text-center" value="{{ $data->applicant_enrollment_no ?? $data->online_applicant_enrollment_no }}" id="edit-student-enrollment-no" name="edit-student-enrollment-no" readonly></td>
                                <td><input type="text" class="form-control shadow-none fze main-font text-center" value="{{ $data->applicant_first_name && $data->applicant_last_name
                                ? $data->applicant_first_name . ' ' . $data->applicant_last_name
                                : $data->online_applicant_name }}" id="edit-student-name" name="edit-student-name" readonly></td>
                                <td><input type="text" class="shadow-none fze main-font form-control text-center" value="{{ $data->applicant_father_name ?? $data->online_applicant_father_name }}" id="edit-student-father-name" name="edit-student-father-name" readonly></td>
                                <td><input type="text" class="shadow-none fze main-font form-control text-center" value="{{ $data->applicant_course ?? $data->online_applicant_chcourse }}" id="edit-student-course-name" name="edit-student-course-name" readonly></td>
                                <td><input type="text" class="shadow-none fze main-font form-control text-center" value="{{ $data->institute_name ?? $data->applicant_institute }}" id="edit-student-institute-name" name="edit-student-institute-name" readonly></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="row gap-2 mt-2">
                        <div class="col">
                            <label for="main-date-of-issue" class="form-label text-capitalize main-font fze">date of issue for all</label>
                            <input type="date" name="main-date-of-issue" id="main-date-of-issue" class="form-control shadow-none fze main-font">
                        </div>
                        <div class="col">
                            <label for="main-date-of-issue" class="form-label text-capitalize main-font fze">date of exam held all</label>
                            <input type="date" name="main-exam-held" id="main-exam-held" class="form-control shadow-none fze main-font">
                        </div>
                    </div>
                    @if($courses->isNotEmpty())
                    <div class="my-4">
                        <label for="semesterSelect" class="form-label fw-bold text-capitalize main-font fze">select semester</label>
                        <select id="semesterSelect" class="form-select shadow-none fze main-font text-capitalize">
                            @foreach($courses as $semester => $subjects)
                            <option value="semester-{{ Str::slug($semester) }}">{{ $semester ?? 'This Course Has No Semester' }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    @forelse ($courses as $semester => $subjects)
                    <div class="semester-section" id="semester-{{ Str::slug($semester) }}" style="display: none;">
                        <h4 class="text-uppercase text-center mb-3 fze-1 main-font fw-bold">{{ $semester }}</h4>
                        <input type="hidden" name="syllabus_years[]" value="{{ $semester }}">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-capitalize fze main-font text-center" style="width: 20%;">subject name</th>
                                    <th scope="col" class="text-capitalize fze main-font text-center">maximum marks</th>
                                    <th scope="col" class="text-capitalize fze main-font text-center">practical maximum marks</th>
                                    <th scope="col" colspan="3" class="text-capitalize fze main-font text-center">marks obtained</th>
                                    <th scope="col" class="text-capitalize fze main-font text-center">result</th>
                                    <th scope="col" class="text-capitalize fze main-font text-center">grade</th>
                                    <th scope="col" class="text-capitalize fze main-font text-center">grade point</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-capitalize fze main-font"></td>
                                    <td class="text-capitalize fze main-font"></td>
                                    <td class="text-capitalize fze main-font"></td>
                                    <td class="text-capitalize fze main-font text-center">theory</td>
                                    <td class="text-capitalize fze main-font text-center">practical</td>
                                    <td class="text-capitalize fze main-font text-center">total</td>
                                    <td class="text-capitalize fze main-font"></td>
                                    <td class="text-capitalize fze main-font"></td>
                                    <td class="text-capitalize fze main-font"></td>
                                </tr>
                                @foreach ($subjects as $subject)
                                @php
                                $existingMark = $previousResult->firstWhere(function ($item) use ($subject, $semester) {
                                return $item->subject_name == $subject->subject_name && $item->syllabus_year == $semester;
                                });
                                @endphp
                                <tr>
                                    <td class="text-capitalize main-font fze"><input type="text" id="edit-student-subject" name="edit-student-subject[{{ $semester }}][]" class="form-control shadow-none text-capitalize fze main-font text-center" value="{{ $subject->subject_name }}" readonly></td>
                                    <td><input type="number" id="edit-student-theory-total-marks" name="edit-student-theory-total-marks[{{ $semester }}][]" class="form-control shadow-none fze main-font text-center" value="{{ $subject->theory_max_marks }}" readonly></td>
                                    <td><input type="number" id="edit-student-practical-total-marks" name="edit-student-practical-total-marks[{{ $semester }}][]" class="form-control shadow-none fze main-font text-center" value="{{ $subject->practical_max_marks }}" readonly></td>
                                    <td><input type="number" class="form-control shadow-none fze main-font text-center" id="edit-student-theory-marks" name="edit-student-theory-marks[{{ $semester }}][]" value="{{ $existingMark->theory_marks ?? '' }}"></td>
                                    <td><input type="number" id="edit-student-practical-marks" name="edit-student-practical-marks[{{ $semester }}][]" class="form-control shadow-none fze main-font text-center" value="{{ $existingMark->practical_marks ?? '' }}"></td>
                                    <td><input type="number" id="edit-student-total-marks" name="edit-student-total-marks[{{ $semester }}][]" class="form-control shadow-none fze main-font text-center" value="{{ $existingMark->total_marks ?? '' }}" readonly></td>
                                    <td class="text-capitalize fze main-font"><input type="text" id="edit-student-result-marks" name="edit-student-result-marks[{{ $semester }}][]" class="form-control shadow-none fze main-font text-center" value="{{ $existingMark->result ?? '' }}" readonly></td>
                                    <td class="text-capitalize fze main-font"><input type="text" id="edit-student-grade-marks" name="edit-student-grade-marks[{{ $semester }}][]" value="{{ $existingMark->grade ?? '' }}" class="form-control shadow-none fze main-font text-center" readonly></td>
                                    <td class="text-capitalize fze main-font"><input type="number" id="edit-student-grade-points" name="edit-student-grade-points[{{ $semester }}][]" class="form-control shadow-none fze main-font text-center" value="{{ $existingMark->grade_point ?? '' }}" readonly></td>
                                </tr>
                                @endforeach
                                @php
                                $firstInYear = $previousResult->firstWhere('syllabus_year', $semester);
                                @endphp
                                <div class="row mb-2">
                                    <div class="col-md-6 pe-1">
                                        <label for="edit-student-date-of-issue-by-year" class="form-label fze main-font text-capitalize">date of issue</label>
                                        <input type="date" class="form-control shadow-none fze main-font" id="edit-student-date-of-issue-by-year" name="edit-student-date-of-issue-by-year[{{ $semester }}]" value="{{ $firstInYear->date_of_issue ?? '' }}">
                                    </div>
                                    <div class="col-md-6 ps-1">
                                        <label for="edit-student-exam-held-by-year" class="form-label fze main-font text-capitalize">exam held</label>
                                        <input type="date" class="form-control shadow-none fze main-font" id="edit-student-exam-held-by-year" name="edit-student-exam-held-by-year[{{ $semester }}]" value="{{ $firstInYear->exam_held_date ?? '' }}">
                                    </div>
                                </div>
                            </tbody>
                        </table>
                    </div>
                    @empty
                    <h2 class="text-center text-capitalize main-font fze-1 fw-bold mt-5">No semester data available for this course</h2>
                    @endforelse
                    <button class="btn btn-outline-success shadow-none px-4 py-2 fze text-capitalize" type="submit">save</button>
                </div>
            </div>
        </form>
    </main>
    @section('extrajs')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('semesterSelect');
            const sections = document.querySelectorAll('.semester-section');

            function showSelectedSemester() {
                const selectedId = select.value;

                sections.forEach(section => {
                    section.style.display = section.id === selectedId ? 'block' : 'none';
                });
            }

            select.addEventListener('change', showSelectedSemester);
            if (select.options.length > 0) {
                select.selectedIndex = 0;
                showSelectedSemester();
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('input', '#edit-student-theory-marks, #edit-student-practical-marks', function() {
                const row = $(this).closest('tr');

                const theoryMarks = parseFloat(row.find('#edit-student-theory-marks').val()) || 0;
                const practicalMarks = parseFloat(row.find('#edit-student-practical-marks').val()) || 0;

                const totalMarks = theoryMarks + practicalMarks;
                row.find('#edit-student-total-marks').val(totalMarks);

                const maximumtheoryMarks = parseFloat(row.find('#edit-student-theory-total-marks').val()) || 0;
                const maximumpracticalMarks = parseFloat(row.find('#edit-student-practical-total-marks').val()) || 0;

                const PercentageMarks = (totalMarks / (maximumtheoryMarks + maximumpracticalMarks)) * 100;

                switch (true) {
                    case (PercentageMarks >= 90 && PercentageMarks <= 100):
                        row.find('#edit-student-grade-marks').val("A+");
                        row.find('#edit-student-grade-points').val(10);
                        row.find('#edit-student-result-marks').val("Pass");
                        break;

                    case (PercentageMarks >= 80 && PercentageMarks <= 89):
                        row.find('#edit-student-grade-marks').val("A");
                        row.find('#edit-student-grade-points').val(9);
                        row.find('#edit-student-result-marks').val("Pass");
                        break;

                    case (PercentageMarks >= 70 && PercentageMarks <= 79):
                        row.find('#edit-student-grade-marks').val("B+");
                        row.find('#edit-student-grade-points').val(8);
                        row.find('#edit-student-result-marks').val("Pass");
                        break;

                    case (PercentageMarks >= 60 && PercentageMarks < 69):
                        row.find('#edit-student-grade-marks').val("B");
                        row.find('#edit-student-grade-points').val(7);
                        row.find('#edit-student-result-marks').val("Pass");
                        break;

                    case (PercentageMarks >= 50 && PercentageMarks < 59):
                        row.find('#edit-student-grade-marks').val("C");
                        row.find('#edit-student-grade-points').val(6);
                        row.find('#edit-student-result-marks').val("Pass");
                        break;

                    default:
                        row.find('#edit-student-grade-marks').val("F");
                        row.find('#edit-student-grade-points').val(0);
                        row.find('#edit-student-result-marks').val("Fail");
                }
            });
        });
    </script>
    @endsection
</x-DefaultLayout>