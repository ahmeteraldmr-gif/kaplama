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

    $defaultSquareLogo = $baseOrigin . '/images/das-kaplama-brand-square-1200x1200.png';
    $defaultOgImage = $baseOrigin . '/images/das-kaplama-og-preview-1200x630.png';
    $hasCustomOgImage = trim($__env->yieldContent('og_image')) !== '';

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
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => $defaultSquareLogo,
                    'contentUrl' => $defaultSquareLogo,
                    'width' => 1200,
                    'height' => 1200,
                    'caption' => 'DAS Kaplama Resmi Logosu',
                ],
                'image' => [
                    [
                        '@type' => 'ImageObject',
                        'url' => $defaultOgImage,
                        'width' => 1200,
                        'height' => 630,
                    ],
                    [
                        '@type' => 'ImageObject',
                        'url' => $defaultSquareLogo,
                        'width' => 1200,
                        'height' => 1200,
                    ],
                ],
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
<meta property="og:image" content="@yield('og_image', $defaultOgImage)">
@if (! $hasCustomOgImage)
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
@endif
<meta property="og:image:alt" content="@yield('title', $defaultTitle)">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('title', $defaultTitle)">
<meta name="twitter:description" content="@yield('meta_description', $defaultDesc)">
<meta name="twitter:image" content="@yield('og_image', $defaultOgImage)">
<meta name="twitter:image:alt" content="@yield('title', $defaultTitle)">
<script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
