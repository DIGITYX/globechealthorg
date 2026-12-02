<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>22-26 Marksheet - {{ preg_replace('/-\d+$/', '', $semSem->enrollment_no ?? '') }}</title>
    <style>
        @page { margin: 15px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #000; }
        .header { text-align: center; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; font-weight: 800; text-transform: uppercase; }
        .header .sub-title { background-color: #F59B29; display: inline-block; padding: 2px 15px; border-radius: 20px; font-size: 14px; font-weight: 800; text-transform: uppercase; }
        .header .tagline { color: #dc3545; font-size: 11px; margin: 3px 0; font-weight: 600; }
        .header .statement { font-size: 22px; font-weight: bold; margin: 8px 0; }
        .student-info { width: 100%; margin-bottom: 8px; font-size: 11px; font-weight: 600; }
        .student-info td { vertical-align: top; padding: 1px 5px; }
        .marks-table { width: 100%; border-collapse: collapse; border: 2px solid {{ brand('primary', '#7a0202') }}; margin-bottom: 5px; }
        .marks-table th, .marks-table td { border: 1px solid {{ brand('primary', '#7a0202') }}; padding: 3px 4px; text-align: center; font-size: 10px; }
        .marks-table th { background-color: #f0f0f0; font-weight: bold; }
        .summary-table { width: 100%; border-collapse: collapse; border: 2px solid {{ brand('primary', '#7a0202') }}; }
        .summary-table th, .summary-table td { border: 1px solid {{ brand('primary', '#7a0202') }}; padding: 3px 6px; text-align: center; font-size: 10px; }
        .summary-table th { background-color: #f0f0f0; font-weight: bold; }
        .footer { margin-top: 15px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
        .text-left { text-align: left; }
        .text-capitalize { text-transform: capitalize; }
        .text-uppercase { text-transform: uppercase; }
    </style>
</head>
<body>
    @php
    $totalTheoryMarks = 0;
    $totalPracticalMarks = 0;
    $totalTheoryMax = 0;
    $totalPracticalMax = 0;

    // Exam held date: prefer submit row's main_examheld / exam_held_date
    $rawExamHeld = $semSem->exam_held_date ?? null;
    $firstMark = $marks->first();
    if ($firstMark) {
        $rawExamHeld = $firstMark->getRawOriginal('main_examheld')
            ?: $firstMark->getRawOriginal('exam_held_date') ?: $rawExamHeld;
    }
    $examHeldDate = null;
    if ($rawExamHeld) {
        try { $examHeldDate = \Carbon\Carbon::parse($rawExamHeld); }
        catch (\Throwable $e) { $examHeldDate = null; }
    }

    // Date of issue: prefer submit row's main_dateofissue / date_of_issue
    $rawIssue = $firstMark ? ($firstMark->getRawOriginal('main_dateofissue') ?: $firstMark->getRawOriginal('date_of_issue')) : null;
    $rawIssue = $rawIssue ?: ($semSem->date_of_issue ?? null);
    $issueDate = null;
    if ($rawIssue) {
        try { $issueDate = \Carbon\Carbon::parse($rawIssue); }
        catch (\Throwable $e) { $issueDate = null; }
    }
    @endphp

    <div class="header">
        <h2>GLOBE ALLIED</h2>
        <div class="sub-title">HEALTHCARE SKILL COUNCIL</div>
        <p class="tagline">{{ org_tagline('An Autonomous Council Registered by Government of India') }}</p>
        <div class="statement">STATEMENT OF MARKS</div>
        @if($examHeldDate)
        <p style="font-weight:700;margin:2px 0;">
            {{ $examHeldDate->format('Y') - 1 }} - {{ $examHeldDate->format('Y') }}
        </p>
        @endif
    </div>

    <table class="student-info">
        <tr>
            <td style="width:60%;">
                <strong>NAME :</strong> {{ $marks->first()->student_name ?? 'N/A' }}<br>
                <strong>FATHER'S/HUSBAND'S NAME :</strong> {{ $marks->first()->father_name ?? 'N/A' }}<br>
                <strong>ENROLLMENT NO. :</strong> {{ preg_replace('/-\d+$/', '', $semSem->enrollment_no ?? '') }}<br>
                <strong>COURSE NAME :</strong> {{ $marks->first()->course_name ?? 'N/A' }}<br>
                <strong>INSTITUTE/COLLEGE NAME :</strong> {{ $instituteName ?: 'N/A' }}
            </td>
            <td style="width:40%;">
                <strong>YEAR/SEMESTER :</strong> {{ $syllabusYear }}<br>
                <strong>EXAM HELD :</strong> {{ $examHeldDate ? $examHeldDate->format('F, Y') : 'Pending' }}
            </td>
        </tr>
    </table>

    <table class="marks-table">
        <thead>
            <tr>
                <th rowspan="2">SL NO.</th>
                <th rowspan="2">SUBJECT(S)/PAPER(S)</th>
                <th colspan="2">Theory Assessment</th>
                <th colspan="2">Practical / Internal Assessment</th>
                <th rowspan="2">Grade</th>
                <th rowspan="2">Grade Point</th>
            </tr>
            <tr>
                <th>F.M</th>
                <th>M.Q</th>
                <th>F.M</th>
                <th>M.Q</th>
            </tr>
        </thead>
        <tbody>
            @foreach($marks as $value)
            @php
            $totalTheoryMarks += (int)($value->theory_marks ?? 0);
            $totalPracticalMarks += (int)($value->practical_marks ?? 0);
            $totalTheoryMax += (int)($value->theory_max_marks ?? 0);
            $totalPracticalMax += (int)($value->practical_max_marks ?? 0);
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="text-capitalize">{{ $value->subject_name }}</td>
                <td>{{ $value->theory_max_marks ?? '-' }}</td>
                <td>{{ $value->theory_marks ?? '-' }}</td>
                <td>{{ $value->practical_max_marks ?? '-' }}</td>
                <td>{{ $value->practical_marks ?? '-' }}</td>
                <td class="text-uppercase">{{ $value->grade ?? '-' }}</td>
                <td>{{ $value->grade_point ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @php
    $grandTotalObtained = $totalTheoryMarks + $totalPracticalMarks;
    $grandTotalMax = $totalTheoryMax + $totalPracticalMax;
    $overallPct = $grandTotalMax > 0 ? round(($grandTotalObtained / $grandTotalMax) * 100) : 0;
    $overallGrade = 'F';
    if ($overallPct >= 90) $overallGrade = 'A+';
    elseif ($overallPct >= 80) $overallGrade = 'A';
    elseif ($overallPct >= 70) $overallGrade = 'B+';
    elseif ($overallPct >= 60) $overallGrade = 'B';
    elseif ($overallPct >= 50) $overallGrade = 'C';
    @endphp

    <table class="summary-table">
        <tr>
            <th>Sem/Year</th>
            <th>{{ $syllabusYear }}</th>
            <th>Grand Total</th>
            <th colspan="2">Result Overall</th>
        </tr>
        <tr>
            <td>FULL MARKS</td>
            <td>{{ $grandTotalMax }}</td>
            <td>{{ $grandTotalObtained }}</td>
            <td style="width:25%;">{{ $overallGrade }}</td>
            <td style="width:25%;">{{ $overallPct }}%</td>
        </tr>
    </table>

    <div class="footer">
        result declared : {{ $issueDate ? $issueDate->format('d-m-Y') : 'Pending' }}
    </div>
</body>
</html>
