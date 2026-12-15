@php
    $seoSiteName = $siteName ?? 'DAS Kaplama';
    $homeUrl = rtrim(url('/'), '/') . '/';
    $websiteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $seoSiteName,
        'alternateName' => ['DAS KAPLAMA', 'DAS Endüstriyel Kaplama'],
        'url' => $homeUrl,
    ];
@endphp
<title>@yield('title', $defaultTitle)</title>
<meta name="description" content="@yield('meta_description', $defaultDesc)">
<link rel="canonical" href="@yield('canonical', url()->current())">
@include('partials.favicons', ['customFavicon' => $customFavicon ?? null])
<meta property="og:locale" content="tr_TR">
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:site_name" content="{{ $seoSiteName }}">
<meta property="og:title" content="@yield('title', $defaultTitle)">
<meta property="og:description" content="@yield('meta_description', $defaultDesc)">
<meta property="og:url" content="@yield('canonical', url()->current())">
<meta property="og:image" content="@yield('og_image', asset('images/das-logo.png'))">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('title', $defaultTitle)">
<meta name="twitter:description" content="@yield('meta_description', $defaultDesc)">
<meta name="twitter:image" content="@yield('og_image', asset('images/das-logo.png'))">
<script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
