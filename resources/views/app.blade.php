<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $siteSettings['institute_name'] ?? 'Institute' }}</title>
    <meta name="description" content="{{ $siteSettings['tagline'] ?? '' }}">
    @if (!empty($siteSettings['logo']))
        <link rel="icon" href="{{ $siteSettings['logo'] }}">
        <link rel="preload" as="image" href="{{ $siteSettings['logo'] }}" fetchpriority="high">
    @endif
    @if (!empty($siteSettings['hero_bg_image']))
        <link rel="preload" as="image" href="{{ $siteSettings['hero_bg_image'] }}" fetchpriority="high">
    @endif
    <link rel="preload" as="font" type="font/woff2" href="/fonts/inter-latin.woff2" crossorigin>
    @foreach ($homeAssets as [$kind, $href])
        @if ($kind === 'modulepreload')
            <link rel="modulepreload" href="{{ $href }}">
        @else
            <link rel="preload" as="style" href="{{ $href }}">
        @endif
    @endforeach
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Settings inlined so the SPA brands itself instantly, with no
         /api/settings round trip before first paint. Data block only
         (not executed), so it is fine under script-src 'self'. --}}
    <script type="application/json" id="site-settings">@json($siteSettings)</script>
</head>
<body>
    <div id="app"></div>
</body>
</html>
