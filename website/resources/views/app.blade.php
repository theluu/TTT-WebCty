<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="dark light">
    <meta name="theme-color" content="#0A1A3A">
    <link rel="icon" type="image/png" href="/images/favicon.png">
    @php($locale = app()->getLocale())
    @vite(array_filter([
        'resources/js/app.js',
        "resources/js/pages/{$page['component']}.vue",
        in_array($locale, ['ja', 'ko']) ? "resources/css/fonts-{$locale}.css" : null,
    ]))
    @if (! empty($page['props']['seo']['jsonld']))
        <script type="application/ld+json">{!! json_encode($page['props']['seo']['jsonld'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endif
    @inertiaHead
</head>
<body>
    @inertia
</body>
</html>
