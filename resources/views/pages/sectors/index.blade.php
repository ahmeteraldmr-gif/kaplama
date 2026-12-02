@extends('layouts.home')

@section('title', 'Sektörler — DAS KAPLAMA | Endüstriyel Kaplama Teknolojileri')
@section('meta_description', 'Kaplamaların kullanıldığı uygulama alanları: Kimya Sanayi, Genel Endüstriyel Ekipmanlar, Evsel Ürünler, Tekstil Sanayi, Gıda Sanayi, Mutfak Ekipmanları, Ambalaj Sanayi.')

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
                    <span>Sektörler</span>
                </div>
                <h1 class="pg-title">Sektörler</h1>
                <p class="pg-subtitle">Kaplamaların kullanıldığı endüstriyel ve evsel uygulama alanları</p>
            </div>
        </section>

        <section class="pg-section pg-section-light">
            <div class="container">
                <div class="dk-split-list">
                    @foreach ($source['sectors'] as $idx => $sector)
                        <article class="dk-split {{ $idx % 2 === 1 ? 'is-reversed' : '' }} dk-reveal">
                            <figure class="dk-split-media">
                                <div class="dk-split-frame">
                                    <img src="{{ asset($sector['image']) }}" alt="{{ $sector['name'] }}" loading="lazy" decoding="async">
                                    <span class="dk-split-badge">{{ $sector['number'] }} / SEKTÖR</span>
                                </div>
                            </figure>

                            <div class="dk-split-content">
                                <span class="dk-split-eyebrow">{{ $sector['number'] }} / UYGULAMA ALANI</span>
                                <h2 class="dk-split-title">{{ $sector['name'] }}</h2>

                                @if (! empty($sector['description']))
                                    <p class="dk-split-body">{{ $sector['description'] }}</p>
                                @else
                                    <p class="dk-split-body" style="color: var(--color-text-muted); font-style: italic;">
                                        Kaynak sitede bu başlık altında ek açıklama metni bulunmamaktadır.
                                    </p>
                                @endif

                                <div class="dk-split-actions">
                                    @if (! empty($sector['slug']))
                                        <a href="{{ url('/' . $sector['slug']) }}" class="btn btn-accent btn-sm">
                                            Sayfayı İncele <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('contact.index', ['konu' => $sector['name']]) }}" class="btn btn-outline-dark btn-sm">
                                        Teklif Al
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="pg-section pg-section-gray">
            <div class="container">
                <div class="dk-section-header" style="margin-bottom: 32px;">
                    <div>
                        <span class="dk-kicker">GALERİ</span>
                        <h2 class="dk-heading-xl">EVSEL ÜRÜNLER &amp; ENDÜSTRİYEL ÜRÜNLER</h2>
                    </div>
                    <a href="{{ route('gallery.index') }}" class="btn btn-accent btn-sm">Tam Galeri &rarr;</a>
                </div>

                <div class="pg-photo-grid">
                    @foreach (array_slice($source['gallery']['endustriyel'], 0, 8) as $img)
                        <div class="pg-photo-card" data-lightbox-src="{{ asset($img) }}" data-lightbox-title="ENDÜSTRİYEL ÜRÜNLER">
                            <img src="{{ asset($img) }}" alt="Endüstriyel ürünler kaplama uygulaması" loading="lazy" decoding="async">
                            <span class="pg-photo-badge">ENDÜSTRİYEL ÜRÜNLER</span>
                        </div>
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
