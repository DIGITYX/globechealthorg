<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $label }} — not in this plan</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #f6f7fb; font-family: system-ui, -apple-system, Segoe UI, sans-serif; color: #0f172a; padding: 16px; }
        .box { max-width: 460px; background: #fff; border-radius: 16px; padding: 30px; text-align: center; box-shadow: 0 10px 30px rgba(15,23,42,.08); border-top: 6px solid {{ brand('primary', '#7A0202') }}; }
        h1 { font-size: 20px; margin: 0 0 8px; } p { color: #475569; line-height: 1.5; }
        a { display: inline-block; margin-top: 8px; padding: 9px 18px; border-radius: 8px; background: {{ brand('primary', '#7A0202') }}; color: #fff; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="box">
        <h1>{{ $label }}</h1>
        <p>This part is not included in {{ org_name('Globe Allied Healthcare Skill Council') }}'s current plan.</p>
        <p>Please ask the institute's admin to upgrade the plan.</p>
        <a href="{{ url('/') }}">Go to the home page</a>
    </div>
<x-digityx-auto />
</body>
</html>
