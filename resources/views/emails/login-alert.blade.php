<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New sign-in</title>
</head>
<body style="margin:0;padding:24px;background:{{ brand('soft', '#F9EFC8') }};font-family:Arial,Helvetica,sans-serif;color:#333;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;margin:0 auto;background:#ffffff;border-radius:8px;">
        <tr>
            <td style="background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};padding:16px 24px;border-radius:8px 8px 0 0;font-size:16px;font-weight:bold;">
                {{ config('organization.name.en') }}
            </td>
        </tr>
        <tr>
            <td style="padding:24px;">
                <p style="margin:0 0 12px;font-size:17px;font-weight:bold;">New sign-in to the {{ $panel }}</p>
                <p style="margin:0 0 12px;">Your account was just signed in from a device we have not seen before:</p>
                <table role="presentation" cellpadding="4" cellspacing="0" style="margin:0 0 16px;font-size:14px;">
                    <tr><td style="color:#777;">Device</td><td><strong>{{ $device }}</strong></td></tr>
                    <tr><td style="color:#777;">IP address</td><td>{{ $ip }}</td></tr>
                    <tr><td style="color:#777;">Time</td><td>{{ $when }}</td></tr>
                </table>
                <p style="margin:0 0 16px;">If this was you, you do not need to do anything.</p>
                <p style="margin:0 0 16px;">If it was not you, change your password now and sign out the other devices:</p>
                <p style="margin:0 0 8px;"><a href="{{ $securityUrl }}" style="display:inline-block;background:{{ brand('primary', '#7A0202') }};color:#fff;padding:10px 18px;border-radius:6px;text-decoration:none;font-weight:bold;">Review signed-in devices</a></p>
            </td>
        </tr>
    </table>
</body>
</html>
