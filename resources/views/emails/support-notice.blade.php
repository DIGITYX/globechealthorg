@php
    $d = $d + ['ref' => '', 'title' => '', 'by' => '', 'excerpt' => '', 'link' => '', 'resolved' => false];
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
            </td>
        </tr>
        <tr>
            <td style="padding:24px;">
                <p style="margin:0 0 12px;">Dear {{ $name ?: 'Sir / Madam' }},</p>
                <p style="margin:0 0 12px;">The office {{ $d['resolved'] ? 'answered and resolved' : 'answered' }} your request <strong>{{ $d['ref'] }} “{{ $d['title'] }}”</strong>:</p>
                <p style="margin:0 0 16px;padding:10px 12px;background:#F4FAF5;border-left:4px solid #1B6F1B;white-space:pre-line;">{{ $d['excerpt'] }}</p>
                <p style="margin:0 0 16px;"><a href="{{ $d['link'] }}" style="display:inline-block;background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};text-decoration:none;font-weight:bold;padding:10px 18px;border-radius:6px;">Open the request</a></p>
                <p style="margin:0;font-size:13px;color:#666;">This is an automatic email; please reply on the website, not to this email.</p>
            </td>
        </tr>
    </table>
</body>
</html>
