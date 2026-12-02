@php
    $d = $d + ['class_title' => '', 'subject' => '', 'course' => '', 'teacher' => '', 'start' => '', 'duration' => '', 'join_from' => '', 'portal_url' => '', 'enrollment_no' => ''];
    $dates = $d['dates'] ?? [];
    $rows = ['Class' => $d['class_title'], 'Subject' => $d['subject'], 'Course' => $d['course'], 'Teacher' => $d['teacher']];
    if ($kind === 'class_changed') {
        $rows['Old time'] = ($d['old_start'] ?? '') . ' IST';
        $rows['New time'] = $d['start'] . ' IST';
    } elseif (!($kind === 'class_scheduled' && count($dates) > 1)) {
        $rows['Date & time'] = $d['start'] . ' IST';
    }
    if ($kind !== 'class_cancelled') {
        $rows['Duration'] = $d['duration'];
    }
    $rows['Enrollment no.'] = $d['enrollment_no'];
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

                @switch($kind)
                    @case('class_scheduled')
                        <p style="margin:0 0 12px;">{{ count($dates) > 1 ? 'New online classes have' : 'A new online class has' }} been scheduled for you.</p>
                        @break
                    @case('class_changed')
                        <p style="margin:0 0 12px;">The <strong>time of your online class has changed</strong>. Please note the new time.</p>
                        @break
                    @case('class_cancelled')
                        <p style="margin:0 0 12px;">The online class below has been <strong>cancelled</strong>.</p>
                        @if(!empty($d['reason']))
                        <p style="margin:0 0 12px;padding:10px 12px;background:#FFF5F5;border-left:4px solid {{ brand('primary', '#7A0202') }};white-space:pre-line;"><strong>Reason:</strong> {{ $d['reason'] }}</p>
                        @endif
                        @break
                    @case('class_reminder')
                        <p style="margin:0 0 12px;"><strong>Reminder:</strong> your online class starts in about an hour.</p>
                        @break
                @endswitch

                <table role="presentation" cellpadding="6" cellspacing="0" style="width:100%;border-collapse:collapse;font-size:14px;margin:0 0 14px;">
                    @foreach($rows as $label => $value)
                        @if($value !== '' && $value !== null && $value !== ' IST')
                        <tr>
                            <td style="border-bottom:1px solid #eee;color:{{ brand('primary', '#7A0202') }};width:40%;">{{ $label }}</td>
                            <td style="border-bottom:1px solid #eee;"><strong>{{ $value }}</strong></td>
                        </tr>
                        @endif
                    @endforeach
                </table>

                @if($kind === 'class_scheduled' && count($dates) > 1)
                <p style="margin:0 0 6px;font-weight:bold;color:{{ brand('primary', '#7A0202') }};">Class dates (IST)</p>
                <ol style="margin:0 0 14px;padding-left:20px;font-size:14px;line-height:1.6;">
                    @foreach($dates as $dt)<li>{{ $dt }}</li>@endforeach
                </ol>
                @endif

                @if($kind !== 'class_cancelled')
                <p style="margin:0 0 14px;font-size:14px;">Sign in with your student login and open <strong>Online Class</strong>. The <strong>Join class</strong> button opens from {{ $kind === 'class_scheduled' && count($dates) > 1 ? '15 minutes before each class' : $d['join_from'] }} and takes you to the class video meeting. Use your real name in Meet so your teacher can mark attendance.</p>
                <p style="margin:0 0 16px;">
                    <a href="{{ $d['portal_url'] }}" style="display:inline-block;background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};text-decoration:none;font-weight:bold;padding:10px 18px;border-radius:6px;">Open Online Class</a>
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
