<x-DefaultLayout>
    <section id="admin-institute-marksheet-view">
        <div class="container py-3">
            <div class="d-flex justify-content-center gap-2 mb-3">
                <button class="btn btn-outline-secondary fze shadow-none" onclick="window.print();">
                    <i class="bi bi-printer me-1"></i> Print
                </button>
                <a href="{{ url()->previous() }}" class="btn btn-outline-dark fze shadow-none">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
            </div>
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h3 class="text-center fw-bold main-font fze-2 mb-4">Student Marksheet</h3>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="fze mb-1"><strong>Enrollment No:</strong> {{ $semSem->enrollment_no }}</p>
                            <p class="fze mb-1"><strong>Semester/Year:</strong> {{ $syllabusYear }}</p>
                            <p class="fze mb-1"><strong>Student Name:</strong> {{ $marks->first()->student_name ?? 'N/A' }}</p>
                            <p class="fze mb-1"><strong>Course:</strong> {{ $marks->first()->course_name ?? 'N/A' }}</p>
                        </div>
                        @php
                            $examHeld = $semSem->exam_held_date;
                            $dateOfIssue = $semSem->date_of_issue;
                            $firstSubmit = $marks->first();
                            if (!$examHeld && $firstSubmit) {
                                $examHeld = $firstSubmit->main_examheld ?? $firstSubmit->exam_held_date ?? null;
                            }
                            if (!$dateOfIssue && $firstSubmit) {
                                $dateOfIssue = $firstSubmit->main_dateofissue ?? $firstSubmit->date_of_issue ?? null;
                            }
                        @endphp
                        <div class="col-md-6 text-md-end">
                            @if($examHeld)
                            <p class="fze mb-1"><strong>Exam Held:</strong> {{ $examHeld }}</p>
                            @endif
                            @if($dateOfIssue)
                            <p class="fze mb-1"><strong>Date of Issue:</strong> {{ $dateOfIssue }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead style="background-color:#ffcbc8;">
                                <tr>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Subject</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Theory Max</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Practical Max</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Theory Marks</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Practical Marks</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Total</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Result</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Grade</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Grade Point</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $totalTheoryMarks = 0;
                                    $totalPracticalMarks = 0;
                                    $totalTheoryMax = 0;
                                    $totalPracticalMax = 0;
                                @endphp
                                @forelse($marks as $mark)
                                @php
                                    $totalTheoryMarks += $mark->theory_marks;
                                    $totalPracticalMarks += $mark->practical_marks;
                                    $totalTheoryMax += $mark->theory_max_marks;
                                    $totalPracticalMax += $mark->practical_max_marks;
                                @endphp
                                <tr>
                                    <td class="fze text-center">{{ $loop->iteration }}</td>
                                    <td class="fze text-capitalize">{{ $mark->subject_name }}</td>
                                    <td class="fze text-center">{{ $mark->theory_max_marks ?? '-' }}</td>
                                    <td class="fze text-center">{{ $mark->practical_max_marks ?? '-' }}</td>
                                    <td class="fze text-center">{{ $mark->theory_marks ?? '-' }}</td>
                                    <td class="fze text-center">{{ $mark->practical_marks ?? '-' }}</td>
                                    <td class="fze text-center">{{ $mark->total_marks ?? '-' }}</td>
                                    <td class="fze text-center">{{ $mark->result ?? '-' }}</td>
                                    <td class="fze text-center">{{ $mark->grade ?? '-' }}</td>
                                    <td class="fze text-center">{{ $mark->grade_point ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center fze text-muted py-3">No marks found for this semester.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @php
                        $grandTotalObtained = $totalTheoryMarks + $totalPracticalMarks;
                        $grandTotalMax = $totalTheoryMax + $totalPracticalMax;
                        $overallPct = $grandTotalMax > 0 ? round(($grandTotalObtained / $grandTotalMax) * 100) : 0;
                        $overallGrade = 'F';
                        $qualitativeValue = 'Fail';
                        if ($overallPct >= 90) { $overallGrade = 'A+'; $qualitativeValue = 'Outstanding'; }
                        elseif ($overallPct >= 80) { $overallGrade = 'A'; $qualitativeValue = 'Excellent'; }
                        elseif ($overallPct >= 70) { $overallGrade = 'B+'; $qualitativeValue = 'Very Good'; }
                        elseif ($overallPct >= 60) { $overallGrade = 'B'; $qualitativeValue = 'Good'; }
                        elseif ($overallPct >= 50) { $overallGrade = 'C'; $qualitativeValue = 'Average'; }
                    @endphp
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p class="fze mb-1"><strong>Grand Total:</strong> {{ $grandTotalObtained }} / {{ $grandTotalMax }}</p>
                            <p class="fze mb-1"><strong>Overall %:</strong> {{ $overallPct }}%</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <p class="fze mb-1"><strong>Grade:</strong> {{ $overallGrade }}</p>
                            <p class="fze mb-1"><strong>Qualitative Value:</strong> {{ $qualitativeValue }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        @media print {
            .btn { display: none !important; }
            .card { border: none !important; box-shadow: none !important; }
        }
    </style>
    @endsection
</x-DefaultLayout>
