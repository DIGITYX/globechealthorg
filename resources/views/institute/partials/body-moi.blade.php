{{-- MOI body — Medium of Instruction Certificate (GAHSC design) --}}
<div class="ribbon">MEDIUM OF INSTRUCTION CERTIFICATE</div>
@include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
<div class="lead-in">TO WHOM IT MAY CONCERN</div>

<div class="body-text">
    <p>
        This is to certify that <b>{{ $cName }}</b>, {{ $relWord }} of <b>{{ $cFather }}</b> and
        <b>{{ $cMother }}</b>, bearing Enrollment No. <b>{{ $enrollmentNo }}</b>, successfully pursued the
        <b>{{ $cCourse }}</b> programme from
        <b>{{ $orgName }} ({{ $orgCode }})</b>
        @if ($cSession)
            during the academic session <b>{{ $cSession }}</b>
        @endif
        .
    </p>

    <p>The programme was undertaken at <b>{{ $studyCentre ?: $orgName }}</b>.</p>

    <p>
        This is further to certify that the medium of instruction and academic delivery for the above-mentioned
        programme was <b>English</b>.
    </p>

    <p>
        The candidate completed the prescribed programme requirements in accordance with the records maintained
        by the Council.
    </p>

    <p>
        This certificate is issued upon the request of the candidate for academic, professional, employment,
        admission or other legitimate purposes.
    </p>

    <p class="highlight">Medium of Instruction: ENGLISH</p>
</div>
