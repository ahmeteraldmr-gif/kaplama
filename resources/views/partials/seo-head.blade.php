@php
    $seoSiteName = $siteName ?? 'DAS Kaplama';
    $baseOrigin = rtrim((string) config('app.url'), '/');
    if ($baseOrigin === '') {
        $baseOrigin = rtrim(url('/'), '/');
    }
    $homeUrl = $baseOrigin . '/';
    $pathOnly = '/' . ltrim(request()->path(), '/');
    $canonicalDefault = ($pathOnly === '//' || $pathOnly === '/')
        ? $homeUrl
        : $baseOrigin . $pathOnly;
    $defaultSearchLogo = asset('images/das-search-logo.png') . '?v=20261217';

    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                'name' => $seoSiteName,
                'alternateName' => ['DAS KAPLAMA', 'DAS Endüstriyel Kaplama'],
                'url' => $homeUrl,
            ],
            [
                '@type' => 'Organization',
                'name' => $seoSiteName,
                'url' => $homeUrl,
                'logo' => $defaultSearchLogo,
            ],
        ],
    ];
@endphp
<title>@yield('title', $defaultTitle)</title>
<meta name="description" content="@yield('meta_description', $defaultDesc)">
<link rel="canonical" href="@yield('canonical', $canonicalDefault)">
@include('partials.favicons', ['customFavicon' => $customFavicon ?? null])
<meta property="og:locale" content="tr_TR">
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:site_name" content="{{ $seoSiteName }}">
<meta property="og:title" content="@yield('title', $defaultTitle)">
<meta property="og:description" content="@yield('meta_description', $defaultDesc)">
<meta property="og:url" content="@yield('canonical', $canonicalDefault)">
<meta property="og:image" content="@yield('og_image', $defaultSearchLogo)">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('title', $defaultTitle)">
<meta name="twitter:description" content="@yield('meta_description', $defaultDesc)">
<meta name="twitter:image" content="@yield('og_image', $defaultSearchLogo)">
<script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
