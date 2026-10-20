{{-- Transfer Certificate body (GAHSC design)
     "Reason for Leaving" is derived, not typed in: a candidate whose record
     shows the programme completed (all terms approved, result PASS) left on
     completion of the course; anything else is left blank rather than guessed. --}}
@php
    $programmeCompleted = ($resultText && strtoupper($resultText) === 'PASS')
        && count($approvedYears) > 0;
    $reasonForLeaving = $programmeCompleted ? 'Completion of Course' : '—';
@endphp
<div class="ribbon">TRANSFER CERTIFICATE</div>
@include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])

<div class="body-text">
    <p>
        This is to certify that <b>{{ $cName }}</b>, {{ $relWord }} of <b>{{ $cFather }}</b> and
        <b>{{ $cMother }}</b>, bearing Enrollment No. <b>{{ $enrollmentNo }}</b>, was a student of
        <b>{{ $orgName }} ({{ $orgCode }})</b>.
    </p>

    <p>
        {{ $sexIsFemale ? 'She' : 'He' }} was enrolled in the <b>{{ $cCourse }}</b> programme
        @if ($cSession)
            during the academic session <b>{{ $cSession }}</b>
        @endif
        at <b>{{ $studyCentre ?: $orgName }}</b>.
    </p>
</div>

<div class="stud-box">
    <h3>STUDENT DETAILS</h3>
    <dl>
        <dt>Date of Birth</dt><dd>{{ $cDobText ?: '—' }}</dd>
        <dt>Course</dt><dd>{{ $cCourse ?: '—' }}</dd>
        <dt>Programme Duration</dt><dd>{{ $programmeDuration ?: '—' }}</dd>
        <dt>Last Examination Appeared</dt><dd>{{ $lastSemester ?: '—' }}</dd>
        <dt>Result</dt><dd class="pass">{{ $resultText ?: '—' }}</dd>
        <dt>Reason for Leaving</dt><dd>{{ $reasonForLeaving }}</dd>
    </dl>
</div>

<div class="body-text">
    <p>
        During the period of study, {{ $sexIsFemale ? 'her' : 'his' }} conduct was recorded as
        <b>good and satisfactory</b>.
    </p>

    <p>
        All dues and formalities applicable to the candidate have been cleared/completed, as per the
        records available with the Council.
    </p>

    <p>
        The candidate is hereby permitted to leave the Council/Study Centre and pursue further studies or
        other appropriate academic/professional activities.
    </p>
</div>
