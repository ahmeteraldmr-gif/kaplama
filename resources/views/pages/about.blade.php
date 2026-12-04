@extends('layouts.home')

@section('title', 'Hakkımızda, Tesis & Belgeler — DAS KAPLAMA | Endüstriyel Kaplama Teknolojileri')
@section('meta_description', $source['home']['about']['paragraphs'][0] ?? '')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('content')
    @php
        $about = $source['home']['about'];
        $company = $source['company'];
        $facilityPhotos = $about['facility_gallery'] ?? [];
        $docs = $source['documents'] ?? [];
        $regDoc = $docs['isletme_kayit'] ?? null;
        $migDoc = $docs['migrasyon_raporu'] ?? null;
    @endphp

    @include('home.partials.navbar')

    <main>
        <section class="pg-hero">
            <div class="container pg-hero-inner">
                <div class="pg-breadcrumb">
                    <a href="{{ route('home') }}">Ana Sayfa</a>
                    <span>/</span>
                    <span>Hakkımızda &amp; Belgeler</span>
                </div>
                <h1 class="pg-title">Hakkımızda, Tesis &amp; Belgeler</h1>
                <p class="pg-subtitle">{{ $company['legal_name'] }}</p>
            </div>
        </section>

        {{-- Bölüm 1: Kurumsal Hikaye & Tesis Kapasitesi --}}
        <section class="pg-section pg-section-light">
            <div class="container">
                <div class="dk-split">
                    <figure class="dk-split-media dk-reveal">
                        <div class="dk-split-frame">
                            <img src="{{ asset($about['image']) }}" alt="{{ $about['title'] }}" loading="lazy" decoding="async">
                            <span class="dk-split-badge">ÜRETİM TESİSİMİZ</span>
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

                        @if (! empty($about['facts']))
                            <div class="dk-split-meta-row">
                                @foreach ($about['facts'] as $fact)
                                    <div class="dk-split-meta-item">
                                        <span class="dk-split-meta-label">{{ $fact['label'] }}</span>
                                        <span class="dk-split-meta-value">{{ $fact['value'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- Bölüm 2: İşletme Kayıt Belgesi (Özel Görsel Belge Alanı) --}}
        @if ($regDoc)
            @php
                $regPage = $regDoc['pages'][0] ?? null;
            @endphp
            <section id="isletme-kayit-belgesi" class="pg-section pg-section-gray" aria-labelledby="isletme-belgesi-baslik">
                <div class="container">
                    <div class="dk-split dk-doc-split">
                        @if ($regPage)
                            <figure class="dk-split-media dk-reveal">
                                <div class="dk-doc-frame"
                                     role="button"
                                     tabindex="0"
                                     data-lightbox-src="{{ asset($regPage['src']) }}?v=300dpi"
                                     data-lightbox-title="{{ $regPage['caption'] }}"
                                     data-lightbox-mode="document"
                                     aria-label="İşletme Kayıt Belgesini büyük görüntüle">
                                    <img src="{{ asset($regPage['src']) }}?v=300dpi" alt="{{ $regDoc['title'] }}" loading="lazy" decoding="async">
                                    <span class="dk-doc-zoom-pill">Yakınlaştır &amp; Oku</span>
                                </div>
                                <figcaption class="dk-split-caption">{{ $regPage['caption'] }}</figcaption>
                            </figure>
                        @endif

                        <div class="dk-split-content dk-reveal">
                            <span class="dk-split-eyebrow">{{ $regDoc['eyebrow'] }}</span>
                            <h2 id="isletme-belgesi-baslik" class="dk-heading-xl">{{ $regDoc['title'] }}</h2>
                            <p class="dk-split-lead">{{ $regDoc['subtitle'] }}</p>
                            <p class="dk-split-body">{{ $regDoc['description'] }}</p>

                            <dl class="dk-doc-facts">
                                @foreach ($regDoc['facts'] as $fact)
                                    <div class="dk-doc-fact-row">
                                        <dt>{{ $fact['label'] }}</dt>
                                        <dd>{{ $fact['value'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>

                            <div class="dk-split-actions">
                                @if ($regPage)
                                    <button type="button"
                                            class="btn btn-accent btn-sm"
                                            data-lightbox-src="{{ asset($regPage['src']) }}?v=300dpi"
                                            data-lightbox-title="{{ $regPage['caption'] }}"
                                            data-lightbox-mode="document">
                                        Belgeyi Büyük Görüntüle
                                    </button>
                                @endif
                                @if (! empty($regDoc['pdf_path']))
                                    <a href="{{ asset($regDoc['pdf_path']) }}" download class="btn btn-outline-dark btn-sm">
                                        Orijinal PDF İndir &darr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- Bölüm 3: Bağımsız Laboratuvar Migrasyon Testi Raporu (Ayrı 4 Sayfalık Görsel Alan) --}}
        @if ($migDoc)
            @php
                $migPages = $migDoc['pages'] ?? [];
                $firstMigPage = $migPages[0] ?? null;
            @endphp
            <section id="migrasyon-testi-raporu" class="pg-section dk-section-ice" aria-labelledby="migrasyon-raporu-baslik">
                <div class="container">
                    <div class="dk-split is-reversed dk-doc-split">
                        @if (! empty($migPages))
                            <figure class="dk-split-media dk-reveal" data-doc-viewer>
                                <div class="dk-doc-frame"
                                     role="button"
                                     tabindex="0"
                                     data-doc-active-frame
                                     data-lightbox-src="{{ asset($firstMigPage['src']) }}?v=300dpi"
                                     data-lightbox-title="{{ $firstMigPage['caption'] }}"
                                     data-lightbox-mode="document"
                                     aria-label="Migrasyon Testi Raporu sayfasını büyük görüntüle">
                                    <img
                                        src="{{ asset($firstMigPage['src']) }}?v=300dpi"
                                        alt="{{ $firstMigPage['caption'] }}"
                                        data-doc-active-img
                                        loading="lazy"
                                        decoding="async"
                                    >
                                    <span class="dk-doc-zoom-pill">Yakınlaştır &amp; Oku</span>
                                </div>

                                @if (count($migPages) > 1)
                                    <div class="dk-doc-tabs" role="tablist" aria-label="Rapor Sayfaları">
                                        @foreach ($migPages as $pIdx => $page)
                                            <button
                                                type="button"
                                                class="dk-doc-tab {{ $pIdx === 0 ? 'is-active' : '' }}"
                                                role="tab"
                                                aria-selected="{{ $pIdx === 0 ? 'true' : 'false' }}"
                                                data-doc-page-src="{{ asset($page['src']) }}?v=300dpi"
                                                data-doc-page-caption="{{ $page['caption'] }}"
                                            >
                                                Sayfa {{ $pIdx + 1 }}
                                            </button>
                                        @endforeach
                                    </div>
                                @endif

                                <figcaption class="dk-split-caption" data-doc-active-caption>
                                    {{ $firstMigPage['caption'] }}
                                </figcaption>
                            </figure>
                        @endif

                        <div class="dk-split-content dk-reveal">
                            <span class="dk-split-eyebrow">{{ $migDoc['eyebrow'] }}</span>
                            <h2 id="migrasyon-raporu-baslik" class="dk-heading-xl">{{ $migDoc['title'] }}</h2>
                            <p class="dk-split-lead">{{ $migDoc['subtitle'] }}</p>
                            <p class="dk-split-body">{{ $migDoc['description'] }}</p>

                            <dl class="dk-doc-facts">
                                @foreach ($migDoc['facts'] as $fact)
                                    <div class="dk-doc-fact-row">
                                        <dt>{{ $fact['label'] }}</dt>
                                        <dd>{{ $fact['value'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>

                            @if (! empty($migDoc['results']))
                                <div class="dk-doc-results" aria-label="Migrasyon Analiz Sonuçları">
                                    <div class="dk-doc-results-head">Raporda Yer Alan Analiz Sonuçları</div>
                                    @foreach ($migDoc['results'] as $row)
                                        <div class="dk-doc-result-row">
                                            <div>
                                                <strong class="dk-doc-result-test">{{ $row['test'] }}</strong>
                                                <span class="dk-doc-result-val">{{ $row['result'] }}</span>
                                            </div>
                                            <span class="dk-doc-badge-pass">{{ $row['status'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="dk-split-actions">
                                @if ($firstMigPage)
                                    <button type="button"
                                            class="btn btn-accent btn-sm"
                                            data-doc-zoom-trigger
                                            data-lightbox-src="{{ asset($firstMigPage['src']) }}?v=300dpi"
                                            data-lightbox-title="{{ $firstMigPage['caption'] }}"
                                            data-lightbox-mode="document">
                                        Raporu Büyük Görüntüle
                                    </button>
                                @endif
                                @if (! empty($migDoc['pdf_path']))
                                    <a href="{{ asset($migDoc['pdf_path']) }}" download class="btn btn-outline-dark btn-sm">
                                        Orijinal Raporu İndir (PDF) &darr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- Bölüm 4: Uygulama Galerisi --}}
        @if (! empty($facilityPhotos))
            <section class="pg-section pg-section-light" aria-labelledby="tesis-galeri-baslik">
                <div class="container">
                    <div class="dk-section-header" style="margin-bottom: 36px;">
                        <div>
                            <span class="dk-kicker">UYGULAMA ÖRNEKLERİ</span>
                            <h2 id="tesis-galeri-baslik" class="dk-heading-xl">Kaplama Uygulamalarımızdan Seçkiler</h2>
                        </div>
                        <a href="{{ route('gallery.index') }}" class="btn btn-accent btn-sm">Tüm Galeri &rarr;</a>
                    </div>

                    <div class="pg-photo-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
                        @foreach ($facilityPhotos as $idx => $photo)
                            <figure class="pg-photo-card" style="margin: 0;"
                                    data-lightbox-src="{{ asset($photo['src']) }}"
                                    data-lightbox-title="{{ $photo['title'] }}">
                                <img src="{{ asset($photo['src']) }}" alt="{{ $photo['title'] }}" loading="lazy" decoding="async">
                                <span class="pg-photo-badge">UYGULAMA {{ sprintf('%02d', $idx + 1) }}</span>
                            </figure>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @include('home.partials.cta', ['source' => $source])
    </main>

    <div id="gallery-lightbox" class="dk-modal" role="dialog" aria-modal="true" aria-label="Belge ve Görsel Önizleme">
        <div class="dk-modal-dialog dk-doc-modal-dialog">
            <div class="dk-doc-modal-bar">
                <strong id="lightbox-title" class="dk-doc-modal-title"></strong>
                <div class="dk-doc-modal-controls">
                    <button type="button" class="dk-doc-zoom-btn" id="lightbox-zoom-out" aria-label="Uzaklaştır">&minus;</button>
                    <button type="button" class="dk-doc-zoom-btn dk-doc-zoom-level" id="lightbox-zoom-reset" aria-label="Varsayılan boyut">%100</button>
                    <button type="button" class="dk-doc-zoom-btn" id="lightbox-zoom-in" aria-label="Yakınlaştır">+</button>
                    <button id="lightbox-close" class="dk-doc-zoom-btn dk-doc-zoom-close" type="button" aria-label="Kapat">&times;</button>
                </div>
            </div>
            <div class="dk-doc-modal-viewport" id="lightbox-viewport">
                <img id="lightbox-image" src="" alt="" class="dk-doc-modal-img">
            </div>
        </div>
    </div>

    @include('home.partials.footer')
@endsection
