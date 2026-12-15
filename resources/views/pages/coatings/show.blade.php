@extends('layouts.home')

@php
    $coatingVisualMeta = $coating['banner_image'] ?: $coating['card_image'];
    $coatingSeoDesc = filled($coating['home_summary'] ?? null)
        ? $coating['home_summary']
        : ($coating['selector']['summary'] ?? ($coating['name'] . ' — DAS Kaplama endüstriyel yüzey kaplama teknik özellikleri ve uygulama alanları.'));
@endphp
@section('title', $coating['name'] . ' | DAS Kaplama')
@section('meta_description', $coatingSeoDesc)
@if (! empty($coatingVisualMeta))
    @section('og_image', asset($coatingVisualMeta))
@endif

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('content')
    @php
        $primaryVisual = $coating['banner_image'] ?: $coating['card_image'];
        $secondaryVisual = (! empty($coating['card_image']) && $coating['card_image'] !== $primaryVisual)
            ? $coating['card_image']
            : null;
    @endphp

    @include('home.partials.navbar')

    <main>
        <section class="pg-hero">
            <div class="container pg-hero-inner">
                <div class="pg-breadcrumb">
                    <a href="{{ route('home') }}">Ana Sayfa</a>
                    <span>/</span>
                    <a href="{{ route('coatings.index') }}">Kaplama Çeşitleri</a>
                    <span>/</span>
                    <span>{{ $coating['short_name'] }}</span>
                </div>
                <h1 class="pg-title">{{ $coating['name'] }}</h1>
                @if (! empty($coating['home_summary']))
                    <p class="pg-subtitle">{{ $coating['home_summary'] }}</p>
                @endif
            </div>
        </section>

        <section class="pg-section pg-section-light">
            <div class="container">
                <div class="dk-split">
                    <figure class="dk-split-media dk-reveal">
                        <div class="dk-split-frame">
                            @if (! empty($primaryVisual))
                                <img src="{{ asset($primaryVisual) }}" alt="{{ $coating['name'] }}" loading="lazy" decoding="async">
                            @endif
                            <span class="dk-split-badge">{{ $coating['number'] }} / {{ $coating['short_name'] }}</span>
                        </div>
                    </figure>

                    <div class="dk-split-content dk-reveal">
                        <span class="dk-split-eyebrow">{{ $coating['number'] }} / {{ $coating['list_title'] }}</span>
                        <h2 class="dk-split-title">{{ $coating['name'] }}</h2>

                        @if (! empty($coating['paragraphs']))
                            <div class="dk-split-prose">
                                @foreach ($coating['paragraphs'] as $idx => $paragraph)
                                    <p class="{{ $idx === 0 ? 'dk-split-lead' : 'dk-split-body' }}">{{ $paragraph }}</p>
                                @endforeach
                            </div>
                        @else
                            <p class="dk-split-body">{{ $coating['selector']['summary'] ?? 'Endüstriyel kullanım koşullarına göre özel formüle edilen bu kaplama türü hakkında detaylı teknik bilgi ve numune uygulaması için mühendislik ekibimizle iletişime geçebilirsiniz.' }}</p>
                        @endif

                        <div class="dk-split-actions">
                            <a href="{{ route('contact.index', ['konu' => $coating['name']]) }}" class="btn btn-accent">
                                Teklif Al <span aria-hidden="true">&rarr;</span>
                            </a>
                            <a href="{{ route('technologies.index') }}" class="btn btn-outline-dark btn-sm">
                                Tüm Kaplama Teknolojileri
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="pg-section pg-section-dark">
            <div class="container">
                <div class="dk-split {{ $secondaryVisual ? 'is-reversed' : '' }} dk-split-dark">
                    @if ($secondaryVisual)
                        <figure class="dk-split-media dk-reveal">
                            <div class="dk-split-frame">
                                <img src="{{ asset($secondaryVisual) }}" alt="{{ $coating['name'] }} uygulama detayı" loading="lazy" decoding="async">
                                <span class="dk-split-badge">UYGULAMA DETAYI</span>
                            </div>
                        </figure>
                    @endif

                    <div class="dk-split-content dk-reveal" style="{{ $secondaryVisual ? '' : 'grid-column: 1 / -1;' }}">
                        <span class="dk-split-eyebrow">TEKNİK BİLGİLER &amp; DAYANIM</span>
                        <h2 class="dk-split-title">{{ $coating['short_name'] }} Teknik Parametreleri</h2>

                        <div class="pg-info-list">
                            @foreach ($coating['specs'] as $label => $value)
                                <div style="border-bottom: 1px solid var(--color-border-dark); padding-bottom: 12px;">
                                    <span class="pg-info-label">{{ $label }}</span>
                                    <span class="pg-info-val">{{ $value }}</span>
                                </div>
                            @endforeach
                            @if (! empty($coating['temperature_resistance']))
                                <div style="border-bottom: 1px solid var(--color-border-dark); padding-bottom: 12px;">
                                    <span class="pg-info-label">Sıcaklık Dayanımı</span>
                                    <span class="pg-info-val">{{ $coating['temperature_resistance'] }}</span>
                                </div>
                            @endif
                            @if (! empty($coating['chemical_resistance']))
                                <div style="border-bottom: 1px solid var(--color-border-dark); padding-bottom: 12px;">
                                    <span class="pg-info-label">Kimyasal Dayanımı</span>
                                    <span class="pg-info-val">{{ $coating['chemical_resistance'] }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="dk-split-actions">
                            <a href="{{ route('contact.index', ['konu' => $coating['name']]) }}" class="btn btn-accent">
                                {{ $coating['short_name'] }} İçin Teklif Al <span aria-hidden="true">&rarr;</span>
                            </a>
                            <a href="{{ route('technologies.index') }}" class="btn btn-outline-light btn-sm">
                                Tüm Teknolojiler
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @include('home.partials.cta', ['source' => $source])
    </main>

    @include('home.partials.footer')
@endsection
