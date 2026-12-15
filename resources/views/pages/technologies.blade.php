@extends('layouts.home')

@php
    $techMeta = $source['pages']['kaplama-teknolojileri'] ?? [];
@endphp
@section('title', $techMeta['seo_title'] ?? 'Kaplama Teknolojileri | DAS Kaplama')
@section('meta_description', $techMeta['seo_description'] ?? 'PTFE, FEP, PFA, Xylan, Halar, Rilsan, Silikon, Granit ve Seramik endüstriyel kaplama teknolojilerinin teknik özellikleri ve sıcaklık dayanımları.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/technologies.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/technologies.js') }}" defer></script>
@endpush

@section('content')
    @php
        $items = $source['coatings'];
        $totalCount = count($items);
        $tones = ['is-light', 'is-dark', 'is-stone'];
    @endphp

    @include('home.partials.navbar')

    <main>
        <section class="tech-hero">
            <div class="container tech-hero-inner">
                <div>
                    <span class="dk-eyebrow">KAPLAMA ÇEŞİTLERİMİZ</span>
                    <h1 class="tech-hero-title">KAPLAMA TEKNOLOJİLERİ</h1>
                    <p class="tech-hero-sub">{{ $source['home']['coatings_intro'] }}</p>
                </div>
                <div class="tech-hero-counter">
                    <strong>0{{ $totalCount }}</strong>
                    <span>Kaplama Çeşidi</span>
                </div>
            </div>
        </section>

        <nav class="tech-sticky-nav" aria-label="Kaplama Kategorileri Navigasyonu">
            <div class="container">
                <div class="tech-nav-rail">
                    @foreach ($items as $index => $item)
                        <a href="#{{ $item['anchor'] }}"
                           class="tech-jump-link {{ $index === 0 ? 'is-active' : '' }}"
                           data-tech-jump="{{ $item['anchor'] }}">
                            <span class="tech-jump-num">{{ $item['number'] }}</span>
                            <span>{{ $item['short_name'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </nav>

        @foreach ($items as $index => $item)
            @php
                $toneClass = $tones[$index % count($tones)];
                $nextItem = $items[$index + 1] ?? null;
                $visualImage = $item['banner_image'] ?: $item['card_image'];
            @endphp

            <section id="{{ $item['anchor'] }}" class="tech-section {{ $toneClass }}" data-tech-section>
                <div class="container">
                    <div class="tech-header-row">
                        <div>
                            <span class="tech-index">{{ $item['number'] }} / {{ $item['list_title'] }}</span>
                            <h2 class="tech-title">{{ $item['name'] }}</h2>
                        </div>
                        <a href="{{ route('contact.index', ['konu' => $item['name']]) }}" class="btn btn-accent btn-sm">
                            Teklif Al
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    <div class="tech-layout {{ $index % 2 === 1 ? 'is-reversed' : '' }}">
                        <div class="tech-visual-col">
                            <div class="tech-visual-card">
                                <div class="tech-visual-frame">
                                    @if (!empty($visualImage))
                                        <img src="{{ asset($visualImage) }}" alt="{{ $item['name'] }}" loading="lazy" decoding="async">
                                    @else
                                        <div style="width: 100%; height: 100%; display: grid; place-items: center; padding: 30px; text-align: center; color: var(--color-text-muted); font-family: var(--font-mono); font-size: 0.85rem;">
                                            Bu kaplama çeşidi için uygulama görseli yönetim panelinden eklenebilir.
                                        </div>
                                    @endif
                                </div>
                                <div class="tech-visual-meta">
                                    <span class="tech-visual-label">Uygulama Görseli</span>
                                    <p class="tech-visual-caption">{{ $item['name'] }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="tech-blocks">
                            <div class="tech-block">
                                <h3 class="tech-block-title">Açıklama</h3>
                                @if (!empty($item['paragraphs']))
                                    <div style="display: grid; gap: 14px;">
                                        @foreach ($item['paragraphs'] as $p)
                                            <p class="tech-block-text">{{ $p }}</p>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="tech-empty-val" style="margin: 0;">{{ $coating['selector']['short_desc'] ?? 'Endüstriyel yüzey uygulamaları için özel formüle edilen kaplama çözümüdür. Detaylı teknik bilgi için ekibimizle iletişime geçebilirsiniz.' }}</p>
                                @endif
                            </div>

                            @if (!empty($item['specs']))
                                <div class="tech-block">
                                    <h3 class="tech-block-title">Teknik Bilgiler</h3>
                                    <div class="tech-spec-grid">
                                        @foreach ($item['specs'] as $specLabel => $specValue)
                                            <div class="tech-spec-cell">
                                                <span class="tech-spec-key">{{ $specLabel }}</span>
                                                <span class="tech-spec-val">{{ $specValue }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="tech-two-col-blocks">
                                <div class="tech-block">
                                    <h3 class="tech-block-title">Sıcaklık Dayanımı</h3>
                                    @if (!empty($item['temperature_resistance']))
                                        <p class="tech-block-text">{{ $item['temperature_resistance'] }}</p>
                                    @else
                                        <p class="tech-empty-val" style="margin: 0;">Çalışma sıcaklığına uygun kaplama seçimi için teknik ekibimize danışabilirsiniz.</p>
                                    @endif
                                </div>

                                <div class="tech-block">
                                    <h3 class="tech-block-title">Kimyasal Dayanımı</h3>
                                    @if (!empty($item['chemical_resistance']))
                                        <p class="tech-block-text">{{ $item['chemical_resistance'] }}</p>
                                    @else
                                        <p class="tech-empty-val" style="margin: 0;">Kimyasal ortam koşullarına uygun formülasyon bilgisi için bizimle iletişime geçebilirsiniz.</p>
                                    @endif
                                </div>
                            </div>

                            <div class="tech-action-bar">
                                <a href="{{ route('contact.index', ['konu' => $item['name']]) }}" class="btn btn-accent">
                                    {{ $item['short_name'] }} İçin Teklif Al
                                    <span aria-hidden="true">&rarr;</span>
                                </a>

                                @if ($nextItem !== null)
                                    <a href="#{{ $nextItem['anchor'] }}" class="tech-next-link">
                                        <span>Sonraki: {{ $nextItem['short_name'] }}</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                @else
                                    <a href="#ptfe" class="tech-next-link">
                                        <span>Başa Dön (PTFE)</span>
                                        <span aria-hidden="true">&uarr;</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endforeach
    </main>

    @include('home.partials.footer')
@endsection
