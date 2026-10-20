{{-- LOR body — Letter of Recommendation (GAHSC design) --}}
<div class="ribbon">LETTER OF RECOMMENDATION</div>
@include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])

<div class="body-text">
    <p>
        This is to certify that <b>{{ $cName }}</b>, {{ $relWord }} of <b>{{ $cFather }}</b> and
        <b>{{ $cMother }}</b>, bearing Enrollment No. <b>{{ $enrollmentNo }}</b>, was a bona fide student of
        <b>{{ $orgName }} ({{ $orgCode }})</b> and successfully pursued the <b>{{ $cCourse }}</b> programme
        @if ($cSession)
            during the academic session <b>{{ $cSession }}</b>
        @endif
        @if ($duration)
            , of {{ $duration }} duration,
        @endif
        .
    </p>

    <p>
        During the period of study, {{ $sexIsFemale ? 'she' : 'he' }} was associated with
        <b>{{ $studyCentre ?: $orgName }}</b> and completed the prescribed academic requirements, including the
        required theoretical and practical components of the programme.
    </p>

    <p>
        Throughout the programme, {{ $sexIsFemale ? 'her' : 'his' }} conduct, discipline, attendance and
        participation in academic activities were found to be <b>satisfactory</b>
        @if ($resultText && strtoupper($resultText) === 'PASS')
            and {{ $sexIsFemale ? 'she' : 'he' }} passed the examinations conducted by the Council
        @endif
        .
    </p>

    <p>
        Based on {{ $sexIsFemale ? 'her' : 'his' }} academic record, conduct and overall participation, we are
        pleased to recommend <b>{{ $cName }}</b> for further studies, professional development, employment
        opportunities and other appropriate academic/professional purposes.
    </p>

    <p>We wish {{ $sexIsFemale ? 'her' : 'him' }} every success in all future endeavours.</p>
</div>
