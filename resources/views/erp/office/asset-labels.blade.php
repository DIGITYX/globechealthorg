<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Asset labels</title>
<style>
    body { font-family: Arial, Helvetica, sans-serif; margin: 12px; }
    .grid { display: flex; flex-wrap: wrap; gap: 6px; }
    .lbl { width: 62mm; height: 30mm; border: 1px dashed #999; display: flex; align-items: center; gap: 6px; padding: 3mm; box-sizing: border-box; page-break-inside: avoid; }
    .lbl img { width: 24mm; height: 24mm; }
    .lbl .o { font-size: 8px; color: #555; } .lbl .c { font-weight: bold; font-size: 13px; } .lbl .n { font-size: 10px; }
    @media print { button { display: none; } body { margin: 0; } .lbl { border-color: #ddd; } }
</style></head>
<body>
<p><button onclick="window.print()">Print labels</button></p>
<div class="grid">
@foreach($assets as $a)
    <div class="lbl"><img src="{{ $a->qr }}" alt="QR for {{ $a->code }}"><div><div class="o">{{ config('organization.name.en') }}</div><div class="c">{{ $a->code }}</div><div class="n">{{ \Illuminate\Support\Str::limit($a->name, 40) }}</div></div></div>
@endforeach
</div>
</body></html>
