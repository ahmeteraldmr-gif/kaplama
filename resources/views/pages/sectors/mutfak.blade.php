@extends('layouts.home')

@section('title', 'Mutfak Ekipmanları Kaplamaları | DAS Kaplama')
@section('meta_description', 'Endüstriyel mutfak tavaları, ızgaralar, pankek plakaları ve fırın tepsileri için aşınma dirençli yapışmaz kaplama uygulamaları — DAS Kaplama.')
@section('canonical', rtrim((string) config('app.url', url('/')), '/') . '/mutfak-ekipmanlari')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('content')
    @php
        $mutfakSector = $source['sectors'][5] ?? [];
        $mutfakImages = $source['mutfak_images'] ?? [];
        $heroVisual = $mutfakSector['image'] ?? ($mutfakImages[0]['src'] ?? '');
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
                    <span>MUTFAK EKİPMANLARI</span>
                </div>
                <h1 class="pg-title">MUTFAK EKİPMANLARI</h1>
                <p class="pg-subtitle">{{ $mutfakSector['description'] ?? '' }}</p>
            </div>
        </section>

        <section class="pg-section pg-section-light">
            <div class="container">
                <div class="dk-split" style="margin-bottom: 64px;">
                    <figure class="dk-split-media dk-reveal">
                        <div class="dk-split-frame">
                            @if (! empty($heroVisual))
                                <img src="{{ asset($heroVisual) }}" alt="Mutfak Ekipmanları Kaplama Uygulamaları" loading="lazy" decoding="async">
                            @endif
                            <span class="dk-split-badge">MUTFAK EKİPMANLARI</span>
                        </div>
                    </figure>

                    <div class="dk-split-content dk-reveal">
                        <span class="dk-split-eyebrow">06 / SEKTÖREL ÇÖZÜM</span>
                        <h2 class="dk-split-title">Endüstriyel Mutfak Ekipmanları İçin Yapışmaz Kaplama</h2>
                        <p class="dk-split-body">{{ $mutfakSector['description'] ?? '' }}</p>
                        <div class="dk-split-actions">
                            <a href="{{ route('contact.index', ['konu' => 'Mutfak Ekipmanları']) }}" class="btn btn-accent btn-sm">
                                Teklif Al <span aria-hidden="true">&rarr;</span>
                            </a>
                            <a href="{{ route('gallery.index') }}" class="btn btn-outline-dark btn-sm">
                                Fotoğraf Galerisi
                            </a>
                        </div>
                    </div>
                </div>

                @if (! empty($mutfakImages))
                    <div class="pg-photo-grid" style="grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr));">
                        @foreach ($mutfakImages as $idx => $photo)
                            <figure class="pg-photo-card" style="margin: 0;"
                                    data-lightbox-src="{{ asset($photo['src']) }}"
                                    data-lightbox-title="{{ $photo['title'] }}">
                                <img src="{{ asset($photo['src']) }}" alt="{{ $photo['title'] }}" loading="lazy" decoding="async">
                                <span class="pg-photo-badge">MUTFAK {{ sprintf('%02d', $idx + 1) }}</span>
                            </figure>
                        @endforeach
                    </div>
                @endif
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
