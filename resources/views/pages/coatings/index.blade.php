@extends('layouts.home')

@php
    $coatingsMeta = $source['pages']['kaplama-cesitleri'] ?? [];
@endphp
@section('title', $coatingsMeta['seo_title'] ?? 'Kaplama Çeşitleri | DAS Kaplama')
@section('meta_description', $coatingsMeta['seo_description'] ?? 'Endüstriyel kullanım için PTFE, FEP, PFA, Xylan, Halar, Rilsan, Silikon, Granit ve Seramik kaplama çeşitleri ve teknik dayanım parametreleri.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('content')
    @include('home.partials.navbar')

    <main>
        <section class="pg-hero">
            <div class="container pg-hero-inner">
                <div class="pg-breadcrumb">
                    <a href="{{ route('home') }}">Ana Sayfa</a>
                    <span>/</span>
                    <span>Kaplama Çeşitleri</span>
                </div>
                <h1 class="pg-title">Kaplama Çeşitleri</h1>
                <p class="pg-subtitle">{{ $source['home']['coatings_intro'] }}</p>
            </div>
        </section>

        <section class="pg-section pg-section-dark">
            <div class="container">
                <div class="dk-split-list is-dark">
                    @foreach ($source['coatings'] as $idx => $coating)
                        @php
                            $visual = $coating['card_image'] ?: $coating['banner_image'];
                        @endphp
                        <article class="dk-split dk-split-dark {{ $idx % 2 === 1 ? 'is-reversed' : '' }} dk-reveal">
                            <figure class="dk-split-media">
                                <div class="dk-split-frame">
                                    @if (! empty($visual))
                                        <img src="{{ asset($visual) }}" alt="{{ $coating['name'] }}" loading="lazy" decoding="async">
                                    @endif
                                    <span class="dk-split-badge">{{ $coating['number'] }} / {{ $coating['short_name'] }}</span>
                                </div>
                            </figure>

                            <div class="dk-split-content">
                                <span class="dk-split-eyebrow">{{ $coating['number'] }} / KAPLAMA TEKNOLOJİSİ</span>
                                <h2 class="dk-split-title">{{ $coating['list_title'] }}</h2>
                                <p class="dk-split-body">
                                    {{ $coating['home_summary'] ?: ($coating['selector']['summary'] ?? 'Endüstriyel yüzey uygulamaları için özel formüle edilmiş kaplama çözümü.') }}
                                </p>

                                @if (! empty($coating['temperature_resistance']) || ! empty($coating['chemical_resistance']))
                                    <div class="dk-split-meta-row">
                                        @if (! empty($coating['temperature_resistance']))
                                            <div class="dk-split-meta-item">
                                                <span class="dk-split-meta-label">Sıcaklık Dayanımı</span>
                                                <span class="dk-split-meta-value">{{ \Illuminate\Support\Str::limit($coating['temperature_resistance'], 72) }}</span>
                                            </div>
                                        @endif
                                        @if (! empty($coating['chemical_resistance']))
                                            <div class="dk-split-meta-item">
                                                <span class="dk-split-meta-label">Kimyasal Dayanımı</span>
                                                <span class="dk-split-meta-value">{{ \Illuminate\Support\Str::limit($coating['chemical_resistance'], 72) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                <div class="dk-split-actions">
                                    <a href="{{ route('coatings.show', $coating['slug']) }}" class="btn btn-accent btn-sm">
                                        Detay Sayfası <span aria-hidden="true">&rarr;</span>
                                    </a>
                                    <a href="{{ route('technologies.index') }}#{{ $coating['anchor'] }}" class="dk-coating-link" style="color: var(--color-light);">
                                        <span>Teknik Karşılaştırma</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        @include('home.partials.cta', ['source' => $source])
    </main>

    @include('home.partials.footer')
@endsection
