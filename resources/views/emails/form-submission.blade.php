<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $form }}</title>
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
                @if($audience === 'admin')
                    <p style="margin:0 0 12px;font-size:16px;"><strong>New {{ $form }}</strong>@if($reference) &middot; {{ $reference }}@endif</p>
                    <table role="presentation" cellpadding="6" cellspacing="0" style="width:100%;border-collapse:collapse;font-size:14px;">
                        @foreach($fields as $label => $value)
                        <tr>
                            <td style="border-bottom:1px solid #eee;color:{{ brand('primary', '#7A0202') }};width:38%;vertical-align:top;">{{ $label }}</td>
                            <td style="border-bottom:1px solid #eee;vertical-align:top;white-space:pre-line;">{{ \Illuminate\Support\Str::limit((string) $value, 800) }}</td>
                        </tr>
                        @endforeach
                    </table>
                    <p style="margin:16px 0 0;font-size:13px;color:#666;">Open the admin panel to see the full details and any uploaded files.</p>
                @else
                    <p style="margin:0 0 12px;">Dear {{ $name ?: 'Applicant' }},</p>
                    <p style="margin:0 0 12px;">Thank you. We have received your {{ $form }}.</p>
                    @if($reference)
                    <p style="margin:0 0 12px;">Your reference number is <strong style="color:{{ brand('primary', '#7A0202') }};">{{ $reference }}</strong>. Please keep it for any follow-up.</p>
                    @endif
                    <p style="margin:0 0 12px;">Our team will review it and contact you soon.</p>
                    <p style="margin:0;font-size:13px;color:#666;">This is an automatic message. For questions, call {{ org_contact('phone', '+91 9432 719 713') }} or email {{ org_contact('email', 'globechealth@gmail.com') }}.</p>
                @endif
            </td>
        </tr>
    </table>
</body>
</html>
