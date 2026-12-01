@extends('layouts.home')

@section('title', 'Kaplama Çeşitleri — DAS KAPLAMA')
@section('meta_description', $source['home']['coatings_intro'])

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
                <div class="dk-coatings-grid">
                    @foreach ($source['coatings'] as $coating)
                        <article class="dk-coating-card">
                            <div class="dk-coating-media">
                                <span class="dk-coating-code">{{ $coating['number'] }}</span>
                                @if (!empty($coating['card_image']))
                                    <img src="{{ asset($coating['card_image']) }}" alt="{{ $coating['name'] }}">
                                @else
                                    <div style="width: 100%; height: 100%; display: grid; place-items: center; background: var(--color-primary); color: var(--color-text-muted); font-family: var(--font-mono); font-size: 0.78rem; padding: 20px; text-align: center;">
                                        Kaynak sitede görsel yer almamaktadır
                                    </div>
                                @endif
                            </div>
                            <div class="dk-coating-body">
                                <h2 class="dk-coating-title">{{ $coating['list_title'] }}</h2>
                                <p class="dk-coating-desc">
                                    {{ $coating['home_summary'] ?: 'Kaynak sitede bu kaplama çeşidi için açıklama metni yer almamaktadır.' }}
                                </p>
                                <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                                    <a href="{{ route('coatings.show', $coating['slug']) }}" class="dk-coating-link">
                                        <span>Detay Sayfası</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                    <a href="{{ route('technologies.index') }}#{{ $coating['anchor'] }}" class="dk-coating-link" style="color: var(--color-light);">
                                        <span>Tüm Liste</span>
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
