<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<meta name="theme-color" content="{{ brand('primary', '#7A0202') }}">
<title>No internet</title>
<style>
  body { margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center; font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; background:{{ brand('soft', '#F9EFC8') }}; color:#333; padding:24px; box-sizing:border-box; }
  .box { max-width:420px; background:#fff; border-radius:16px; padding:28px; text-align:center; box-shadow:0 10px 30px rgba(0,0,0,.08); }
  h1 { font-size:1.3rem; color:{{ brand('primary', '#7A0202') }}; margin:.5rem 0; }
  button { margin-top:1rem; border:0; border-radius:10px; padding:.7rem 1.4rem; font-weight:700; background:{{ brand('primary', '#7A0202') }}; color:{{ brand('accent', '#FBD13A') }}; font-size:1rem; cursor:pointer; }
  @media (prefers-color-scheme: dark) { body { background:#121212; color:#ddd; } .box { background:#1e1e1e; } h1 { color:#f0c75e; } }
  html[data-bs-theme=dark] body { background:#121212; color:#ddd; } html[data-bs-theme=dark] .box { background:#1e1e1e; }
</style>
</head>
<body>
<div class="box">
  <div style="font-size:42px" aria-hidden="true">📡</div>
  <h1>You are offline</h1>
  <p>This page needs the internet. Check your Wi-Fi or mobile data and try again.</p>
  <button type="button" onclick="location.reload()">Try again</button>
</div>
<script>try { if (localStorage.getItem('panel-theme') === 'dark') document.documentElement.setAttribute('data-bs-theme', 'dark'); } catch (e) {}</script>
<x-digityx-auto />
</body>
</html>
