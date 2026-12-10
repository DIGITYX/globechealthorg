@php
    $d = $d + ['label' => 'Fee', 'amount' => '', 'due' => '', 'late' => 0, 'balance' => '', 'overdue' => '', 'course' => '', 'enrollment_no' => '', 'link' => '', 'online' => false];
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
                @if($kind === 'fee_due_soon')
                    <p style="margin:0 0 12px;">This is a friendly reminder that your <strong>{{ $d['label'] }}</strong> of <strong>{{ $d['amount'] }}</strong>@if($d['course']) for {{ $d['course'] }}@endif is due on <strong>{{ $d['due'] }}</strong>.</p>
                @else
                    <p style="margin:0 0 12px;">Your <strong>{{ $d['label'] }}</strong> of <strong>{{ $d['amount'] }}</strong>@if($d['course']) for {{ $d['course'] }}@endif was due on <strong>{{ $d['due'] }}</strong> and is now {{ $d['late'] }} day{{ $d['late'] == 1 ? '' : 's' }} overdue. Please pay it as soon as you can.</p>
                @endif
                <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 16px;font-size:14px;">
                    <tr><td style="padding:2px 12px 2px 0;color:#666;">Total balance</td><td style="padding:2px 0;font-weight:bold;">{{ $d['balance'] }}</td></tr>
                    @if($kind === 'fee_overdue')<tr><td style="padding:2px 12px 2px 0;color:#666;">Overdue now</td><td style="padding:2px 0;font-weight:bold;color:#b00020;">{{ $d['overdue'] }}</td></tr>@endif
                </table>
                <p style="margin:0 0 16px;"><a href="{{ $d['link'] }}" style="display:inline-block;background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};text-decoration:none;font-weight:bold;padding:10px 18px;border-radius:6px;">{{ $d['online'] ? 'Pay online now' : 'See my fees' }}</a></p>
                <p style="margin:0 0 12px;font-size:14px;">{{ $d['online'] ? 'You can pay by UPI, card or net banking and get your receipt at once, or pay' : 'Please pay' }} at your centre or the head office and ask for a receipt. If you have already paid, please ignore this email.</p>
                <p style="margin:0;font-size:13px;color:#666;">Enrollment no. {{ $d['enrollment_no'] }}. This is an automatic email; please do not reply. For help call {{ org_contact('phone', '+91 9432 719 713') }} or email {{ org_contact('email', 'globechealth@gmail.com') }}.</p>
            </td>
        </tr>
    </table>
</body>
</html>
