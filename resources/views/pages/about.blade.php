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
        $mission = $source['about_mission'] ?? null;
        $vision = $source['about_vision'] ?? null;
        $corpSections = $source['corporate_sections'] ?? [];
        $orderedKeys = ! empty($corpSections)
            ? array_keys($corpSections)
            : ['about', 'mission', 'vision', 'values', 'approach', 'documents'];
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

        @foreach ($orderedKeys as $secKey)
            @php
                $sec = $corpSections[$secKey] ?? null;
            @endphp

            {{-- 1. HAKKIMIZDA (Kurumsal Hikaye & Tesis Kapasitesi) --}}
            @if ($secKey === 'about' && ($sec === null || ! empty($sec['is_visible'])))
                @php
                    $aboutEyebrow = $sec['eyebrow'] ?? $company['legal_name'];
                    $aboutTitle = $sec['title'] ?? $about['title'];
                    $aboutParagraphs = ! empty($sec['paragraphs']) ? $sec['paragraphs'] : ($about['paragraphs'] ?? []);
                    $aboutImage = $sec['image'] ?? ($about['image'] ?? null);
                    $aboutFacts = ! empty($sec['items']) ? $sec['items'] : ($about['facts'] ?? []);
                @endphp
                <section id="hakkimizda-kurumsal" class="pg-section pg-section-light">
                    <div class="container">
                        <div class="dk-split">
                            @if ($aboutImage)
                                <figure class="dk-split-media dk-reveal">
                                    <div class="dk-split-frame">
                                        <img src="{{ asset($aboutImage) }}" alt="{{ $aboutTitle }}" loading="lazy" decoding="async">
                                        <span class="dk-split-badge">ÜRETİM TESİSİMİZ</span>
                                    </div>
                                    <figcaption class="dk-split-caption">
                                        {{ $company['legal_name'] }} — {{ $company['address'] }}
                                    </figcaption>
                                </figure>
                            @endif

                            <div class="dk-split-content dk-reveal">
                                <span class="dk-split-eyebrow">{{ $aboutEyebrow }}</span>
                                <h2 class="dk-heading-xl">{{ $aboutTitle }}</h2>
                                <div class="dk-split-prose">
                                    @foreach ($aboutParagraphs as $idx => $p)
                                        <p class="{{ $idx === 0 ? 'dk-split-lead' : 'dk-split-body' }}">{{ $p }}</p>
                                    @endforeach
                                </div>

                                @if (! empty($aboutFacts))
                                    <div class="dk-split-meta-row">
                                        @foreach ($aboutFacts as $fact)
                                            <div class="dk-split-meta-item">
                                                <span class="dk-split-meta-label">{{ $fact['label'] ?? ($fact['title'] ?? '') }}</span>
                                                <span class="dk-split-meta-value">{{ $fact['value'] ?? ($fact['description'] ?? '') }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- 2. MİSYONUMUZ (Bağımsız Bölüm) --}}
            @if ($secKey === 'mission' && ! empty($mission['is_visible']))
                <section id="misyonumuz" class="pg-section dk-section-ice dk-mission-section" aria-labelledby="misyonumuz-baslik">
                    <div class="container">
                        <div class="dk-split is-reversed dk-mv-split {{ empty($mission['image']) ? 'is-text-only' : '' }}">
                            @if (! empty($mission['image']))
                                <figure class="dk-split-media dk-reveal">
                                    <div class="dk-split-frame dk-mv-frame-mission">
                                        <img src="{{ asset($mission['image']) }}" alt="{{ $mission['title'] }}" loading="lazy" decoding="async">
                                        <span class="dk-split-badge">MİSYONUMUZ</span>
                                    </div>
                                </figure>
                            @endif

                            <div class="dk-split-content dk-reveal dk-mv-card dk-mv-card-mission">
                                <span class="dk-split-eyebrow">{{ $sec['eyebrow'] ?? 'KURUMSAL MİSYON' }}</span>
                                <h2 id="misyonumuz-baslik" class="dk-heading-xl">{{ $mission['title'] }}</h2>
                                @if (! empty($sec['subtitle']))
                                    <p class="dk-mv-subtitle">{{ $sec['subtitle'] }}</p>
                                @endif
                                <div class="dk-split-prose">
                                    @foreach ($mission['paragraphs'] as $idx => $p)
                                        <p class="{{ $idx === 0 ? 'dk-split-lead' : 'dk-split-body' }}">{{ $p }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- 3. VİZYONUMUZ (Misyonumuzdan Ayrı, Bağımsız Bölüm) --}}
            @if ($secKey === 'vision' && ! empty($vision['is_visible']))
                <section id="vizyonumuz" class="pg-section pg-section-light dk-vision-section" aria-labelledby="vizyonumuz-baslik">
                    <div class="container">
                        <div class="dk-split dk-mv-split {{ empty($vision['image']) ? 'is-text-only' : '' }}">
                            @if (! empty($vision['image']))
                                <figure class="dk-split-media dk-reveal">
                                    <div class="dk-split-frame dk-mv-frame-vision">
                                        <img src="{{ asset($vision['image']) }}" alt="{{ $vision['title'] }}" loading="lazy" decoding="async">
                                        <span class="dk-split-badge">VİZYONUMUZ</span>
                                    </div>
                                </figure>
                            @endif

                            <div class="dk-split-content dk-reveal dk-mv-card dk-mv-card-vision">
                                <span class="dk-split-eyebrow">{{ $sec['eyebrow'] ?? 'GELECEK HEDEFLERİMİZ' }}</span>
                                <h2 id="vizyonumuz-baslik" class="dk-heading-xl">{{ $vision['title'] }}</h2>
                                @if (! empty($sec['subtitle']))
                                    <p class="dk-mv-subtitle">{{ $sec['subtitle'] }}</p>
                                @endif
                                <div class="dk-split-prose">
                                    @foreach ($vision['paragraphs'] as $idx => $p)
                                        <p class="{{ $idx === 0 ? 'dk-split-lead' : 'dk-split-body' }}">{{ $p }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- 4. DEĞERLERİMİZ (4 Sütunlu Mimari Numaralı Grid — Farklı Görsel Dil) --}}
            @if ($secKey === 'values' && $sec !== null && ! empty($sec['is_visible']))
                <section id="degerlerimiz" class="pg-section pg-section-gray dk-values-section" aria-labelledby="degerlerimiz-baslik">
                    <div class="container">
                        <div class="dk-corp-head dk-reveal">
                            <span class="dk-kicker">{{ $sec['eyebrow'] ?? 'TEMEL DEĞERLERİMİZ' }}</span>
                            <h2 id="degerlerimiz-baslik" class="dk-heading-xl">{{ $sec['title'] }}</h2>
                            @if (! empty($sec['subtitle']) || ! empty($sec['content']))
                                <p class="dk-corp-lead">{{ $sec['subtitle'] ?: $sec['content'] }}</p>
                            @endif
                        </div>

                        @if (! empty($sec['items']))
                            <div class="dk-values-grid">
                                @foreach ($sec['items'] as $vIdx => $val)
                                    <article class="dk-value-pillar dk-reveal" style="--dk-delay: {{ $vIdx * 70 }}ms;">
                                        <span class="dk-value-num">{{ sprintf('%02d', $vIdx + 1) }}</span>
                                        <h3 class="dk-value-title">{{ $val['title'] ?? '' }}</h3>
                                        <p class="dk-value-desc">{{ $val['description'] ?? '' }}</p>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            {{-- 5. ÇALIŞMA ANLAYIŞIMIZ (Koyu Lacivert Kurumsal 4 Adımlı Süreç Bandı) --}}
            @if ($secKey === 'approach' && $sec !== null && ! empty($sec['is_visible']))
                <section id="calisma-anlayisimiz" class="pg-section dk-approach-section" aria-labelledby="calisma-anlayisi-baslik">
                    <div class="container">
                        <div class="dk-approach-head dk-reveal">
                            <div>
                                <span class="dk-approach-eyebrow">{{ $sec['eyebrow'] ?? 'ÜRETİM VE UYGULAMA DİSİPLİNİ' }}</span>
                                <h2 id="calisma-anlayisi-baslik" class="dk-heading-xl dk-approach-title">{{ $sec['title'] }}</h2>
                            </div>
                            @if (! empty($sec['content']) || ! empty($sec['subtitle']))
                                <p class="dk-approach-lead">{{ $sec['content'] ?: $sec['subtitle'] }}</p>
                            @endif
                        </div>

                        @if (! empty($sec['items']))
                            <div class="dk-approach-timeline">
                                @foreach ($sec['items'] as $aIdx => $step)
                                    <article class="dk-approach-step dk-reveal" style="--dk-delay: {{ $aIdx * 80 }}ms;">
                                        <div class="dk-approach-step-index">{{ sprintf('%02d', $aIdx + 1) }}</div>
                                        <h3 class="dk-approach-step-title">{{ preg_replace('/^\d+\s*[·\-–]\s*/u', '', (string) ($step['title'] ?? '')) }}</h3>
                                        <p class="dk-approach-step-desc">{{ $step['description'] ?? '' }}</p>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            {{-- 6. BELGELERİMİZ (İşletme Kayıt Belgesi & Migrasyon Testi Raporu) --}}
            @if ($secKey === 'documents' && ($sec === null || ! empty($sec['is_visible'])))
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
            @endif

            {{-- 7. ADMİN PANELİNDEN EKLENEN ÖZEL KURUMSAL BÖLÜMLER --}}
            @if (! in_array($secKey, ['about', 'mission', 'vision', 'values', 'approach', 'documents'], true) && $sec !== null && ! empty($sec['is_visible']))
                <section id="bolum-{{ $sec['key'] }}" class="pg-section pg-section-light dk-custom-corp-section">
                    <div class="container">
                        <div class="dk-split dk-mv-split {{ empty($sec['image']) ? 'is-text-only' : '' }}">
                            @if (! empty($sec['image']))
                                <figure class="dk-split-media dk-reveal">
                                    <div class="dk-split-frame dk-mv-frame-vision">
                                        <img src="{{ asset($sec['image']) }}" alt="{{ $sec['title'] }}" loading="lazy" decoding="async">
                                    </div>
                                </figure>
                            @endif

                            <div class="dk-split-content dk-reveal dk-mv-card dk-mv-card-mission">
                                @if (! empty($sec['eyebrow']))
                                    <span class="dk-split-eyebrow">{{ $sec['eyebrow'] }}</span>
                                @endif
                                <h2 class="dk-heading-xl">{{ $sec['title'] }}</h2>
                                @if (! empty($sec['subtitle']))
                                    <p class="dk-mv-subtitle">{{ $sec['subtitle'] }}</p>
                                @endif
                                @if (! empty($sec['paragraphs']))
                                    <div class="dk-split-prose">
                                        @foreach ($sec['paragraphs'] as $idx => $p)
                                            <p class="{{ $idx === 0 ? 'dk-split-lead' : 'dk-split-body' }}">{{ $p }}</p>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if (! empty($sec['items']))
                            <div class="dk-values-grid" style="margin-top: 32px;">
                                @foreach ($sec['items'] as $cIdx => $cItem)
                                    <article class="dk-value-pillar dk-reveal">
                                        <span class="dk-value-num">{{ sprintf('%02d', $cIdx + 1) }}</span>
                                        <h3 class="dk-value-title">{{ $cItem['title'] ?? '' }}</h3>
                                        <p class="dk-value-desc">{{ $cItem['description'] ?? '' }}</p>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>
            @endif
        @endforeach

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

                    <div class="pg-photo-grid" style="grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr));">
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
