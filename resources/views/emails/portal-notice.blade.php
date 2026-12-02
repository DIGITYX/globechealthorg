@php
    $d = $d + ['until' => null, 'reason' => null, 'reference' => null, 'days' => null, 'fee' => null, 'enrollment_no' => '', 'link' => '', 'portal' => ''];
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
                <p style="margin:0 0 12px;">Dear {{ $name ?: 'Student' }},</p>
                @if($kind === 'portal_approved')
                    <p style="margin:0 0 12px;">Your payment was confirmed. Your <strong>student portal is open until {{ $d['until'] }}</strong> — results, ID card, classes, exams, learning and everything else.</p>
                    <p style="margin:0 0 16px;"><a href="{{ $d['portal'] }}" style="display:inline-block;background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};text-decoration:none;font-weight:bold;padding:10px 18px;border-radius:6px;">Open the student portal</a></p>
                @elseif($kind === 'portal_rejected')
                    <p style="margin:0 0 12px;">We could not confirm the payment you sent for the student portal activation @if($d['reference'])(reference {{ $d['reference'] }}) @endif.</p>
                    @if($d['reason'])<p style="margin:0 0 12px;padding:10px 12px;background:#FFF5F5;border-left:4px solid {{ brand('primary', '#7A0202') }};"><strong>Reason:</strong> {{ $d['reason'] }}</p>@endif
                    <p style="margin:0 0 16px;">Please check and send the proof again from the activation page.</p>
                    <p style="margin:0 0 16px;"><a href="{{ $d['link'] }}" style="display:inline-block;background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};text-decoration:none;font-weight:bold;padding:10px 18px;border-radius:6px;">Go to portal activation</a></p>
                @else
                    <p style="margin:0 0 12px;">Your student portal is <strong>open only until {{ $d['until'] }}</strong> ({{ $d['days'] }} days from today). To keep using it without a break, pay the yearly activation fee of <strong>₹{{ number_format((float) $d['fee'], 0) }}</strong> and send the payment proof.</p>
                    <p style="margin:0 0 16px;"><a href="{{ $d['link'] }}" style="display:inline-block;background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};text-decoration:none;font-weight:bold;padding:10px 18px;border-radius:6px;">Renew the portal</a></p>
                @endif
                <p style="margin:0;font-size:13px;color:#666;">Enrollment no. {{ $d['enrollment_no'] }}. This is an automatic email; please do not reply. For help call {{ org_contact('phone', '+91 9432 719 713') }} or email {{ org_contact('email', 'globechealth@gmail.com') }}.</p>
            </td>
        </tr>
    </table>
</body>
</html>
