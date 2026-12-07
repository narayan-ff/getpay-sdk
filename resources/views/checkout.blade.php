<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <style>body { margin: 0; } #checkout { min-height: 100vh; }</style>
    <title>{{ __('Payment') }}</title>
</head>
<body>
    @include('getpay::mount')
</body>
</html>
