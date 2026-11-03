{{-- Attendance Record body (GAHSC design) — prose certificate (no subject table).
     Figures are the ones stored on attendance_records / attendance_record_subjects,
     never recomputed from anywhere else:
     • Total Scheduled / Attended = Σ prescribed hours / Σ conducted hours
     • Percentage                 = the record's own total_percentage
     $years comes from AttendanceRecordService::subjectsByYear() --}}
@php
    $recScheduled = 0.0;
    $recAttended  = 0.0;
    foreach ($years as $group) {
        foreach ($group['rows'] as $row) {
            // A subject only contributes the parts it actually has (a
            // practical-only subject has no theory hours to count).
            $hasTh = $row['has_theory'] ?? true;
            $hasPr = $row['has_practical'] ?? true;
            $recScheduled += ($hasTh ? (float) $row['course_theory_hours'] : 0)
                + ($hasPr ? (float) $row['course_practical_hours'] : 0);
            $recAttended += ($hasTh ? (float) $row['theory_hours'] : 0)
                + ($hasPr ? (float) $row['practical_hours'] : 0);
        }
    }

    $recPercent = $record->total_percentage !== null
        ? (float) $record->total_percentage
        : ($recScheduled > 0 ? round(($recAttended / $recScheduled) * 100, 2) : null);

    // Hours print without trailing zeros (364, 347.5 …); blanks stay a dash.
    $hrs = fn ($value) => ($value === null || $value === '')
        ? '—'
        : rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
@endphp
<div class="ribbon">ATTENDANCE CERTIFICATE</div>
@include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
<div class="lead-in">TO WHOM IT MAY CONCERN</div>

<div class="body-text">
    <p>
        This is to certify that <b>{{ $cName }}</b>, {{ $relWord }} of <b>{{ $cFather }}</b>, bearing Enrollment No.
        <b>{{ $enrollmentNo }}</b>, was enrolled in the <b>{{ $cCourse }}</b> programme at
        <b>{{ $studyCentre ?: $orgName }}</b>
        @if ($cSession)
            during the academic session <b>{{ $cSession }}</b>
        @endif
        .
    </p>

    <p>
        The candidate attended the prescribed academic sessions, theoretical classes, practical training and other
        scheduled academic activities as recorded by the Council/Study Centre.
    </p>
</div>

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
