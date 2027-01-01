<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document Verification</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;margin:0;background:#f4f6f8;color:#1c2733}
        .wrap{max-width:560px;margin:0 auto;padding:48px 20px}
        .card{background:#fff;border-radius:10px;box-shadow:0 1px 4px rgba(0,0,0,.08);padding:28px}
        input{width:100%;padding:12px;box-sizing:border-box;border:1px solid #cdd5dd;border-radius:6px;font-size:15px}
        button{margin-top:14px;padding:12px 22px;border:0;border-radius:6px;background:#1a49a3;color:#fff;font-weight:600;cursor:pointer}
        .muted{color:#7a8794;font-size:13px;margin-top:14px}
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <h2>Document Verification</h2>
        <p class="muted">Enter the Authentication No. printed on the document, or scan its barcode.</p>
        <form method="get" action="{{ route('verify-landing') }}">
            <input name="auth_no" placeholder="e.g. GNTR26A7K2T8" autofocus autocomplete="off" maxlength="12">
            <button type="submit">Verify Document</button>
        </form>
    </div>
</div>
<x-digityx-auto />
    <x-copy-guard />
</body>
</html>
