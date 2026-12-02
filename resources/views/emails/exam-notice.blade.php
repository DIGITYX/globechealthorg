@php
    $d = $d + ['exam_title' => '', 'exam_code' => '', 'course' => '', 'start' => '', 'end' => '', 'duration' => '', 'opens' => '', 'late_entry' => '', 'portal_url' => '', 'enrollment_no' => ''];
    $staff = $kind === 'examiner';
    $rows = ['Exam' => $d['exam_title'], 'Exam code' => $d['exam_code'], 'Course' => $d['course']];
    if (!$staff) {
        $rows['Enrollment no.'] = $d['enrollment_no'];
    }
    if (in_array($kind, ['published', 'reminder', 'examiner'], true)) {
        $rows += ['Exam window (IST)' => $d['start'] . ' to ' . $d['end'], 'Time to answer' => $d['duration']];
    }
    if (in_array($kind, ['published', 'reminder'], true)) {
        $rows += ['Portal opens' => $d['opens'] . ' IST', 'Last time to start' => $d['late_entry']];
    }
    if ($kind === 'cancelled') {
        $rows['Was scheduled for'] = $d['start'] . ' IST';
    }
    if ($kind === 'submitted') {
        $rows += ['Received at (IST)' => $d['submitted_at'] ?? '', 'Questions answered' => $d['answered'] ?? '', 'Script no.' => $d['script'] ?? ''];
    }
    if ($kind === 'result') {
        $rows += ['Marks' => $d['score'] ?? '', 'Result' => $d['result'] ?? '', 'Script no.' => $d['script'] ?? ''];
    }
    if ($kind === 'examiner') {
        $rows['Your role'] = $d['role'] ?? 'Examiner';
    }
    $button = match ($kind) {
        'published', 'reminder' => ['Open the Online Exam Portal', $d['portal_url']],
        'result' => ['See your result', $d['portal_url']],
        'examiner' => ['Open the Staff Portal', $d['staff_url'] ?? ''],
        default => null,
    };
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $subjectLine }}</title>
</head>
<body style="margin:0;padding:24px;background:{{ brand('soft', '#F9EFC8') }};font-family:Arial,Helvetica,sans-serif;color:#333;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:8px;">
        <tr>
            <td style="background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};padding:16px 24px;border-radius:8px 8px 0 0;font-size:16px;font-weight:bold;">
                {{ config('organization.name.en') }}
                <div style="font-size:13px;font-weight:600;margin-top:3px;color:#ffffff;">{{ config('organization.name.hi') }}</div>
                <div style="font-size:13px;font-weight:600;margin-top:1px;color:#ffffff;">{{ config('organization.name.bn') }}</div>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;">
                <p style="margin:0 0 12px;">Dear {{ $name ?: ($staff ? 'Colleague' : 'Student') }},</p>

                @switch($kind)
                    @case('published')
                        <p style="margin:0 0 12px;">Your <strong>online exam</strong> has been scheduled. Please note the date and time below.</p>
                        @break
                    @case('reminder')
                        <p style="margin:0 0 12px;"><strong>Reminder:</strong> your online exam is coming up soon.</p>
                        @break
                    @case('cancelled')
                        <p style="margin:0 0 12px;">The online exam below has been <strong>cancelled</strong>. You do not need to appear at the scheduled time. We will tell you the new date.</p>
                        @if(!empty($d['reason']))
                        <p style="margin:0 0 12px;padding:10px 12px;background:#FFF5F5;border-left:4px solid {{ brand('primary', '#7A0202') }};white-space:pre-line;"><strong>Reason:</strong> {{ $d['reason'] }}</p>
                        @endif
                        @break
                    @case('submitted')
                        <p style="margin:0 0 12px;">We have <strong>received your answers</strong>. {{ $d['how'] ?? '' }} Please keep this email as your receipt.</p>
                        @break
                    @case('result')
                        <p style="margin:0 0 12px;">The <strong>result</strong> of your online exam has been released.</p>
                        @break
                    @case('examiner')
                        <p style="margin:0 0 12px;">You have been assigned to mark the written answers of the online exam below. The scripts appear in your Staff Portal after students finish.</p>
                        @break
                @endswitch

                <table role="presentation" cellpadding="6" cellspacing="0" style="width:100%;border-collapse:collapse;font-size:14px;margin:0 0 14px;">
                    @foreach($rows as $label => $value)
                        @if($value !== '' && $value !== null)
                        <tr>
                            <td style="border-bottom:1px solid #eee;color:{{ brand('primary', '#7A0202') }};width:40%;">{{ $label }}</td>
                            <td style="border-bottom:1px solid #eee;"><strong @if($label === 'Result') style="color:{{ $value === 'PASS' ? '#1B6F1B' : '#7A0202' }}" @endif>{{ $value }}</strong></td>
                        </tr>
                        @endif
                    @endforeach
                </table>

                @if(in_array($kind, ['published', 'reminder'], true))
                <p style="margin:0 0 6px;font-weight:bold;color:{{ brand('primary', '#7A0202') }};">Before the exam</p>
                <ul style="margin:0 0 14px;padding-left:20px;font-size:14px;line-height:1.5;">
                    <li>Use a laptop or a phone with a stable internet connection, fully charged.</li>
                    <li>Sign in with your student login, then open the Online Exam Portal. The exam appears there only during the window above.</li>
                    @if(!empty($d['webcam']))<li>Allow the camera when the portal asks; this exam needs your webcam on.</li>@endif
                    <li>Do not switch tabs or leave the exam page while answering.</li>
                </ul>
                @endif

                @if($button && $button[1])
                <p style="margin:0 0 16px;">
                    <a href="{{ $button[1] }}" style="display:inline-block;background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};text-decoration:none;font-weight:bold;padding:10px 18px;border-radius:6px;">{{ $button[0] }}</a>
                </p>
                @endif

                <p style="margin:0;font-size:13px;color:#666;">
                    This is an automatic email; please do not reply to it.
                    For help, call {{ org_contact('phone', '+91 9432 719 713') }} or email {{ org_contact('email', 'globechealth@gmail.com') }}.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
