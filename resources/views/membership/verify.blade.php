<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Verify a membership — {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<meta name="description" content="Confirm that a membership or award number issued by {{ org_short('GAHSC') }} is genuine.">
<link href="/lib/fonts/fonts.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/membership.css') }}?v=20261228a">
<style>
    .vwrap { max-width: 680px; margin: 0 auto; padding: 36px 18px 60px; }
    .vcard { background: #fff; border: 1.5px solid var(--line); border-radius: var(--r);
             box-shadow: var(--shadow); padding: 26px 24px; }
    .vcard h1 { color: var(--maroon); font-size: 24px; margin-bottom: 6px; }
    .vcard .sub { color: var(--muted); font-size: 13.5px; line-height: 1.6; margin-bottom: 18px; }
    .vform { display: flex; gap: 8px; flex-wrap: wrap; }
    .vform input { flex: 1; min-width: 220px; padding: 11px 13px; border: 1.5px solid var(--line);
                   border-radius: 12px; font: 500 13.5px Poppins, sans-serif; outline: none; }
    .vform input:focus { border-color: var(--orange); box-shadow: 0 0 0 3px rgba(245,158,44,.18); }
    .vform button { border: 0; border-radius: 12px; padding: 11px 22px; background: var(--maroon);
                    color: #fff; font: 700 13.5px Poppins, sans-serif; cursor: pointer; }
    .res { margin-top: 20px; border-top: 1.5px dashed var(--line); padding-top: 18px; }
    .res dl { display: grid; grid-template-columns: 150px 1fr; gap: 8px 14px; font-size: 13.5px; }
    .res dt { color: var(--muted); }
    .res dd { color: var(--ink); font-weight: 600; }
    .ok { display: inline-block; padding: 4px 14px; border-radius: 30px; background: #e4f7ea;
          color: #0f7a35; font: 700 11.5px Poppins, sans-serif; text-transform: uppercase; letter-spacing: .6px; }
    .no { background: #fdeaea; color: #a00; padding: 12px 14px; border-radius: 12px; font-size: 13.5px; }
</style>
</head>
<body>
<div class="vwrap">
    <div class="vcard">
        <h1>Verify a membership</h1>
        <p class="sub">Enter the membership or award number printed on the certificate to confirm that it was
            issued by {{ org_name('Globe Allied Healthcare Skill Council') }}. This page confirms the number and
            nothing else &mdash; no contact details or documents are shown.</p>

        <form class="vform" method="GET" action="{{ route('membership-verify') }}" autocomplete="off">
            <label for="no" class="visually-hidden" style="position:absolute;left:-9999px">Membership number</label>
            <input id="no" type="text" name="no" value="{{ $no }}" maxlength="40"
                   placeholder="e.g. {{ org_short('GAHSC') }}-M-{{ date('Y') }}-000123">
            <button type="submit">Verify</button>
        </form>

        @if ($searched)
            <div class="res">
                @if ($m)
                    <p style="margin-bottom:14px"><span class="ok">Genuine</span></p>
                    <dl>
                        <dt>Name</dt><dd>{{ $m->name }}</dd>
                        <dt>{{ $m->type === 'membership' ? 'Category' : 'Award' }}</dt>
                        <dd>{{ $m->type === 'membership' ? ($m->category ?: 'Member') : $m->typeLabel() }}</dd>
                        <dt>Number</dt><dd>{{ $m->membership_no ?: $m->reference }}</dd>
                        <dt>Issued on</dt>
                        <dd>{{ $m->approved_at?->timezone('Asia/Kolkata')->format('d F Y') ?: '—' }}</dd>
                    </dl>
                @else
                    <p class="no">No membership or award was found for <b>{{ $no }}</b>. Please check the number
                        on the certificate. If it is correct, contact the Council office.</p>
                @endif
            </div>
        @endif
    </div>
</div>
</body>
</html>
