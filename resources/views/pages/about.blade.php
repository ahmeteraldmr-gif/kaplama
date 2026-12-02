@extends('layouts.home')

@section('title', 'Hakkımızda & Tesis — DAS KAPLAMA | Endüstriyel Kaplama Teknolojileri')
@section('meta_description', $source['home']['about']['paragraphs'][0] ?? '')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('content')
    @php
        $about = $source['home']['about'];
        $company = $source['company'];
        $facilityPhotos = $about['facility_gallery'] ?? [];
        $secondaryFacilityImage = $facilityPhotos[1]['src'] ?? $about['image'];
        $secondaryFacilityTitle = $facilityPhotos[1]['title'] ?? $company['legal_name'];
    @endphp

    @include('home.partials.navbar')

    <main>
        <section class="pg-hero">
            <div class="container pg-hero-inner">
                <div class="pg-breadcrumb">
                    <a href="{{ route('home') }}">Ana Sayfa</a>
                    <span>/</span>
                    <span>Hakkımızda</span>
                </div>
                <h1 class="pg-title">Hakkımızda &amp; Tesis</h1>
                <p class="pg-subtitle">{{ $company['legal_name'] }}</p>
            </div>
        </section>

        {{-- Bölüm 1: Kurumsal Hikaye — Görsel Solda, Metin Sağda --}}
        <section class="pg-section pg-section-light">
            <div class="container">
                <div class="dk-split">
                    <figure class="dk-split-media dk-reveal">
                        <div class="dk-split-frame">
                            <img src="{{ asset($about['image']) }}" alt="{{ $about['title'] }}" loading="lazy" decoding="async">
                            <span class="dk-split-badge">ÜRETİM ATÖLYESİ</span>
                        </div>
                        <figcaption class="dk-split-caption">
                            {{ $company['legal_name'] }} — {{ $company['address'] }}
                        </figcaption>
                    </figure>

                    <div class="dk-split-content dk-reveal">
                        <span class="dk-split-eyebrow">{{ $company['legal_name'] }}</span>
                        <h2 class="dk-heading-xl">{{ $about['title'] }}</h2>
                        <div class="dk-split-prose">
                            @foreach ($about['paragraphs'] as $idx => $p)
                                <p class="{{ $idx === 0 ? 'dk-split-lead' : 'dk-split-body' }}">{{ $p }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Bölüm 2: Tesis & Sertifika — Metin Solda, Görsel Sağda (Dönüşümlü) --}}
        <section class="pg-section pg-section-dark">
            <div class="container">
                <div class="dk-split is-reversed dk-split-dark">
                    <figure class="dk-split-media dk-reveal">
                        <div class="dk-split-frame">
                            <img src="{{ asset($secondaryFacilityImage) }}" alt="{{ $secondaryFacilityTitle }}" loading="lazy" decoding="async">
                            <span class="dk-split-badge">KALİTE &amp; STANDART</span>
                        </div>
                        <figcaption class="dk-split-caption">
                            {{ $secondaryFacilityTitle }}
                        </figcaption>
                    </figure>

                    <div class="dk-split-content dk-reveal">
                        <span class="dk-split-eyebrow">TESİS VE SERTİFİKA BİLGİLERİ</span>
                        <h2 class="dk-split-title">Gıda Temasına Uygun &amp; Belgeli Üretim Altyapısı</h2>

                        <div class="dk-corporate-metrics" style="border-top-color: var(--color-border-dark); margin: 4px 0;">
                            @foreach ($about['facts'] as $fact)
                                <div class="dk-metric-row" style="border-bottom-color: var(--color-border-dark);">
                                    <span class="dk-metric-label">{{ $fact['label'] }}</span>
                                    <span class="dk-metric-value" style="color: var(--color-white); text-align: right;">{{ $fact['value'] }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="dk-split-actions">
                            <a href="{{ asset($company['certificate_pdf']) }}" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-sm">
                                İşletme Kayıt Belgesini İncele (PDF) &rarr;
                            </a>
                            <a href="{{ route('contact.index') }}" class="btn btn-outline-light btn-sm">
                                İletişime Geç
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Bölüm 3: Tesis & Üretim Atölyesi Galerisi --}}
        @if (! empty($facilityPhotos))
            <section class="pg-section pg-section-gray" aria-labelledby="tesis-galeri-baslik">
                <div class="container">
                    <div class="dk-section-header" style="margin-bottom: 36px;">
                        <div>
                            <span class="dk-kicker">TESİS &amp; ÜRETİM ATÖLYEMİZ</span>
                            <h2 id="tesis-galeri-baslik" class="dk-heading-xl">Tesisimizden Gerçek Uygulama Kareleri</h2>
                        </div>
                        <a href="{{ route('gallery.index') }}" class="btn btn-accent btn-sm">Tüm Galeri &rarr;</a>
                    </div>

                    <div class="pg-photo-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
                        @foreach ($facilityPhotos as $idx => $photo)
                            <figure class="pg-photo-card" style="margin: 0;"
                                    data-lightbox-src="{{ asset($photo['src']) }}"
                                    data-lightbox-title="{{ $photo['title'] }}">
                                <img src="{{ asset($photo['src']) }}" alt="{{ $photo['title'] }}" loading="lazy" decoding="async">
                                <span class="pg-photo-badge">TESİS {{ sprintf('%02d', $idx + 1) }}</span>
                            </figure>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @include('home.partials.cta', ['source' => $source])
    </main>

    <div id="gallery-lightbox" class="dk-modal" role="dialog" aria-modal="true" aria-label="Tesis Görsel Önizleme">
        <div class="dk-modal-dialog" style="max-width: 920px;">
            <button id="lightbox-close" class="dk-modal-close" type="button" aria-label="Kapat">&times;</button>
            <img id="lightbox-image" src="" alt="" style="width: 100%; max-height: 78vh; object-fit: contain; background: #000;">
            <div style="padding: 16px 22px;"><strong id="lightbox-title" style="color: var(--color-white);"></strong></div>
        </div>
    </div>

    @include('home.partials.footer')
@endsection
