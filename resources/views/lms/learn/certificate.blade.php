<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Certificate — {{ $meta['course_title'] ?? $course['title'] }}</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800&family=Great+Vibes&display=swap" rel="stylesheet">
<style>
    @page { size: A4 landscape; margin: 0; }
    * { box-sizing: border-box; }
    body { margin: 0; background: #e9e2cf; font-family: Montserrat, Arial, sans-serif; color: #2b1a1a; }
    .bar { display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; padding: 14px; }
    .bar a, .bar button { border: 0; border-radius: 30px; padding: 9px 18px; font: 700 14px Montserrat, sans-serif; cursor: pointer; text-decoration: none; }
    .bar .p { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; } .bar .s { background: #fff; color: {{ brand('primary', '#7a0202') }}; border: 1.5px solid {{ brand('primary', '#7a0202') }}; }
    .stage { padding: 0 12px 24px; overflow-x: auto; }
    .cert { width: 1123px; height: 794px; margin: 0 auto; background: #fffdf5; position: relative; padding: 26px; box-shadow: 0 16px 40px rgba(0,0,0,.18); }
    .frame { position: absolute; inset: 22px; border: 6px solid {{ brand('primary', '#7a0202') }}; outline: 2px solid #d4a72c; outline-offset: -14px; }
    .inner { position: relative; height: 100%; padding: 46px 70px; display: flex; flex-direction: column; align-items: center; text-align: center; }
    .logo { width: 92px; height: 92px; }
    .org { font-weight: 800; color: {{ brand('primary', '#7a0202') }}; font-size: 24px; letter-spacing: .5px; margin-top: 6px; }
    .org-alt { font-size: 14px; color: #5b4a3a; font-weight: 600; }
    .title { margin-top: 22px; font-weight: 800; font-size: 34px; letter-spacing: 4px; color: #b8860b; text-transform: uppercase; }
    .sub { font-size: 15px; color: #5b4a3a; margin-top: 4px; }
    .name { font-family: 'Great Vibes', cursive; font-size: 58px; color: {{ brand('primary', '#7a0202') }}; margin: 14px 0 2px; line-height: 1.1; }
    .line { width: 460px; height: 2px; background: linear-gradient(90deg, transparent, #d4a72c, transparent); }
    .body { font-size: 16px; line-height: 1.7; max-width: 760px; margin-top: 14px; }
    .body strong { color: {{ brand('primary', '#7a0202') }}; }
    .foot { margin-top: auto; width: 100%; display: flex; justify-content: space-between; align-items: flex-end; }
    .meta { text-align: left; font-size: 13px; line-height: 1.7; }
    .qr { text-align: center; font-size: 11px; color: #5b4a3a; }
    .qr img { width: 104px; height: 104px; display: block; margin: 0 auto 4px; }
    .seal { text-align: right; font-size: 13px; }
    .seal .sig { font-family: 'Great Vibes', cursive; font-size: 30px; color: #2b1a1a; border-bottom: 1.5px solid #2b1a1a; padding: 0 18px; }
    @media print { body { background: #fff; } .bar { display: none; } .stage { padding: 0; } .cert { box-shadow: none; margin: 0; } }
</style>
</head>
<body>
<div class="bar">
    <button type="button" class="p" onclick="window.print()">Print / Save as PDF</button>
    <a class="s" href="{{ route('learn-course', $course['id']) }}">Back to the course</a>
</div>
<div class="stage">
    <div class="cert" role="img" aria-label="Certificate of completion">
        <div class="frame"></div>
        <div class="inner">
            <img class="logo" src="{{ brand_asset('assets/images/logo.png') }}" alt="">
            <div class="org">{{ config('organization.name.en') }}</div>
            <div class="org-alt">{{ config('organization.name.hi') }} · {{ config('organization.name.bn') }}</div>
            <div class="title">Certificate of Completion</div>
            <div class="sub">This is to certify that</div>
            <div class="name">{{ $meta['student_name'] ?? '' }}</div>
            <div class="line"></div>
            <p class="body">Enrollment No. <strong>{{ $doc->enrollment_no }}</strong>, a student of <strong>{{ $meta['course_name'] ?? '' }}</strong>, has successfully completed all {{ $meta['lessons'] ?? '' }} lessons of the online learning course <strong>{{ $meta['course_title'] ?? '' }}</strong> on the council's learning platform.</p>
            <div class="foot">
                <div class="meta">
                    <div><strong>Completed on:</strong> {{ !empty($meta['completed_on']) ? \Illuminate\Support\Carbon::parse($meta['completed_on'])->format('d M Y') : '—' }}</div>
                    <div><strong>Certificate ID:</strong> {{ $doc->barcode_value }}</div>
                    <div><strong>Issued:</strong> {{ optional($doc->issued_at)->format('d M Y') }}</div>
                </div>
                <div class="qr"><img src="data:image/png;base64,{{ $qr }}" alt="QR code to verify this certificate">Scan to verify</div>
                <div class="seal"><div class="sig">{{ org_short('GAHSC') }}</div><div>Learning Platform</div></div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
