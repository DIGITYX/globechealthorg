{{-- Consolidated Marksheet body (GAHSC design)
     $msYears  — [[year => '1st Semester', rows => [ …subject rows… ]], …]
     $msTotals — ['maximum', 'obtained', 'percentage', 'grade', 'result', 'result_date']
     Every figure is computed by the wrapper from the approved marksheets. --}}
<div class="ribbon">CONSOLIDATED MARKSHEET</div>
@include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])

<section class="info">
    <div class="photo">
        @if ($photoBase64)
            <img src="{{ $photoBase64 }}" alt="Candidate photograph">
        @else
            Affix recent<br>passport-size<br>photograph
        @endif
    </div>
    <dl class="fields">
        <dt>Name of Candidate</dt><dd>{{ $cName ?: '—' }}</dd>
        <dt>Father's Name</dt><dd>{{ $cFather ?: '—' }}</dd>
        <dt>Mother's Name</dt><dd>{{ $cMother ?: '—' }}</dd>
        <dt>Date of Birth</dt><dd>{{ $cDobText ?: '—' }}</dd>
        <dt>Enrollment No.</dt><dd>{{ $enrollmentNo ?: '—' }}</dd>
    </dl>
    <dl class="fields">
        <dt>Course</dt><dd>{{ $cCourse ?: '—' }}</dd>
        <dt>Programme Duration</dt><dd>{{ $programmeDuration ?: '—' }}</dd>
        <dt>Academic Session</dt><dd>{{ $cSession ?: '—' }}</dd>
        <dt>Study Centre</dt><dd>{{ $studyCentre ?: '—' }}</dd>
    </dl>
</section>

<div class="sec-cap">STATEMENT OF MARKS</div>

<table class="data-table">
    <thead>
        <tr>
            <th>Examination /<br>Semester</th>
            <th>Subject<br>Code</th>
            <th>Subject / Paper</th>
            <th>Theory</th>
            <th>Practical</th>
            <th>Total</th>
            <th>Maximum</th>
            <th>Grade</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($msYears as $group)
            @php $groupRows = $group['rows'] ?? []; @endphp
            @foreach ($groupRows as $index => $row)
                <tr>
                    @if ($index === 0)
                        <td rowspan="{{ count($groupRows) }}">{{ $group['year'] }}</td>
                    @endif
                    <td>{{ $row['subject_code'] ?: '—' }}</td>
                    <td class="left">{{ $row['subject_name'] }}</td>
                    <td>{{ (int) $row['theory_marks'] }}</td>
                    <td>{{ (int) $row['practical_marks'] }}</td>
                    <td>{{ (int) $row['theory_marks'] + (int) $row['practical_marks'] }}</td>
                    <td>{{ (int) $row['theory_max_marks'] + (int) $row['practical_max_marks'] }}</td>
                    <td>{{ strtoupper($row['grade'] ?: ($row['result'] ?: '—')) }}</td>
                </tr>
            @endforeach
            @unless ($loop->last)
                {{-- Spacer between semesters so each term's marks read as its own block. --}}
                <tr aria-hidden="true"><td colspan="8" style="height:12px;border:none;background:transparent;padding:0;"></td></tr>
            @endunless
        @empty
            <tr><td colspan="8">No approved marks are recorded for this candidate.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="res-box">
    <h3>RESULT SUMMARY</h3>
    <dl>
        <dt>Total Marks Obtained</dt><dd>{{ $msTotals['obtained'] }}</dd>
        <dt>Maximum Marks</dt><dd>{{ $msTotals['maximum'] }}</dd>
        <dt>Percentage</dt><dd><b>{{ $msTotals['percentage'] !== null ? $msTotals['percentage'] . '%' : '—' }}</b></dd>
        <dt>Overall Result</dt><dd class="pass">{{ $msTotals['result'] ?: '—' }}</dd>
        <dt>Division / Grade</dt><dd>{{ $msTotals['grade'] }}</dd>
        <dt>Date of Result Declaration</dt><dd>{{ $dateOfResult ?: '—' }}</dd>
    </dl>
</div>

<p class="ms-note">
    This Consolidated Marksheet represents the academic performance recorded by the Council for the
    above-mentioned programme.
</p>
