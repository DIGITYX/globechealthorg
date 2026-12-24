<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>{{ $m->title }}</title>
<style>
    @page { margin: 78px 52px 64px 52px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10.5pt; line-height: 1.55; color: #2b1a1a; }
    header { position: fixed; top: -60px; left: 0; right: 0; height: 44px; border-bottom: 3px solid #FBD13A; }
    header img { height: 36px; float: left; margin-right: 10px; }
    header .t { font-size: 8.5pt; color: #7A0202; font-weight: bold; }
    header .s { font-size: 8pt; color: #6c5a5a; }
    footer { position: fixed; bottom: -46px; left: 0; right: 0; height: 30px; font-size: 7.5pt; color: #8a7676; border-top: 1px solid #e6d9d9; padding-top: 5px; }
    footer .pg:after { content: "Page " counter(page); }
    .wm { position: fixed; top: 42%; left: -10%; width: 120%; text-align: center; transform: rotate(-30deg); font-size: 26pt; color: #7A0202; opacity: .06; }
    h1 { font-size: 17pt; color: #7A0202; margin: 0 0 4px; }
    .sub { color: #6c5a5a; font-size: 9.5pt; margin-bottom: 14px; }
    .lm-h { color: #7A0202; page-break-after: avoid; }
    h3.lm-h { font-size: 13pt; border-bottom: 1.5px solid #f0dede; padding-bottom: 3px; margin: 18px 0 8px; }
    h4.lm-h { font-size: 11pt; margin: 14px 0 6px; }
    p { margin: 0 0 8px; }
    ul, ol { margin: 0 0 8px; padding-left: 20px; }
    li { margin-bottom: 3px; }
    .lm-key { background: #fff8e1; border-left: 4px solid #FBD13A; padding: 7px 10px; margin: 10px 0; }
    .lm-india { background: #e8f5e9; border-left: 4px solid #2e7d32; padding: 7px 10px; margin: 10px 0; }
    .lm-india-tag { color: #2e7d32; }
    .bi { display: none; }
    table { width: 100%; border-collapse: collapse; margin: 6px 0 12px; font-size: 9pt; page-break-inside: auto; }
    tr { page-break-inside: avoid; }
    th { background: #f6e9e9; color: #5a0101; text-align: left; }
    th, td { border: 1px solid #dccaca; padding: 4px 6px; vertical-align: top; }
</style>
</head>
<body>
<header>
    <img src="{{ public_path('assets/images/logo-pdf.png') }}" alt="">
    <div class="t">Globe Allied Healthcare Skill Council</div>
    <div class="s">{{ $m->subject_title }} · Self-study notes</div>
</header>
<footer>
    <span class="pg"></span> &nbsp;·&nbsp; For the personal study of {{ $reader }} only. Do not share or sell. &nbsp;·&nbsp; {{ now()->format('d M Y') }}
</footer>
<div class="wm">{{ $reader }}</div>

<h1>{{ preg_replace('/:\s*Study Notes$/i', '', $m->title) }}</h1>
<div class="sub">{{ $m->subject_title }} · Unit {{ $m->position }} · about {{ max(5, (int) ceil($m->words / 130)) }} minutes of reading</div>
{!! \App\Support\LmsMaterials::html($m->body) !!}
</body>
</html>
