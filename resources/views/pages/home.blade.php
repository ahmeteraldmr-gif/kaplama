@extends('layouts.home')

@php
    $homePageMeta = $source['pages']['home'] ?? [];
    $resolvedTitle = filled($siteSettings?->seo_home_title)
        ? $siteSettings->seo_home_title
        : ($homePageMeta['seo_title'] ?? 'DAS Kaplama | Endüstriyel Kaplama Çözümleri');
    $resolvedDesc = filled($siteSettings?->seo_home_description)
        ? $siteSettings->seo_home_description
        : ($homePageMeta['seo_description'] ?? 'DAS Kaplama — PTFE, PFA, FEP, Halar, Rilsan ve endüstriyel yapışmaz kaplama teknolojilerinde güvenilir yüzey çözümleri.');

    $partialMap = [
        'hero' => 'home.partials.hero',
        'corporate' => 'home.partials.corporate',
        'coatings' => 'home.partials.coatings',
        'sectors' => 'home.partials.sectors',
        'video_showcase' => 'home.partials.video-showcase',
        'approach' => 'home.partials.approach',
        'gallery' => 'home.partials.gallery',
        'cta' => 'home.partials.cta',
    ];

    $orderedKeys = ! empty($source['homepage_sections'])
        ? collect($source['homepage_sections'])
            ->filter(fn (array $s): bool => (bool) ($s['is_visible'] ?? true))
            ->sortBy('sort_order')
            ->keys()
            ->all()
        : array_keys($partialMap);
@endphp

@section('title', $resolvedTitle)
@section('meta_description', $resolvedDesc)

@section('content')
    @include('home.partials.navbar')

    <main>
        @foreach ($orderedKeys as $sectionKey)
            @if (isset($partialMap[$sectionKey]))
                @include($partialMap[$sectionKey], ['source' => $source, 'isHome' => $sectionKey === 'approach'])
            @endif
        @endforeach
    </main>

    @include('home.partials.footer')
@endsection
