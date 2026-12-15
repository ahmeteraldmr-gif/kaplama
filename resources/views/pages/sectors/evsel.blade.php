@extends('layouts.home')

@section('title', 'Evsel Ekipmanlar Kaplama Çözümleri | DAS Kaplama')
@section('meta_description', 'Waffle, tost plakaları, kek kalıpları ve evsel pişirme ekipmanları için yüksek performanslı PTFE yapışmaz kaplama çözümleri — DAS Kaplama.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('content')
    @php
        $evselSector = $source['sectors'][2] ?? [];
    @endphp

    @include('home.partials.navbar')

    <main>
        <section class="pg-hero">
            <div class="container pg-hero-inner">
                <div class="pg-breadcrumb">
                    <a href="{{ route('home') }}">Ana Sayfa</a>
                    <span>/</span>
                    <a href="{{ route('sectors.index') }}">Sektörler</a>
                    <span>/</span>
                    <span>EVSEL EKİPMANLAR</span>
                </div>
                <h1 class="pg-title">EVSEL EKİPMANLAR</h1>
                <p class="pg-subtitle">{{ $evselSector['description'] ?? '' }}</p>
            </div>
        </section>

        <section class="pg-section pg-section-light">
            <div class="container">
                <div class="dk-split" style="margin-bottom: 64px;">
                    <figure class="dk-split-media dk-reveal">
                        <div class="dk-split-frame">
                            <img src="{{ asset($evselSector['image'] ?? ($source['evsel_images'][0] ?? '')) }}" alt="Evsel Ekipmanlar Kaplama Uygulamaları" loading="lazy" decoding="async">
                            <span class="dk-split-badge">EVSEL ÜRÜNLER</span>
                        </div>
                    </figure>

                    <div class="dk-split-content dk-reveal">
                        <span class="dk-split-eyebrow">03 / SEKTÖREL ÇÖZÜM</span>
                        <h2 class="dk-split-title">Evsel Ürünler İçin Dayanıklı Yüzey Kaplamaları</h2>
                        <p class="dk-split-body">{{ $evselSector['description'] ?? '' }}</p>
                        <div class="dk-split-actions">
                            <a href="{{ route('contact.index', ['konu' => 'Evsel Ürünler']) }}" class="btn btn-accent btn-sm">
                                Teklif Al <span aria-hidden="true">&rarr;</span>
                            </a>
                            <a href="{{ route('gallery.index') }}" class="btn btn-outline-dark btn-sm">
                                Tüm Galeri
                            </a>
                        </div>
                    </div>
                </div>

                <div class="pg-photo-grid">
                    @foreach ($source['evsel_images'] as $idx => $img)
                        <figure class="pg-photo-card" style="margin: 0;"
                                data-lightbox-src="{{ asset($img) }}"
                                data-lightbox-title="EVSEL EKİPMANLAR {{ $idx + 1 }}">
                            <img src="{{ asset($img) }}" alt="EVSEL EKİPMANLAR {{ $idx + 1 }}" loading="lazy" decoding="async">
                            <span class="pg-photo-badge">EVSEL EKİPMANLAR</span>
                        </figure>
                    @endforeach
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
