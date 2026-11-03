{{-- Migration body — Migration Certificate (GAHSC design) --}}
<div class="ribbon">MIGRATION CERTIFICATE</div>
@include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
<div style="text-align:center;font-style:italic;font-size:16px;margin:4px 0 6px;">This is to Certify that</div>

<div style="text-align:center;margin:4px 0 6px;">
    <div style="font-size:19px;font-weight:bold;color:var(--maroon);letter-spacing:.5px;margin-bottom:3px;">{{ $cName }},</div>
    <div style="font-size:13.5px;line-height:1.8;">{{ ucfirst($relWord) }} of <b>{{ $cFather }}</b> and <b>{{ $cMother }}</b></div>
    @if ($cDobText)
        <div style="font-size:13.5px;line-height:1.8;">Date of Birth: <b>{{ $cDobText }}</b>,</div>
    @endif
    <div style="font-size:13.5px;line-height:1.8;">Enrollment No.: <b>{{ $enrollmentNo }}</b>,</div>
</div>

<div style="margin-top:6px;font-size:13.5px;line-height:1.6;text-align:justify;">
    <p style="margin:0 0 7px;">
        has completed the <b>{{ $cCourse }}</b> programme from <b>{{ $orgName }} ({{ $orgCode }})</b>
        @if ($cSession)
            during the academic session <b>{{ $cSession }}</b>
        @endif
        and has successfully fulfilled the prescribed academic requirements of the programme.
    </p>

    <p style="margin:0 0 7px;">
        {{ $sexIsFemale ? 'She' : 'He' }} has passed the examinations conducted by the Council and is hereby
        permitted to seek admission to any other University / Institution / Board for higher studies, subject to
        the admission requirements of the concerned institution.
    </p>

    <p style="margin:0 0 7px;">This Council has no objection in this regard.</p>

    <p style="margin:0 0 7px;">
        This Migration Certificate is issued in accordance with the records available in the office.
    </p>
</div>

<div class="boxes">
    <div class="vbox">
        <h3>VERIFICATION DETAILS</h3>
        <dl>
            {{-- Enrollment prints as month + year only (e.g. "Nov 2026"). --}}
            <dt>Date of Enrollment</dt><dd>{{ $dateOfEnrollment ? \Illuminate\Support\Carbon::parse($dateOfEnrollment)->format('M Y') : '—' }}</dd>
            <dt>Date of Completion</dt><dd>{{ $dateOfExam ?: '—' }}</dd>
            <dt>Date of Result Declaration</dt><dd>{{ $dateOfResult ?: '—' }}</dd>
            <dt>Result</dt><dd><b>{{ $resultText ?: '—' }}</b></dd>
            <dt>Mode of Study</dt><dd>{{ strtoupper((string) ($doc->mode ?? 'normal')) === 'EXPRESS' ? 'EXPRESS' : 'REGULAR' }}</dd>
            <dt>Medium of Instruction</dt><dd>ENGLISH</dd>
        </dl>
    </div>
    <div class="vbox">
        <h3>MIGRATION DETAILS</h3>
        <dl>
            <dt>Certificate No.</dt><dd>{{ $docSerial ?: '—' }}</dd>
            <dt>Issue Date</dt><dd>{{ $issueDate ?: '—' }}</dd>
            <dt>Valid Till</dt><dd>NA</dd>
            <dt>Verification URL</dt><dd style="word-break:break-all">{{ $verifyUrl }}</dd>
            <dt>Verification Method</dt><dd>Scan QR Code</dd>
        </dl>
    </div>
</div>
