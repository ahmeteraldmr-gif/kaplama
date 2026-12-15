@extends('layouts.home')

@php
    $galleryMeta = $source['pages']['galeri'] ?? [];
@endphp
@section('title', $galleryMeta['seo_title'] ?? 'Fotoğraf ve Video Galerisi | DAS Kaplama')
@section('meta_description', $galleryMeta['seo_description'] ?? 'DAS Kaplama gıda ve endüstriyel yüzey kaplama uygulama fotoğrafları ile otomatik kaplama hattı üretim videoları.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('content')
    @php
        $gida = $source['gallery']['gida'];
        $endustriyel = $source['gallery']['endustriyel'];
    @endphp

    @include('home.partials.navbar')

    <main>
        <section class="pg-hero">
            <div class="container pg-hero-inner">
                <div class="pg-breadcrumb">
                    <a href="{{ route('home') }}">Ana Sayfa</a>
                    <span>/</span>
                    <span>Galeri</span>
                </div>
                <h1 class="pg-title">FOTOĞRAF GALERİSİ</h1>
                <p class="pg-subtitle">GIDA ({{ count($gida) }}) ve ENDÜSTRİYEL ({{ count($endustriyel) }}) uygulama fotoğrafları.</p>
            </div>
        </section>

        <section class="pg-section pg-section-gray">
            <div class="container">
                <div class="pg-filter-bar" data-gallery-filter>
                    <div class="pg-filter-pills">
                        <button type="button" class="pg-filter-btn is-active" data-gal-cat="all">Tümü ({{ count($gida) + count($endustriyel) }})</button>
                        <button type="button" class="pg-filter-btn" data-gal-cat="gida">GIDA ({{ count($gida) }})</button>
                        <button type="button" class="pg-filter-btn" data-gal-cat="endustriyel">ENDÜSTRİYEL ({{ count($endustriyel) }})</button>
                    </div>
                </div>

                <div class="pg-photo-grid">
                    @foreach ($gida as $idx => $img)
                        <figure class="pg-photo-card" style="margin: 0;"
                                data-gal-item="gida"
                                data-lightbox-src="{{ asset($img) }}"
                                data-lightbox-title="GIDA — Fotoğraf {{ $idx + 1 }}">
                            <img src="{{ asset($img) }}" alt="GIDA {{ $idx + 1 }}" loading="lazy">
                            <span class="pg-photo-badge">GIDA</span>
                        </figure>
                    @endforeach

                    @foreach ($endustriyel as $idx => $img)
                        <figure class="pg-photo-card" style="margin: 0;"
                                data-gal-item="endustriyel"
                                data-lightbox-src="{{ asset($img) }}"
                                data-lightbox-title="ENDÜSTRİYEL — Fotoğraf {{ $idx + 1 }}">
                            <img src="{{ asset($img) }}" alt="ENDÜSTRİYEL {{ $idx + 1 }}" loading="lazy">
                            <span class="pg-photo-badge">ENDÜSTRİYEL</span>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="pg-section pg-section-light" aria-labelledby="galeri-videolar-baslik">
            <div class="container">
                <div class="dk-section-header" style="margin-bottom: 32px;">
                    <div>
                        <span class="dk-kicker">ÜRETİM HATTINDAN VİDEOLAR</span>
                        <h2 id="galeri-videolar-baslik" class="dk-heading-xl">Otomatik Kaplama Hattı Uygulama Videoları</h2>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: 28px;">
                    <figure style="margin: 0;">
                        <div class="dk-split-frame" style="aspect-ratio: 4 / 3; background: var(--color-primary);">
                            <video
                                src="{{ asset('videos/hero-kaplama-hatti.mp4') }}"
                                poster="{{ asset('images/hero-industrial.jpg') }}"
                                muted
                                loop
                                playsinline
                                controls
                                preload="metadata"
                                style="width: 100%; height: 100%; object-fit: cover; display: block;"
                            ></video>
                        </div>
                        <figcaption class="dk-split-caption" style="color: var(--color-text-body); font-weight: 600;">
                            Video 01 — Otomatik Konveyör &amp; Izgara/Tepsi Kaplama Hattı
                        </figcaption>
                    </figure>

                    <figure style="margin: 0;">
                        <div class="dk-split-frame" style="aspect-ratio: 4 / 3; background: var(--color-primary);">
                            <video
                                src="{{ asset('videos/uretim-tava-kaplama.mp4') }}"
                                poster="{{ asset('images/corporate-process.jpg') }}"
                                muted
                                loop
                                playsinline
                                controls
                                preload="metadata"
                                style="width: 100%; height: 100%; object-fit: cover; display: block;"
                            ></video>
                        </div>
                        <figcaption class="dk-split-caption" style="color: var(--color-text-body); font-weight: 600;">
                            Video 02 — Döner Tabla Tava Püskürtme &amp; Kaplama Uygulaması
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        @include('home.partials.cta', ['source' => $source])
    </main>

    <div id="gallery-lightbox" class="dk-modal" role="dialog" aria-modal="true" aria-label="Görsel Önizleme">
        <div class="dk-modal-dialog" style="max-width: 920px;">
            <button id="lightbox-close" class="dk-modal-close" type="button" aria-label="Kapat">&times;</button>
            <img id="lightbox-image" src="" alt="" style="width: 100%; max-height: 78vh; object-fit: contain; background: #000;">
            <div style="padding: 16px 22px;"><strong id="lightbox-title" style="color: var(--color-white);"></strong></div>
        </div>
    </div>

    @include('home.partials.footer')
@endsection
