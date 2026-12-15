@extends('layouts.home')

@php
    $catalogPageSeo = $source['pages']['katalog'] ?? [];
@endphp
@section('title', $catalogPageSeo['seo_title'] ?? 'Dijital Ürün ve Uygulama Kataloğu | DAS Kaplama')
@section('meta_description', $catalogPageSeo['seo_description'] ?? 'DAS Kaplama dijital kataloğu: kaplama çeşitleri, yüzey hazırlığı, laboratuvar kontrolleri, sektörel uygulamalar ve indirilebilir PDF katalog.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/catalog.js') }}" defer></script>
@endpush

@section('content')
    @include('home.partials.navbar')

    @php
        $meta = $catalogMeta ?? [];
        $contact = $meta['contact'] ?? [];
        $heroImage = $settings->heroImageUrl() ?? asset('images/hero-industrial.jpg');
        $pdfDownloadVisible = $settings->show_pdf_download && $settings->pdfUrl() !== null;
        $pdfUrl = $settings->pdfUrl();
    @endphp

    <main class="cat-page">
        <section class="cat-hero">
            <div class="cat-hero-bg" style="background-image: url('{{ $heroImage }}');" aria-hidden="true"></div>
            <div class="cat-hero-scrim" aria-hidden="true"></div>

            <div class="container cat-hero-grid">
                <div>
                    <nav class="pg-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}">Ana Sayfa</a>
                        <span>/</span>
                        <span>Dijital Katalog</span>
                    </nav>

                    <span class="cat-hero-eyebrow">{{ $settings->hero_eyebrow }}</span>
                    <h1 class="cat-hero-title">{{ $settings->hero_title }}</h1>
                    <p class="cat-hero-desc">{{ $settings->hero_description }}</p>

                    <div class="cat-hero-actions">
                        <a href="#katalog-icerik" class="cat-btn-primary">
                            Kataloğu İncele
                            <span aria-hidden="true">↓</span>
                        </a>
                        @if ($pdfDownloadVisible)
                            <a href="{{ $pdfUrl }}" download="{{ $settings->pdf_filename }}" class="cat-btn-outline">
                                {{ $settings->pdf_button_text }}
                                <span aria-hidden="true">↗</span>
                            </a>
                        @endif
                    </div>
                </div>

                @if ($featuredItems->isNotEmpty())
                    <aside class="cat-hero-showcase" aria-label="Katalog Öne Çıkan Uygulamalar">
                        <div class="cat-hero-mosaic">
                            @foreach ($featuredItems as $tile)
                                <button type="button" class="cat-mosaic-tile" data-open-item="{{ $tile->slug }}">
                                    <img src="{{ $tile->primaryImageUrl() }}" alt="{{ $tile->title }}">
                                    <span class="cat-mosaic-cap">{{ $tile->title }}</span>
                                </button>
                            @endforeach
                        </div>
                        <div class="cat-hero-showcase-foot">
                            <span><strong>{{ $publishedItems->count() }}</strong> Katalog Bölümü</span>
                            <span>{{ $meta['domain'] ?? 'www.daskaplama.com' }}</span>
                        </div>
                    </aside>
                @endif
            </div>
        </section>

        <section id="katalog-icerik" class="cat-catalog-body">
            <div class="container">
                @if ($categories->count() > 1)
                    <div class="cat-inline-nav" role="tablist" aria-label="Katalog Kategorileri">
                        <button
                            type="button"
                            class="cat-inline-tab is-active"
                            data-filter-category="all"
                            aria-pressed="true"
                        >
                            Tümü
                        </button>
                        @foreach ($categories as $cat)
                            <button
                                type="button"
                                class="cat-inline-tab"
                                data-filter-category="{{ $cat->slug }}"
                                aria-pressed="false"
                            >
                                {{ $cat->name }}
                            </button>
                        @endforeach
                    </div>
                @endif

                @foreach ($categories as $group)
                    <section class="cat-group" data-category-group="{{ $group->slug }}" aria-labelledby="cat-group-{{ $group->slug }}">
                        <header class="cat-group-head">
                            <div>
                                @if (! empty($group->subtitle))
                                    <p class="cat-group-eyebrow">{{ $group->subtitle }}</p>
                                @endif
                                <h2 id="cat-group-{{ $group->slug }}" class="cat-group-title">{{ $group->name }}</h2>
                            </div>
                            @if (! empty($group->page_ref))
                                <span class="cat-group-page">{{ $group->page_ref }}</span>
                            @endif
                        </header>

                        <div class="cat-grid">
                            @foreach ($group->items as $item)
                                @php
                                    $galleryCount = max(1, $item->images->count());
                                    $specCount = is_array($item->specs) ? count($item->specs) : 0;
                                    $isDocument = str_starts_with((string) $item->slug, 'sertifika-');
                                @endphp

                                <article class="cat-card" data-item-id="{{ $item->slug }}">
                                    <div class="cat-card-media{{ $isDocument ? ' cat-card-media--doc' : '' }}" data-open-item="{{ $item->slug }}">
                                        <img
                                            src="{{ $item->primaryImageUrl() }}"
                                            alt="{{ $item->title }}"
                                            loading="lazy"
                                        >

                                        <div class="cat-card-badges">
                                            @if (! empty($item->page_ref))
                                                <span class="cat-badge">{{ $item->page_ref }}</span>
                                            @endif
                                            @if ($galleryCount > 1)
                                                <span class="cat-badge cat-badge--accent">{{ $galleryCount }} Görsel</span>
                                            @endif
                                        </div>

                                        <button
                                            type="button"
                                            class="cat-zoom-trigger"
                                            data-quick-zoom="{{ $item->slug }}"
                                            aria-label="{{ $item->title }} görselini büyüt"
                                            title="Görseli Büyüt"
                                        >
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <circle cx="11" cy="11" r="7"></circle>
                                                <path d="m21 21-4.35-4.35"></path>
                                                <path d="M11 8v6M8 11h6"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="cat-card-body">
                                        @if (! empty($item->subtitle))
                                            <p class="cat-card-sub">{{ $item->subtitle }}</p>
                                        @endif
                                        <h3 class="cat-card-title">{{ $item->title }}</h3>
                                        <p class="cat-card-desc">{{ $item->description }}</p>

                                        <div class="cat-card-foot">
                                            <span class="cat-spec-hint">
                                                @if ($specCount > 0)
                                                    {{ $specCount }} Teknik Madde
                                                @else
                                                    Katalog Detayı
                                                @endif
                                            </span>
                                            <button type="button" class="cat-inspect-btn" data-open-item="{{ $item->slug }}">
                                                İncele
                                                <span aria-hidden="true">→</span>
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        </section>

        <section class="cat-bottom-band" aria-label="Kurumsal ve Katalog İletişim Bilgileri">
            <div class="container cat-bottom-grid">
                <div class="cat-info-box">
                    <h2>HAKKIMIZDA / ABOUT US</h2>
                    @foreach (($meta['about_tr'] ?? []) as $line)
                        <p>{{ $line }}</p>
                    @endforeach
                    @foreach (($meta['about_en'] ?? []) as $line)
                        <p>{{ $line }}</p>
                    @endforeach

                    @if ($pdfDownloadVisible)
                        <div class="cat-detail-actions">
                            <a href="{{ $pdfUrl }}" download="{{ $settings->pdf_filename }}" class="cat-btn-primary">
                                {{ $settings->pdf_button_text }} ({{ $settings->pdf_filename }})
                            </a>
                        </div>
                    @endif
                </div>

                <div class="cat-info-box">
                    <h2>{{ $meta['brand'] ?? 'DAS ENDÜSTRİYEL KAPLAMA' }}</h2>
                    <div class="cat-contact-rows">
                        <div class="cat-contact-row">
                            <span>Adres</span>
                            {{ $contact['address'] ?? '' }}
                        </div>
                        <div class="cat-contact-row">
                            <span>Telefon</span>
                            @foreach (($contact['phones'] ?? []) as $phone)
                                <a href="tel:{{ preg_replace('/[^+\d]/', '', $phone) }}">{{ $phone }}</a>@if (!$loop->last) &nbsp;·&nbsp; @endif
                            @endforeach
                        </div>
                        <div class="cat-contact-row">
                            <span>E-Posta &amp; Web</span>
                            <a href="mailto:{{ $contact['email'] ?? 'daskaplama@gmail.com' }}">{{ $contact['email'] ?? 'daskaplama@gmail.com' }}</a>
                            &nbsp;·&nbsp;
                            {{ $contact['web'] ?? 'www.daskaplama.com' }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Ürün / Uygulama Detay Görünümü Modalı --}}
    <div id="catDetailModal" class="cat-modal" role="dialog" aria-modal="true" aria-labelledby="catDetailTitle" hidden>
        <div class="cat-modal-dialog">
            <div class="cat-modal-topbar">
                <div class="cat-modal-meta">
                    <span id="catModalCategory" class="cat-modal-cat"></span>
                    <span>•</span>
                    <span id="catModalPageRef"></span>
                </div>
                <button type="button" id="catModalClose" class="cat-modal-close" aria-label="Detayı Kapat">&times;</button>
            </div>

            <div class="cat-modal-body">
                <div>
                    <div class="cat-stage-wrap">
                        <div id="catStageBox" class="cat-stage-img-box" title="Tam ekran büyütmek için tıklayın">
                            <img id="catStageImg" src="" alt="">
                        </div>
                        <div class="cat-stage-caption">
                            <span id="catStageCaption"></span>
                            <button type="button" id="catStageZoomBtn" class="cat-stage-zoom-btn">Görseli Büyüt (+)</button>
                        </div>
                    </div>

                    <div id="catModalGalleryWrap">
                        <p class="cat-gallery-heading">Diğer Katalog Görselleri</p>
                        <div id="catModalThumbs" class="cat-thumbs"></div>
                    </div>
                </div>

                <div>
                    <p id="catDetailSubtitle" class="cat-detail-subtitle"></p>
                    <h2 id="catDetailTitle" class="cat-detail-title"></h2>

                    <div class="cat-detail-block">
                        <h4>Orijinal Katalog Açıklaması</h4>
                        <p id="catDetailDesc"></p>
                    </div>

                    <div id="catDetailSpecsWrap" class="cat-detail-block" hidden>
                        <h4 id="catDetailSpecsHeading">Teknik Bilgiler &amp; Detaylar</h4>
                        <ul id="catDetailSpecsList" class="cat-specs-list"></ul>
                    </div>

                    <div class="cat-detail-actions">
                        <a href="{{ route('contact.index') }}" class="cat-btn-primary">
                            Bu Uygulama İçin Teklif Al
                            <span aria-hidden="true">→</span>
                        </a>
                        @if ($pdfDownloadVisible)
                            <a href="{{ $pdfUrl }}" download="{{ $settings->pdf_filename }}" class="cat-btn-outline">
                                {{ $settings->pdf_button_text }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tam Ekran Görsel Büyütme (Zoom Lightbox) --}}
    <div id="catLightbox" class="cat-lightbox" role="dialog" aria-modal="true" aria-label="Büyütülmüş Görsel" hidden>
        <div class="cat-lightbox-head">
            <span id="catLightboxCap" class="cat-lightbox-cap"></span>
            <div class="cat-lightbox-controls">
                <button type="button" id="catLbPrev" class="cat-lb-btn" aria-label="Önceki Görsel">← Önceki</button>
                <button type="button" id="catLbNext" class="cat-lb-btn" aria-label="Sonraki Görsel">Sonraki →</button>
                <button type="button" id="catLbZoom" class="cat-lb-btn">Yakınlaştır (+)</button>
                <button type="button" id="catLbClose" class="cat-lb-btn" aria-label="Kapat">Kapat ×</button>
            </div>
        </div>
        <div class="cat-lightbox-stage">
            <img id="catLightboxImg" src="" alt="">
        </div>
    </div>

    <script id="digitalCatalogData" type="application/json">{!! json_encode([
        'categories' => $serializedCategories,
        'items' => $serializedItems,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

    @include('home.partials.footer')
@endsection
