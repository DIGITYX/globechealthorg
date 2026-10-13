{{-- Character Certificate body (GAHSC design) --}}
<div class="ribbon">CHARACTER CERTIFICATE</div>
@include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
<div class="lead-in">TO WHOM IT MAY CONCERN</div>

<div class="body-text">
    <p>
        This is to certify that <b>{{ $cName }}</b>, {{ $relWord }} of <b>{{ $cFather }}</b> and
        <b>{{ $cMother }}</b>, bearing Enrollment No. <b>{{ $enrollmentNo }}</b>, was a student of
        <b>{{ $orgName }} ({{ $orgCode }})</b> and pursued the <b>{{ $cCourse }}</b> programme
        @if ($cSession)
            during the academic session <b>{{ $cSession }}</b>
        @endif
        .
    </p>

    <p>
        During the period of {{ $sexIsFemale ? 'her' : 'his' }} association with the Council/Study Centre,
        {{ $sexIsFemale ? 'her' : 'his' }} conduct and behaviour were found to be
        <b>good and satisfactory</b>.
    </p>

    <p>
        To the best of our knowledge and according to the records available with the Council, there is no
        adverse entry concerning {{ $sexIsFemale ? 'her' : 'his' }} conduct during the period of study.
    </p>

    <p>We wish {{ $sexIsFemale ? 'her' : 'him' }} success in future endeavours.</p>
</div>
