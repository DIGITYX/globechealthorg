{{-- Course Completion Certificate body (GAHSC design) --}}
<div class="ribbon">COURSE COMPLETION CERTIFICATE</div>
@include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
<div class="lead-in">This is to Certify that</div>

<div class="body-text">
    <p>
        <b>{{ $cName }}</b>, {{ $relWord }} of <b>{{ $cFather }}</b> and <b>{{ $cMother }}</b>,
        bearing Enrollment No. <b>{{ $enrollmentNo }}</b>, has successfully completed the
        <b>{{ $cCourse }}</b> programme from <b>{{ $orgName }} ({{ $orgCode }})</b>
        @if ($cSession)
            during the academic session <b>{{ $cSession }}</b>
        @endif
        .
    </p>

    <p>
        The candidate has completed the prescribed theoretical and practical components, fulfilled the
        academic requirements and completed the required examinations/assessments of the programme.
    </p>
</div>

<div class="prog-box">
    <h3>PROGRAMME DETAILS</h3>
    <dl>
        <dt>Programme Duration</dt><dd>{{ $programmeDuration ?: '—' }}</dd>
        <dt>Date of Completion</dt><dd>{{ $dateOfCompletion ?: '—' }}</dd>
        <dt>Result</dt><dd class="pass">{{ $resultText ?: '—' }}</dd>
        <dt>Mode of Study</dt><dd>REGULAR</dd>
        <dt>Medium of Instruction</dt><dd>ENGLISH</dd>
    </dl>
</div>

<div class="body-text">
    <p>We wish the candidate success in future academic and professional pursuits.</p>
</div>
