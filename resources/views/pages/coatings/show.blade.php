@extends('layouts.home')

@section('title', $coating['name'] . ' — DAS KAPLAMA')
@section('meta_description', $coating['home_summary'] ?? $coating['name'])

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
                    <a href="{{ route('coatings.index') }}">Kaplama Çeşitleri</a>
                    <span>/</span>
                    <span>{{ $coating['short_name'] }}</span>
                </div>
                <h1 class="pg-title">{{ $coating['name'] }}</h1>
            </div>
        </section>

        <section class="pg-section pg-section-light">
            <div class="container">
                <div class="pg-two-col">
                    <div class="pg-card">
                        @if (!empty($coating['banner_image']))
                            <img src="{{ asset($coating['banner_image']) }}" alt="{{ $coating['name'] }}" style="width: 100%; border-radius: var(--radius-sm); margin-bottom: 24px; max-height: 360px; object-fit: cover;">
                        @endif

                        <span class="dk-kicker">{{ $coating['number'] }} / {{ $coating['list_title'] }}</span>
                        <h2 style="font-size: 1.65rem; margin-bottom: 18px;">{{ $coating['name'] }}</h2>

                        @if (!empty($coating['paragraphs']))
                            <div class="pg-prose">
                                @foreach ($coating['paragraphs'] as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                        @else
                            <p style="color: var(--color-text-muted); margin: 0;">Kaynak sitede bu kaplama türü için detay metni yer almamaktadır.</p>
                        @endif
                    </div>

                    <aside style="display: grid; gap: 22px;">
                        @if (!empty($coating['card_image']) && $coating['card_image'] !== $coating['banner_image'])
                            <div class="pg-card" style="padding: 16px;">
                                <img src="{{ asset($coating['card_image']) }}" alt="{{ $coating['name'] }}" style="width: 100%; border-radius: var(--radius-sm);">
                            </div>
                        @endif

                        <div class="pg-card-dark">
                            <span class="dk-kicker">TEKNİK BİLGİLER</span>
                            <div class="pg-info-list">
                                @foreach ($coating['specs'] as $label => $value)
                                    <div style="border-bottom: 1px dashed var(--color-border-dark); padding-bottom: 10px;">
                                        <span class="pg-info-label">{{ $label }}</span>
                                        <span class="pg-info-val">{{ $value }}</span>
                                    </div>
                                @endforeach
                                @if (!empty($coating['temperature_resistance']))
                                    <div style="border-bottom: 1px dashed var(--color-border-dark); padding-bottom: 10px;">
                                        <span class="pg-info-label">Sıcaklık Dayanımı</span>
                                        <span class="pg-info-val">{{ $coating['temperature_resistance'] }}</span>
                                    </div>
                                @endif
                                @if (!empty($coating['chemical_resistance']))
                                    <div style="border-bottom: 1px dashed var(--color-border-dark); padding-bottom: 10px;">
                                        <span class="pg-info-label">Kimyasal Dayanımı</span>
                                        <span class="pg-info-val">{{ $coating['chemical_resistance'] }}</span>
                                    </div>
                                @endif
                            </div>

                            <div style="margin-top: 24px; display: grid; gap: 10px;">
                                <a href="{{ route('contact.index', ['konu' => $coating['name']]) }}" class="btn btn-accent">Teklif Al</a>
                                <a href="{{ route('technologies.index') }}" class="btn btn-outline-light">Tüm Kaplama Teknolojileri</a>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        @include('home.partials.cta', ['source' => $source])
    </main>

    @include('home.partials.footer')
@endsection
