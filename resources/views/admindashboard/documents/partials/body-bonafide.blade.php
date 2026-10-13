{{-- Bonafide Certificate body (GAHSC design) --}}
<div class="ribbon">BONAFIDE CERTIFICATE</div>
@include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
<div class="lead-in">TO WHOM IT MAY CONCERN</div>

<div class="body-text">
    <p>
        This is to certify that <b>{{ $cName }}</b>, {{ $relWord }} of <b>{{ $cFather }}</b> and
        <b>{{ $cMother }}</b>, bearing Enrollment No. <b>{{ $enrollmentNo }}</b>, is/was a bona fide
        student of <b>{{ $orgName }} ({{ $orgCode }})</b>.
    </p>

    <p>
        {{ $sexIsFemale ? 'She' : 'He' }} was enrolled in the <b>{{ $cCourse }}</b> programme
        @if ($cSession)
            during the academic session <b>{{ $cSession }}</b>
        @endif
        at <b>{{ $studyCentre ?: $orgName }}</b>.
    </p>

    <p>
        The programme duration is <b>{{ $programmeDuration ?: '—' }}</b>, and the candidate's mode of
        study is <b>REGULAR</b>.
    </p>

    <p>
        This certificate is issued upon the request of the candidate for the purpose of admission,
        scholarship, internship, employment or other legitimate academic purposes.
    </p>
</div>
