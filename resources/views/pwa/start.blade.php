<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<meta name="theme-color" content="{{ brand('primary', '#7A0202') }}">
<link rel="manifest" href="{{ route('pwa-manifest') }}">
<title>{{ brand_tenant()?->short_name ?: config('organization.short', 'GAHSC') }} Panel — sign in</title>
<style>
  body { margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center; font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; background:{{ brand('soft', '#F9EFC8') }}; padding:20px; box-sizing:border-box; }
  .box { width:100%; max-width:380px; background:#fff; border-radius:18px; padding:26px; text-align:center; box-shadow:0 10px 30px rgba(0,0,0,.08); }
  img { width:84px; height:auto; }
  h1 { font-size:1.2rem; color:{{ brand('primary', '#7A0202') }}; margin:.6rem 0 1.2rem; }
  a { display:block; margin:.55rem 0; padding:.85rem; border-radius:12px; text-decoration:none; font-weight:700; background:{{ brand('primary', '#7A0202') }}; color:{{ brand('accent', '#FBD13A') }}; }
  a.alt { background:#fff; color:{{ brand('primary', '#7A0202') }}; border:2px solid {{ brand('primary', '#7A0202') }}; }
  @media (prefers-color-scheme: dark) { body { background:#121212; } .box { background:#1e1e1e; } h1 { color:#f0c75e; } a.alt { background:#1e1e1e; color:#f0c75e; border-color:#f0c75e; } }
</style>
</head>
<body>
<div class="box">
  <img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="">
  <h1>Sign in to your panel</h1>
  <a href="{{ route('Adminlogin') }}">Admin</a>
  <a class="alt" href="{{ route('Centerlogin') }}">Study centre / institute</a>
  <a class="alt" href="{{ route('Employeelogin') }}">Staff / teacher</a>
</div>
<x-digityx-auto />
</body>
</html>
