{{--
    The Council's printed "Application for Admission" (3 pages), filled in
    from the online application. Layout follows the paper form box for box so
    the office can file it with the paper ones. Rendered by DomPDF: tables
    only, no flexbox.
--}}
@php
    $a = $application;
    $acad = $academicDetails;
    $up = fn ($v) => mb_strtoupper(trim((string) $v));

    // Text written into a row of letter boxes, like the paper form. Longer
    // text than fits falls back to one wide box.
    $boxes = function ($text, int $n = 40) use ($up) {
        $chars = preg_split('//u', $up($text), -1, PREG_SPLIT_NO_EMPTY);
        if (count($chars) > $n) {
            return '<table class="boxes"><tr><td class="wide">' . e($up($text)) . '</td></tr></table>';
        }
        $html = '<table class="boxes"><tr>';
        for ($i = 0; $i < $n; $i++) {
            $html .= '<td>' . e($chars[$i] ?? '') . '</td>';
        }
        return $html . '</tr></table>';
    };
    $tick = fn ($on) => $on ? '&#9745;' : '&#9744;';

    $dob = $a->online_applicant_dob ? \Illuminate\Support\Carbon::parse($a->online_applicant_dob) : null;
    $dobDigits = $dob ? str_split($dob->format('dmY')) : array_fill(0, 8, '');
    $gender = strtolower((string) $a->online_applicant_gender);
    $physical = strtoupper((string) $a->online_applicant_physical_status);
    $community = ['Unreserved' => 'GEN', 'EWS' => 'GEN (EWS)'][$a->online_applicant_caste] ?? $a->online_applicant_caste;
    $aadhaar = preg_replace('/\D/', '', (string) $a->online_applicant_aadhaar);
    $aadhaarMasked = strlen($aadhaar) === 12 ? 'XXXX XXXX ' . substr($aadhaar, -4) : '';
    $address = collect([
        $a->online_applicant_village ? 'Vill: ' . $a->online_applicant_village : null,
        $a->online_applicant_post ? 'P.O.: ' . $a->online_applicant_post : null,
        $a->online_applicant_district ? 'Dist: ' . $a->online_applicant_district : null,
    ])->filter()->implode(', ');
    $session = trim(($a->online_applicant_csession ?? '') . ($a->online_applicant_chmonths ? ' (' . $a->online_applicant_chmonths . ($a->online_applicant_cyear ? ' ' . $a->online_applicant_cyear : '') . ')' : ''));

    $qualRows = $acad ? $acad->qualificationRows() : [];
    $byLabel = collect($qualRows)->keyBy('label');
    $tableRows = [
        ['Std . 10th', $byLabel->get('Std. 10th')],
        ['Std . 12th', $byLabel->get('Std. 12th')],
        ['Graduation<br>10+2+3', $byLabel->get('Graduation / Diploma')],
        ['Post Graduation', $byLabel->get('Post Graduation')],
        ['Professional', $byLabel->get('Professional')],
        ['Others', $byLabel->get('Others')],
    ];
    if (!$byLabel->has('Post Graduation')) {
        unset($tableRows[3]);
    }

    $payModes = ['qr' => 'UPI / QR', 'bank_transfer' => 'NEFT / RTGS / Bank Transfer'];
    $approved = $a->status === 'approved';
    $amount = $amountDue ? 'Rs. ' . number_format((float) $amountDue, 2) : '';
    $docs = [
        ['Matric School Mark Sheet and Certificate (10th).', (bool) ($acad->class_tenth ?? null)],
        ['3 Passport Size Photograph.', (bool) $a->online_applicant_profile],
        ['Aadhaar Card Photocopy.', (bool) $a->online_applicant_aadhaar_document],
        ['Intermediate / 10+2 Pass Mark Sheet and Certificate.', (bool) ($acad->class_twelveth ?? null)],
        ['Experience Certificate.', (bool) ($acad->experience_document ?? null)],
        ['Graduate Pass all Marks Sheet and Certificate.', (bool) (($acad->diploma ?? null) || ($acad->master ?? null))],
        ['Professional Qualifications Mark Sheet and Certificate.', (bool) ($acad->professional_document ?? null)],
    ];
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Application for Admission - {{ $a->online_applicant_applicstion_no }}</title>
    <style>
        @page { margin: 10mm 11mm 12mm 11mm; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 8.6px; color: #222; line-height: 1.3; }
        table { border-collapse: collapse; width: 100%; }
        td, th { vertical-align: top; }
        .maroon { color: {{ brand('primary', '#7A0202') }}; }
        .lbl { font-weight: bold; font-size: 8.4px; padding: 5px 0 2px; }
        .val { border: 1px solid #333; height: 17px; padding: 2px 4px; font-size: 9px; font-weight: bold; text-transform: uppercase; }
        .val-tall { height: 46px; }
        .boxes td { border: 1px solid #333; height: 15px; text-align: center; font-size: 8.4px; font-weight: bold; padding: 0; width: 2.5%; }
        .boxes td.wide { text-align: left; padding: 2px 4px; width: 100%; }
        .bar { background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7A0202') }}; text-align: center; font-weight: bold; padding: 5px 4px; font-size: 9.5px; }
        .title { background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7A0202') }}; font-weight: bold; font-size: 17px; padding: 5px 16px; display: inline-block; }
        .photo { border: 1.2px solid #333; width: 30mm; height: 36mm; text-align: center; vertical-align: middle; font-size: 13px; color: #333; }
        .photo img { width: 29mm; height: 35mm; }
        .small { font-size: 7.4px; }
        .cell { border: 1px solid #333; padding: 4px; }
        .grid th { border: 1px solid #333; padding: 5px 3px; font-size: 8.4px; text-align: center; vertical-align: middle; }
        .grid td { border: 1px solid #333; padding: 3px 3px; height: 19px; font-size: 8.2px; vertical-align: middle; }
        .grid td.head { font-weight: bold; text-align: center; }
        ul.decl { margin: 4px 0 0; padding: 0; list-style: none; }
        ul.decl li { color: {{ brand('primary', '#7A0202') }}; font-weight: bold; font-size: 8px; margin: 0 0 3px 12px; text-indent: -12px; }
        .tick { font-size: 10px; }
        .sig { text-align: center; color: {{ brand('primary', '#7A0202') }}; font-weight: bold; font-size: 8.6px; }
        .sig img { max-width: 40mm; max-height: 11mm; }
        .dash { border-top: 1px dashed #333; margin: 6px 0 4px; }
        .page-break { page-break-after: always; }
        .footer { position: fixed; bottom: -8mm; left: 0; right: 0; font-size: 7px; color: #777; }
        .fee td, .fee th { border: 1px solid #333; padding: 3px 5px; height: 17px; font-size: 9px; vertical-align: middle; }
        .fee th { color: {{ brand('primary', '#7A0202') }}; font-size: 10.5px; }
        .fee .yr { color: #222; font-weight: bold; font-size: 12px; text-align: center; }
        .fee .inst { font-weight: bold; width: 22%; }
        .line { border-bottom: 1px solid #333; height: 14px; font-weight: bold; text-transform: uppercase; padding-left: 4px; }
    </style>
</head>
<body>
    <div class="footer">
        <table><tr>
            <td>Application No. {{ $a->online_applicant_applicstion_no }} &middot; Submitted online {{ optional($a->created_at)->format('d-m-Y') }}</td>
            <td style="text-align:right;">Printed {{ $currentDate }}</td>
        </tr></table>
    </div>

    {{-- ─────────────── PAGE 1 ─────────────── --}}
    @if($headerBase64)
        <img src="{{ $headerBase64 }}" style="width:100%;">
    @elseif($logoBase64)
        <div style="text-align:center;"><img src="{{ $logoBase64 }}" style="height:22mm;"><div class="maroon" style="font-size:16px;font-weight:bold;">{{ org_name('GLOBE ALLIED HEALTHCARE SKILL COUNCIL') }}</div></div>
    @endif
    <div class="maroon" style="text-align:center;font-weight:bold;font-size:11px;margin:4px 0 6px;">{{ org_tagline('An Autonomous Council Registered by Government of India') }}</div>

    <table>
        <tr>
            <td style="width:76%;padding-right:8px;">
                <div style="text-align:center;margin-bottom:8px;"><span class="title">APPLICATION FOR ADMISSION</span></div>
                <table>
                    <tr>
                        <td style="width:50%;padding:0 10px 0 22px;"><div class="lbl">Course Applied for: (Initials)</div><div class="val">{{ $courseDetails->academic_course_short_name ?? '' }}</div></td>
                        <td style="width:50%;padding-left:6px;"><div class="lbl">Semester/Year Applied for:</div><div class="val">{{ $a->semester_applied }}</div></td>
                    </tr>
                </table>
                <table>
                    <tr>
                        <td style="width:33%;padding-right:6px;"><div class="lbl">Study Center Code</div><div class="val">{{ $centreCode }}</div></td>
                        <td style="width:34%;padding:0 3px;"><div class="lbl">Lateral/Fresh/On Demand Admission</div><div class="val">{{ $a->admission_type }}</div></td>
                        <td style="width:33%;padding-left:6px;"><div class="lbl">Admission Session</div><div class="val" style="font-size:8px;">{{ $session }}</div></td>
                    </tr>
                </table>
            </td>
            <td style="width:24%;text-align:right;vertical-align:top;">
                <table style="width:30mm;margin-left:auto;"><tr><td class="photo">
                    @if($photoBase64)<img src="{{ $photoBase64 }}">@else Stick<br>your<br>photo<br>here @endif
                </td></tr></table>
            </td>
        </tr>
    </table>

    <div class="bar" style="margin-top:8px;">[Submitted online &middot; Application No. {{ $a->online_applicant_applicstion_no }} &middot; details as entered by the applicant]</div>

    <div class="lbl">Course Applied for: (Full Form)</div>
    {!! $boxes($a->online_applicant_chcourse) !!}
    <div class="lbl">Name of the Study Centre/ Branch :</div>
    {!! $boxes($a->applicant_institute ?: 'Head Office') !!}
    <div class="lbl">University / Council / Board :</div>
    {!! $boxes(org_name('Globe Allied Healthcare Skill Council')) !!}
    <div class="lbl">Name of the Applicant in English as in the Birth Certificate or Marks Sheet of SSC/ 10th Exam :</div>
    {!! $boxes($a->online_applicant_name) !!}
    <div class="lbl">Father's Name :</div>
    {!! $boxes($a->online_applicant_father_name) !!}
    <div class="lbl">Mother's Name :</div>
    {!! $boxes($a->online_applicant_mother_name) !!}

    <table style="margin-top:2px;">
        <tr>
            <td style="width:24%;">
                <div class="lbl">Date of Birth :</div>
                <table class="boxes" style="width:auto;"><tr>
                    @foreach($dobDigits as $i => $d)
                        <td style="width:4.2mm;">{{ $d }}</td>
                        @if($i === 1 || $i === 3)<td style="border:0;width:1.5mm;"></td>@endif
                    @endforeach
                </tr></table>
                <div class="small" style="font-weight:bold;margin-top:2px;">D D &nbsp;&nbsp; M M &nbsp;&nbsp; Y E A R</div>
            </td>
            <td style="width:16%;padding-left:4px;">
                <div class="lbl">Sex :</div>
                <div><span class="tick">{!! $tick($gender === 'male') !!}</span> <span class="small">Male</span>
                     <span class="tick">{!! $tick($gender === 'female') !!}</span> <span class="small">Female</span><br>
                     <span class="tick">{!! $tick($gender === 'others' || $gender === 'other') !!}</span> <span class="small">Others</span></div>
            </td>
            <td style="width:15%;padding-left:4px;"><div class="lbl">Marital Status :</div><div class="val">{{ $a->marital_status }}</div></td>
            <td style="width:15%;padding-left:4px;"><div class="lbl">Community :</div><div class="val">{{ $community }}</div><div class="small" style="font-weight:bold;text-align:center;">(SC / ST / OBC / GEN)</div></td>
            <td style="width:15%;padding-left:4px;"><div class="lbl">Religion :</div><div class="val">{{ $a->online_applicant_religion }}</div></td>
            <td style="width:15%;padding-left:4px;"><div class="lbl">Nationality :</div><div class="val">{{ $a->online_applicant_nationality }}</div></td>
        </tr>
    </table>

    <table>
        <tr>
            <td style="width:24%;">
                <div class="lbl">Physically Challenged :</div>
                <span class="tick">{!! $tick($physical === 'YES') !!}</span> <span class="small">Yes</span> &nbsp;&nbsp;
                <span class="tick">{!! $tick($physical === 'NO') !!}</span> <span class="small">No</span>
            </td>
            <td style="width:46%;padding-left:4px;"><div class="lbl">Experience :</div><div class="val" style="text-transform:none;">{{ $a->experience }}</div></td>
            <td style="width:15%;padding-left:4px;"><div class="lbl">Blood Group :</div><div class="val">{{ $a->online_applicant_bg }}</div></td>
            <td style="width:15%;padding-left:4px;"><div class="lbl">Aadhaar No. :</div><div class="val" style="font-size:8px;">{{ $aadhaarMasked }}</div></td>
        </tr>
    </table>

    <div class="lbl">Complete Address for Correspondences (Don't repeat name) (Use capital letters only)</div>
    <table>
        <tr>
            <td style="width:63%;"><div class="val val-tall">{{ $address }}</div></td>
            <td style="width:37%;padding-left:10px;">
                <table>
                    <tr><td class="lbl" style="width:32%;padding-top:2px;">Postal City :</td><td><div class="val" style="height:14px;padding:1px 4px;">{{ $a->online_applicant_city }}</div></td></tr>
                    <tr><td class="lbl" style="padding-top:4px;">State :</td><td style="padding-top:2px;"><div class="val" style="height:14px;padding:1px 4px;">{{ $a->online_applicant_state }}</div></td></tr>
                    <tr><td class="lbl" style="padding-top:4px;">Pin Code :</td><td style="padding-top:2px;"><div class="val" style="height:14px;padding:1px 4px;">{{ $a->online_applicant_zip }}</div></td></tr>
                </table>
            </td>
        </tr>
    </table>

    <table style="margin-top:6px;">
        <tr>
            <td class="lbl" style="width:9%;padding-top:4px;">Whatsapp :</td>
            <td style="width:29%;"><div class="val">{{ $a->whatsapp_no ?: $a->online_applicant_mobile_no }}</div></td>
            <td class="lbl" style="width:12%;text-align:right;padding:4px 6px 0 0;">Mobile :</td>
            <td style="width:29%;"><div class="val">{{ $a->online_applicant_mobile_no }}</div></td>
            <td style="width:21%;"></td>
        </tr>
    </table>
    <div class="lbl">E-Mail :</div>
    {!! $boxes($a->online_applicant_email_id) !!}

    <div class="page-break"></div>

    {{-- ─────────────── PAGE 2 ─────────────── --}}
    <div class="bar">ACADEMIC QUALIFICATION</div>
    <p style="font-weight:bold;font-size:9px;margin:6px 0;">Provide complete information on examination marks obtained in all colums. Marks stated in these columns must tally with those in the original mark sheets. Enclose photocopy of certificates. (Attested by gazetted officer)</p>
    <table class="grid">
        <tr>
            <th style="width:14%;">Examination<br>Passed</th>
            <th style="width:19%;">Name of the<br>School / College</th>
            <th style="width:18%;">Name of the<br>Board / University</th>
            <th style="width:15%;">Month &amp; Year<br>of Passing</th>
            <th style="width:15%;">Marks Obtained /<br>total marks</th>
            <th style="width:19%;">Percentage<br>(Aggregate)<br>Grade Point (GP)</th>
        </tr>
        @foreach($tableRows as [$label, $row])
        <tr>
            <td class="head">{!! $label !!}@if(!empty($row['name']))<br><span class="small" style="font-weight:normal;">({{ $row['name'] }})</span>@endif</td>
            <td>{{ $row['school'] ?? '' }}</td>
            <td>{{ $row['board'] ?? '' }}</td>
            <td style="text-align:center;">{{ $row['passing'] ?? '' }}</td>
            <td style="text-align:center;">{{ $row['marks'] ?? '' }}</td>
            <td style="text-align:center;">{{ isset($row['percentage']) && $row['percentage'] !== null && $row['percentage'] !== '' ? $row['percentage'] . (is_numeric($row['percentage']) ? '%' : '') : '' }}</td>
        </tr>
        @endforeach
    </table>
    @if($acad && $acad->last_qualification)
        <div class="small" style="margin-top:3px;"><strong>Last qualification:</strong> {{ $acad->last_qualification }}</div>
    @endif

    <div class="bar" style="margin-top:6px;">DECLARATION BY THE STUDENT</div>
    <ul class="decl">
        @foreach(\App\Models\OnlineApplication::DECLARATION as $line)
            <li>&#9670;&nbsp; {{ org_text($line) }}</li>
        @endforeach
    </ul>
    @if($a->declaration_accepted_at)
        <div class="small" style="margin:2px 0 0 12px;">Accepted online by the applicant on {{ $a->declaration_accepted_at->format('d-m-Y, h:i A') }}.</div>
    @endif

    <div class="lbl" style="margin-top:4px;">Payment Deatils:</div>
    <table class="grid">
        <tr>
            <th style="width:26%;">DD/ NEFT/ RTGS/<br>CHEQUE/ TRANSACTION No.</th>
            <th style="width:22%;">Date</th>
            <th style="width:27%;">Name and Address of Bank</th>
            <th style="width:25%;">Amount</th>
        </tr>
        <tr>
            <td style="text-align:center;height:26px;">{{ $a->payment_transaction_id ?: ($a->payment_mode ? ($payModes[$a->payment_mode] ?? $a->payment_mode) : '') }}</td>
            <td style="text-align:center;">{{ $a->payment_date?->format('d-m-Y') }}</td>
            <td style="text-align:center;">{{ $a->payment_bank ?: ($a->payment_mode ? ($payModes[$a->payment_mode] ?? '') : '') }}</td>
            <td style="text-align:center;">{{ $a->payment_mode ? $amount : '' }}</td>
        </tr>
    </table>

    <table style="margin-top:6px;">
        <tr>
            <td class="lbl" style="width:17%;padding-top:3px;white-space:nowrap;">Reference Through:</td>
            <td style="width:53%;"><div class="val" style="height:14px;padding:1px 4px;">{{ $a->reference_through }}</div></td>
            <td class="lbl" style="width:12%;text-align:right;padding:3px 6px 0 0;">Contact No:</td>
            <td style="width:18%;"><div class="val" style="height:14px;padding:1px 4px;">{{ $a->reference_contact }}</div></td>
        </tr>
    </table>

    <div class="maroon" style="font-weight:bold;font-size:9.5px;margin:6px 0 3px;">List of Documents enclosed :-</div>
    <table>
        @foreach(array_chunk($docs, 3) as $chunk)
        <tr>
            @foreach($chunk as [$doc, $has])
                <td style="width:33%;font-weight:bold;font-size:7.4px;padding:1px 4px 1px 0;"><span class="tick">{!! $tick($has) !!}</span> {{ $doc }}</td>
            @endforeach
        </tr>
        @endforeach
    </table>

    <div class="bar" style="margin-top:6px;">IMPORTANT NOTE</div>
    <p class="maroon" style="font-weight:bold;font-size:8px;margin:4px 0 4px;">The Student must note that the admission granted by the Institute is provisional and subject to scrutiny. If any statement in the application form will be found incorrect or some important information concealed or misrepresented, the admission is liable to be cancelled without refund of fee.</p>

    <table style="margin-top:4px;">
        <tr>
            <td style="width:50%;" class="sig"><div style="height:11mm;"></div>Signature of the Guardian<br>(With Date)</td>
            <td style="width:50%;" class="sig">
                <div style="height:11mm;">@if($signatureBase64)<img src="{{ $signatureBase64 }}">@endif</div>
                Signature of the Applicant<br>(With Date @if($a->declaration_accepted_at){{ $a->declaration_accepted_at->format('d-m-Y') }}@endif)
            </td>
        </tr>
    </table>
    <div class="dash"></div>
    <div class="maroon" style="text-align:center;font-weight:bold;font-size:10px;">(OFFICE USE ONLY)</div>
    <table style="margin-top:4px;">
        <tr>
            <td style="width:33%;padding-right:20px;"><div class="lbl">Course Name :</div><div class="val">{{ $approved ? ($courseDetails->academic_course_short_name ?? $a->online_applicant_chcourse) : '' }}</div></td>
            <td style="width:34%;padding:0 10px;"><div class="lbl">Total Fees :</div><div class="val">{{ $approved && $courseDetails ? 'Rs. ' . number_format((float) $courseDetails->academic_total_fees, 2) : '' }}</div></td>
            <td style="width:33%;padding-left:20px;"><div class="lbl">Enrollment No :</div><div class="val">{{ $approved ? $a->online_applicant_enrollment_no : '' }}</div></td>
        </tr>
    </table>
    <table style="margin-top:14px;">
        <tr>
            <td class="sig" style="text-align:left;width:33%;">Center in Charge Signature</td>
            <td class="sig" style="width:34%;">Accounts in Charge Signature</td>
            <td class="sig" style="text-align:right;width:33%;">Head Office in Charge Signature</td>
        </tr>
    </table>
    <div style="text-align:right;font-weight:bold;font-size:9px;margin-top:6px;">Form fee : Rs 100/-</div>

    <div class="page-break"></div>

    {{-- ─────────────── PAGE 3: agreement (filled in by the institution) ─────────────── --}}
    <div class="bar">AGREEMENT WITH CANDIDATE</div>
    <p style="margin:10px 0 0;font-size:9px;">This agreement is made and entered into this on &nbsp;______ - ______ - ____________&nbsp; by institution with</p>
    <table style="margin-top:6px;">
        <tr><td style="width:15%;font-size:9px;padding-top:4px;">Candidate Name:</td><td class="line">{{ $a->online_applicant_name }}</td></tr>
        <tr><td style="font-size:9px;padding-top:6px;">Course:</td><td class="line">{{ $a->online_applicant_chcourse }}</td></tr>
        <tr><td style="font-size:9px;padding-top:6px;">Address:</td><td class="line">{{ $address }}</td></tr>
        <tr><td></td><td class="line">{{ collect([$a->online_applicant_city, $a->online_applicant_state, $a->online_applicant_zip])->filter()->implode(', ') }}</td></tr>
    </table>

    <table class="fee" style="margin-top:12px;">
        <tr>
            <th style="width:13%;">Year</th>
            <th colspan="2" style="width:44%;">Particulars</th>
            <th style="width:21%;">Time of Payment</th>
            <th style="width:22%;">Total Payment<br>per year</th>
        </tr>
        <tr>
            <td rowspan="4" class="yr">1st Year</td>
            <td colspan="2" class="maroon" style="font-weight:bold;font-size:10.5px;height:24px;">ADMISSION FEE:-</td>
            <td class="maroon" style="text-align:center;font-weight:bold;font-size:8.4px;">At the time of<br>Reported confirmed</td>
            <td rowspan="4"></td>
        </tr>
        @for($i = 1; $i <= 3; $i++)
        <tr><td class="inst">Installment - {{ $i }}</td><td></td><td></td></tr>
        @endfor
        @foreach(['2nd Year', '3rd Year', '4th Year', '5th Year'] as $yr)
        <tr><td rowspan="4" class="yr">{{ $yr }}</td><td class="inst">Installment - 1</td><td></td><td></td><td rowspan="4"></td></tr>
        @for($i = 2; $i <= 4; $i++)
        <tr><td class="inst">Installment - {{ $i }}</td><td></td><td></td></tr>
        @endfor
        @endforeach
        <tr>
            <td colspan="4" class="maroon" style="text-align:center;font-weight:bold;font-size:17px;height:26px;">Grand Total Rs :</td>
            <td></td>
        </tr>
    </table>

    <div style="font-size:9px;margin-top:10px;">Contract Amount</div>
    <table><tr><td style="width:3%;font-size:9px;padding-top:4px;">Rs</td><td class="line"></td></tr></table>
    <div class="small" style="margin-top:2px;">(Including Admission fee and Tuition fee)</div>
    <ul class="decl" style="margin-top:6px;">
        <li>&#9670;&nbsp; Excluding the charges of Books,Uniforms, Registration fee, Exam form fill up fee, Laboratory fee, Development fee, Clinical Training fee etc.</li>
        <li>&#9670;&nbsp; Admission fees, course fees and any type of fees non-refundable in any circumstance.</li>
    </ul>

    <table style="margin-top:28px;">
        <tr>
            <td style="width:40%;border-top:1px solid #333;" class="sig"><div style="padding-top:4px;font-size:10px;">Student's/ Guardian's Signature</div></td>
            <td style="width:20%;"></td>
            <td style="width:40%;border-top:1px solid #333;" class="sig"><div style="padding-top:4px;font-size:10px;">Authority Signature with Seal</div></td>
        </tr>
    </table>
</body>
</html>
