{{-- Attendance Certificate body (GAHSC design)
     The figures are read from the candidate's approved subject-wise attendance
     record (attendance_records + attendance_record_subjects). When no approved
     record exists the fields stay blank rather than showing an invented
     percentage. --}}
@php
    $attRecord = \App\Models\AttendanceRecord::with('subjects')
        ->where('section', $section)
        ->where('enrollment_no', $enrollmentNo)
        ->where('status', \App\Models\AttendanceRecord::STATUS_APPROVED)
        ->orderByDesc('id')
        ->first();

    $attScheduledHours = null;
    $attAttendedHours  = null;
    $attPercentValue   = null;

    if ($attRecord) {
        // Only the exam parts a subject actually has count (a practical-only
        // subject has no theory hours).
        $attScheduledHours = (float) $attRecord->subjects->sum(fn ($s) => ($s->hasTheory() ? (float) $s->course_theory_hours : 0)
            + ($s->hasPractical() ? (float) $s->course_practical_hours : 0));
        $attAttendedHours = (float) $attRecord->subjects->sum(fn ($s) => ($s->hasTheory() ? (float) $s->theory_hours : 0)
            + ($s->hasPractical() ? (float) $s->practical_hours : 0));
        $attPercentValue   = $attRecord->total_percentage !== null
            ? (float) $attRecord->total_percentage
            : ($attScheduledHours > 0 ? round(($attAttendedHours / $attScheduledHours) * 100, 2) : null);
    }

    $fmtHours = fn ($hours) => $hours === null
        ? '—'
        : rtrim(rtrim(number_format($hours, 2, '.', ''), '0'), '.');

    $attScheduled = $fmtHours($attScheduledHours);
    $attAttended  = $fmtHours($attAttendedHours);
    $attPercent   = $attPercentValue === null ? '—' : number_format($attPercentValue, 2) . '%';
@endphp
<div class="ribbon">ATTENDANCE CERTIFICATE</div>
@include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
<div class="lead-in">TO WHOM IT MAY CONCERN</div>

<div class="body-text">
    <p>
        This is to certify that <b>{{ $cName }}</b>, {{ $relWord }} of <b>{{ $cFather }}</b> and
        <b>{{ $cMother }}</b>, bearing Enrollment No. <b>{{ $enrollmentNo }}</b>, was enrolled in the
        <b>{{ $cCourse }}</b> programme
        at <b>{{ $studyCentre ?: $orgName }}</b>
        @if ($cSession)
            during the academic session <b>{{ $cSession }}</b>
        @endif
        .
    </p>

    <p>
        The candidate attended the prescribed academic sessions, theoretical classes, practical training
        and other scheduled academic activities as recorded by the Council/Study Centre.
    </p>
</div>

<div class="att-box">
    <h3>ATTENDANCE DETAILS</h3>
    <dl>
        <dt>Total Scheduled Classes/Hours</dt><dd>{{ $attScheduled }}</dd>
        <dt>Total Attended Classes/Hours</dt><dd>{{ $attAttended }}</dd>
        <dt>Attendance Percentage</dt><dd class="pct">{{ $attPercent }}</dd>
    </dl>
</div>

<div class="body-text">
    <p>
        The attendance recorded above is based on the attendance records maintained by the concerned
        Study Centre/Council.
    </p>
</div>
