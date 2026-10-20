{{-- Provisional Certificate body (GAHSC design) --}}
<div class="ribbon">PROVISIONAL CERTIFICATE</div>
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
        {{ $sexIsFemale ? 'She' : 'He' }} has successfully completed the prescribed academic and practical
        requirements of the programme and has passed the examinations conducted by the Council.
    </p>

    <p>
        Accordingly, {{ $sexIsFemale ? 'she' : 'he' }} has been declared
        <b>{{ $resultText ?: 'PASS' }}</b> and is eligible to receive the final certificate/credential,
        subject to completion of all applicable formalities and records.
    </p>

    <p>
        This Provisional Certificate is issued as an interim academic document pending issuance of the
        final certificate.
    </p>
</div>

<div class="res-box">
    <h3>RESULT DETAILS</h3>
    <dl>
        <dt>Date of Completion</dt><dd>{{ $dateOfCompletion ?: '—' }}</dd>
        <dt>Date of Result Declaration</dt><dd>{{ $dateOfResult ?: '—' }}</dd>
        <dt>Result</dt><dd class="pass">{{ $resultText ?: '—' }}</dd>
        <dt>Mode of Study</dt><dd>REGULAR</dd>
        <dt>Medium of Instruction</dt><dd>ENGLISH</dd>
    </dl>
</div>
