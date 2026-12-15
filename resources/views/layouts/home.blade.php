<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $hasCustomTheme = isset($siteSettings) && (
            $siteSettings->theme_preset !== 'midnight-gold'
            || $siteSettings->color_primary !== '#101820'
            || $siteSettings->color_accent !== '#D4A853'
        );
        $defaultTitle = isset($siteSettings) && filled($siteSettings->seo_home_title)
            ? $siteSettings->seo_home_title
            : 'DAS KAPLAMA | Endüstriyel Kaplama Teknolojileri';
        $defaultDesc = isset($siteSettings) && filled($siteSettings->seo_home_description)
            ? $siteSettings->seo_home_description
            : 'DAS KAPLAMA — Yüzeylerde Yeni Bir Standart. Endüstriyel kaplama teknolojilerinde uzmanlık, kalite ve güven.';
    @endphp
    <title>@yield('title', $defaultTitle)</title>
    <meta name="description" content="@yield('meta_description', $defaultDesc)">
    @php $customFavicon = $source['company']['favicon'] ?? null; @endphp
    @if ($customFavicon)
        <link rel="icon" type="image/png" sizes="192x192" href="{{ asset($customFavicon) }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
        <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/favicon-48.png') }}">
        <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/favicon-96.png') }}">
        <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon.png') }}">
    @endif
    <link rel="apple-touch-icon" sizes="192x192" href="{{ asset($customFavicon ?? 'images/favicon.png') }}">
    <meta property="og:image" content="{{ asset('images/das-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @if ($hasCustomTheme && ! empty($themeFontsUrl))
        <link href="{{ $themeFontsUrl }}" rel="stylesheet">
    @endif
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/editorial.css') }}">
    @if ($hasCustomTheme && ! empty($themeCssVariables))
        <style id="das-dynamic-theme">{!! $themeCssVariables !!}</style>
    @endif
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/motion.css') }}">
</head>
<body>
    @yield('content')

    <script src="{{ asset('js/home.js') }}" defer></script>
    <script src="{{ asset('js/motion.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
