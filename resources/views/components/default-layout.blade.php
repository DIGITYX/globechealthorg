@props(['subheading' => ''])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="Csrf-token" content="{{ csrf_token() }}">
    <title>@if($subheading){{ $subheading }} -@endif {{ config('app.name') }}</title>
</head>
<body>
    
</body>
</html>