{{-- Attendance Record body (GAHSC design)
     Subject-wise attendance for the whole programme. The figures are the ones
     stored on attendance_records / attendance_record_subjects — never
     recomputed from anywhere else, and never invented:
     • Total Scheduled / Attended = Σ prescribed hours / Σ conducted hours
     • Percentage                 = the record's own total_percentage
     $years comes from AttendanceRecordService::subjectsByYear() --}}
@php
    $recScheduled = 0.0;
    $recAttended  = 0.0;
    foreach ($years as $group) {
        foreach ($group['rows'] as $row) {
            $recScheduled += (float) $row['course_theory_hours'] + (float) $row['course_practical_hours'];
            $recAttended  += (float) $row['theory_hours'] + (float) $row['practical_hours'];
        }
    }

    $recPercent = $record->total_percentage !== null
        ? (float) $record->total_percentage
        : ($recScheduled > 0 ? round(($recAttended / $recScheduled) * 100, 2) : null);

    // Hours print without trailing zeros (364, 347.5 …); blanks stay a dash.
    $hrs = fn ($value) => ($value === null || $value === '')
        ? '—'
        : rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
    $pct = fn ($value) => ($value === null || $value === '')
        ? '—'
        : number_format((float) $value, 2) . '%';
@endphp
<div class="ribbon">ATTENDANCE RECORD</div>
@include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
<div class="lead-in">TO WHOM IT MAY CONCERN</div>

<div class="body-text">
    <p>
        This is to certify that <b>{{ $cName }}</b>, {{ $relWord }} of <b>{{ $cFather }}</b> and
        <b>{{ $cMother }}</b>, bearing Enrollment No. <b>{{ $enrollmentNo }}</b>, was enrolled in the
        <b>{{ $cCourse }}</b> programme at <b>{{ $studyCentre ?: $orgName }}</b>
        @if ($cSession)
            during the academic session <b>{{ $cSession }}</b>
        @endif
        .
    </p>
</div>

<div class="sec-cap">SUBJECT-WISE ATTENDANCE</div>

@forelse ($years as $group)
    <div class="year-cap">{{ $group['year'] }}</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Subject<br>Code</th>
                <th>Subject</th>
                <th>Total Subject Hours<br>(TH / PR)</th>
                <th>Hours Conducted<br>(TH / PR)</th>
                <th>Percentage<br>(TH / PR)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($group['rows'] as $row)
                <tr>
                    <td>{{ $row['subject_code'] ?: '—' }}</td>
                    <td class="left">{{ $row['subject_name'] }}</td>
                    <td>{{ $hrs($row['course_theory_hours']) }} / {{ $hrs($row['course_practical_hours']) }}</td>
                    <td>{{ $hrs($row['theory_hours']) }} / {{ $hrs($row['practical_hours']) }}</td>
                    <td>{{ $pct($row['theory_percentage']) }} / {{ $pct($row['practical_percentage']) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@empty
    <table class="data-table">
        <tbody>
            <tr><td>No subject-wise attendance is recorded for this candidate.</td></tr>
        </tbody>
    </table>
@endforelse

<div class="att-box">
    <h3>ATTENDANCE DETAILS</h3>
    <dl>
        <dt>Total Scheduled Classes/Hours</dt><dd>{{ $hrs($recScheduled) }}</dd>
        <dt>Total Attended Classes/Hours</dt><dd>{{ $hrs($recAttended) }}</dd>
        <dt>Attendance Percentage</dt><dd class="pct">{{ $recPercent === null ? '—' : number_format($recPercent, 2) . '%' }}</dd>
    </dl>
</div>

<div class="body-text">
    <p>
        The attendance recorded above is based on the attendance records maintained by the concerned
        Study Centre/Council for the candidate's approved terms of study.
    </p>
</div>
