<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your login code</title>
</head>
<body style="margin:0;padding:24px;background:{{ brand('soft', '#F9EFC8') }};font-family:Arial,Helvetica,sans-serif;color:#333;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;margin:0 auto;background:#ffffff;border-radius:8px;">
        <tr>
            <td style="background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};padding:16px 24px;border-radius:8px 8px 0 0;font-size:16px;font-weight:bold;">
                {{ config('organization.name.en') }}
                <div style="font-size:13px;font-weight:600;margin-top:3px;color:#ffffff;">{{ config('organization.name.hi') }}</div>
                <div style="font-size:13px;font-weight:600;margin-top:1px;color:#ffffff;">{{ config('organization.name.bn') }}</div>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;">
                <p style="margin:0 0 12px;">Use this code to finish logging in to the {{ $panel }}:</p>
                <p style="margin:0 0 16px;font-size:32px;font-weight:bold;letter-spacing:8px;color:{{ brand('primary', '#7A0202') }};">{{ $code }}</p>
                <p style="margin:0 0 12px;">The code expires in {{ $minutes }} minutes and can be used once.</p>
                <p style="margin:0;font-size:13px;color:#666;">If you did not try to log in, someone may know your password. Change it as soon as possible and contact the site administrator.</p>
            </td>
        </tr>
    </table>
</body>
</html>
