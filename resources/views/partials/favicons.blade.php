@php
    $faviconOverride = $customFavicon ?? ($source['company']['favicon'] ?? null);
@endphp
@if (! empty($faviconOverride))
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset($faviconOverride) }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset($faviconOverride) }}">
@else
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/favicon-48.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/favicon-96.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon-192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
@endif
