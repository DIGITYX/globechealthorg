<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $what }}</title>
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
                <p style="margin:0 0 12px;">Dear {{ $name ?: 'Applicant' }},</p>
                @if($approved)
                    <p style="margin:0 0 12px;"><strong style="color:#1B6F1B;">Good news:</strong> your {{ $what }}@if($reference) ({{ $reference }})@endif has been <strong>approved</strong>.</p>
                @else
                    <p style="margin:0 0 12px;">We have reviewed your {{ $what }}@if($reference) ({{ $reference }})@endif and unfortunately it has <strong>not been approved</strong>.</p>
                    @if($reason)
                    <p style="margin:0 0 12px;padding:10px 12px;background:#FFF5F5;border-left:4px solid {{ brand('primary', '#7A0202') }};white-space:pre-line;"><strong>Reason:</strong> {{ $reason }}</p>
                    @endif
                @endif

                @if($details)
                <table role="presentation" cellpadding="6" cellspacing="0" style="width:100%;border-collapse:collapse;font-size:14px;margin:0 0 12px;">
                    @foreach($details as $label => $value)
                    <tr>
                        <td style="border-bottom:1px solid #eee;color:{{ brand('primary', '#7A0202') }};width:40%;">{{ $label }}</td>
                        <td style="border-bottom:1px solid #eee;"><strong>{{ $value }}</strong></td>
                    </tr>
                    @endforeach
                </table>
                @endif

                @if($nextStep)
                <p style="margin:0 0 12px;">{{ $nextStep }}</p>
                @endif

                <p style="margin:0;font-size:13px;color:#666;">
                    @if($approved)Please keep this email for your records.@else You can contact us to know more or to apply again.@endif
                    Call {{ org_contact('phone', '+91 9432 719 713') }} or email {{ org_contact('email', 'globechealth@gmail.com') }}.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
