@php
    $faviconOverride = $customFavicon ?? ($source['company']['favicon'] ?? null);
    $iconVer = '20261215';
@endphp
@if (! empty($faviconOverride))
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset($faviconOverride) }}?v={{ $iconVer }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset($faviconOverride) }}?v={{ $iconVer }}">
@else
    <link rel="icon" href="{{ asset('favicon.ico') }}?v={{ $iconVer }}" sizes="any">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/favicon-48.png') }}?v={{ $iconVer }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/favicon-96.png') }}?v={{ $iconVer }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon-192.png') }}?v={{ $iconVer }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v={{ $iconVer }}">
@endif
