<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $tenant->name }} — temporarily unavailable</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #f6f7fb; font-family: system-ui, -apple-system, Segoe UI, sans-serif; color: #0f172a; padding: 16px; }
        .box { max-width: 480px; background: #fff; border-radius: 16px; padding: 32px; text-align: center; box-shadow: 0 10px 30px rgba(15,23,42,.08); border-top: 6px solid {{ $tenant->primary_color }}; }
        h1 { font-size: 22px; margin: 0 0 8px; } p { color: #475569; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="box">
        <h1>{{ $tenant->name }}</h1>
        <p>This website is temporarily unavailable.</p>
        <p><strong>{{ $reason }}</strong></p>
        @if($tenant->contact_email || $tenant->contact_phone)<p>Contact: {{ collect([$tenant->contact_phone, $tenant->contact_email])->filter()->implode(' · ') }}</p>@endif
        <p style="margin-top:20px;font-size:14px"><a href="{{ url('admin-login') }}" style="color:{{ $tenant->primary_color }}">Institute admin? Sign in to renew</a></p>
    </div>
<x-digityx-auto />
</body>
</html>
