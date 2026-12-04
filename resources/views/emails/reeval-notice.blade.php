@php
    $d = $d + ['exam_title' => '', 'exam_code' => '', 'enrollment_no' => '', 'link' => '', 'old' => '', 'new' => '', 'result' => '', 'note' => ''];
    $done = $kind === 'reeval_done';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $subjectLine }}</title>
</head>
<body style="margin:0;padding:24px;background:{{ brand('soft', '#F9EFC8') }};font-family:Arial,Helvetica,sans-serif;color:#333;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:8px;">
        <tr><td style="background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};padding:16px 24px;border-radius:8px 8px 0 0;font-size:16px;font-weight:bold;">{{ config('organization.name.en') }}</td></tr>
        <tr>
            <td style="padding:24px;">
                <p style="margin:0 0 12px;">Dear {{ $name ?: 'Student' }},</p>
                @if($done)
                    <p style="margin:0 0 12px;">The re-evaluation of your online exam <strong>{{ $d['exam_title'] }}</strong> ({{ $d['exam_code'] }}) is complete.</p>
                    <table role="presentation" cellpadding="6" cellspacing="0" style="margin:0 0 16px;border-collapse:collapse;">
                        <tr><td style="color:{{ brand('primary', '#7A0202') }};">Marks before</td><td><strong>{{ $d['old'] }}</strong></td></tr>
                        <tr><td style="color:{{ brand('primary', '#7A0202') }};">Marks after re-evaluation</td><td><strong>{{ $d['new'] }}</strong></td></tr>
                        <tr><td style="color:{{ brand('primary', '#7A0202') }};">Result</td><td><strong style="color:{{ $d['result'] === 'PASS' ? '#1B6F1B' : '#7A0202' }}">{{ $d['result'] }}</strong></td></tr>
                    </table>
                @else
                    <p style="margin:0 0 12px;">Your re-evaluation request for <strong>{{ $d['exam_title'] }}</strong> ({{ $d['exam_code'] }}) was not accepted.</p>
                    <p style="margin:0 0 16px;padding:10px 12px;background:#FFF6E5;border-left:4px solid #C99A06;">{{ $d['note'] }}</p>
                @endif
                <p style="margin:0 0 16px;"><a href="{{ $d['link'] }}" style="display:inline-block;background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};text-decoration:none;font-weight:bold;padding:10px 18px;border-radius:6px;">See my results</a></p>
                <p style="margin:0;font-size:13px;color:#666;">Enrollment no. {{ $d['enrollment_no'] }}. This is an automatic email; please do not reply to it.</p>
            </td>
        </tr>
    </table>
</body>
</html>
