@extends('layouts.home')

@php
    $sectorsMeta = $source['pages']['sektorler'] ?? [];
@endphp
@section('title', $sectorsMeta['seo_title'] ?? 'Sektörler | DAS Kaplama')
@section('meta_description', $sectorsMeta['seo_description'] ?? 'Gıda, evsel ürünler, mutfak ekipmanları, tekstil, kimya, ambalaj ve genel endüstriyel ekipmanlar için kaplama uygulamaları — DAS Kaplama.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sectors.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/sectors.js') }}" defer></script>
@endpush

@section('content')
    @php
        $sectorEnrichment = [
            'Gıda Sanayi' => [
                'id' => 'sektor-gida',
                'order' => 1,
                'capacity' => 'Günde 1.000 ekmek tavası',
                'parts' => [
                    'Ekmek ve baget tavaları',
                    'Sandviç ve hamburger tavaları',
                    'Baklava ve pizza tepsileri',
                    'Kek ve unlu mamul kalıpları',
                    'Süt ve peynir üretim kazanları',
                    'Yapışmazlık isteyen gıda yüzeyleri',
                ],
                'caption' => 'PTFE kaplı delikli endüstriyel baget ve ekmek pişirme tepsileri',
            ],
            'Evsel Ürünler' => [
                'id' => 'sektor-evsel',
                'order' => 2,
                'capacity' => null,
                'parts' => [
                    'Waffle ve tost plakaları',
                    'Yapışmaz tava ve tencereler',
                    'Fırın ve kek kalıpları',
                    'Küçük ev aleti pişirme yüzeyleri',
                ],
                'caption' => 'Mat siyah PTFE yapışmaz kaplamalı bubble waffle kalıbı',
            ],
            'Mutfak Ekipmanları' => [
                'id' => 'sektor-mutfak',
                'order' => 3,
                'capacity' => null,
                'parts' => [
                    'Endüstriyel tavalar ve ızgaralar',
                    'Pankek ve krep plakaları',
                    'Fırın tepsileri ve pişirme kapları',
                    'Yüksek aşınma dirençli mutfak yüzeyleri',
                ],
                'caption' => 'PTFE ve granit kaplamalı endüstriyel mutfak tava ve ızgara grubu',
            ],
            'Tekstil Sanayi' => [
                'id' => 'sektor-tekstil',
                'order' => 4,
                'capacity' => 'Günde 30 m² tekstil silindiri',
                'parts' => [
                    'Merdaneler ve kurutucular',
                    'Lastik besleyiciler',
                    'RAM germe iğneleri',
                    'Filtreler ve karıştırıcılar',
                    'Boya tekneleri ve Jigger sepetleri',
                    'Tutkal tamburları',
                ],
                'caption' => 'Tekstil sanayi için yapışmaz PTFE kaplamalı silindir ve merdane grubu',
            ],
            'Kimya Sanayi' => [
                'id' => 'sektor-kimya',
                'order' => 5,
                'capacity' => null,
                'parts' => [
                    'Kimyasal tank ve reaktörler',
                    'Karıştırıcı mil ve kanatları',
                    'Vanalar ve pompa gövdeleri',
                    'Asit ve korozif akışkan hatları',
                ],
                'caption' => 'Agresif kimyasallara karşı Halar, PFA ve FEP kaplama çözümleri',
            ],
            'Ambalaj Sanayi' => [
                'id' => 'sektor-ambalaj',
                'order' => 6,
                'capacity' => null,
                'parts' => [
                    'Shrink (Shilink) makineleri',
                    'Paketleme çeneleri',
                    'Kesme ve ayırma bıçakları',
                    'Isıl yapıştırma plakaları',
                ],
                'caption' => 'Ambalaj makineleri için yüksek ısı ve yapışmazlık sağlayan PTFE kaplama',
            ],
            'Genel Endüstriyel Ekipmanlar' => [
                'id' => 'sektor-endustriyel',
                'order' => 7,
                'capacity' => null,
                'parts' => [
                    'Endüstriyel kalıplar ve plakalar',
                    'Kuru yağlamalı bağlantı elemanları',
                    'Korozyon korumalı tel sepet ve braketler',
                    'Özel makine parçaları ve merdaneler',
                ],
                'caption' => 'Rilsan polyamid ve floropolimer kaplı endüstriyel ekipman ve merdaneler',
            ],
        ];

        $orderedSectors = collect($source['sectors'] ?? [])
            ->map(function (array $sector) use ($sectorEnrichment): array {
                $extra = $sectorEnrichment[$sector['name']] ?? [
                    'id' => 'sektor-' . \Illuminate\Support\Str::slug($sector['name']),
                    'order' => 99,
                    'capacity' => null,
                    'parts' => [],
                    'caption' => $sector['name'],
                ];

                return array_merge($sector, $extra);
            })
            ->sortBy('order')
            ->values()
            ->all();
    @endphp

    @include('home.partials.navbar')

    <main>
        <header class="sk-hero">
            <div class="container sk-hero-grid">
                <h1 class="sk-hero-title dk-hero-enter">Sektörler</h1>
                <p class="sk-hero-intro dk-hero-enter">
                    Kaplama, parçanın çalıştığı ortama ve yüke göre seçilir. Aşağıda hizmet verdiğimiz sektörler ve her birinde kapladığımız başlıca ekipmanlar yer alır.
                </p>
            </div>
        </header>

        <div class="sk-page">
            <div class="container sk-page-grid">
                <nav class="sk-index" aria-label="Sektörler Dizini">
                    <ol class="sk-index-list">
                        @foreach ($orderedSectors as $idx => $sector)
                            <li>
                                <a
                                    href="#{{ $sector['id'] }}"
                                    class="sk-index-link {{ $idx === 0 ? 'is-active' : '' }}"
                                    data-sk-link="{{ $sector['id'] }}"
                                    @if ($idx === 0) aria-current="true" @endif
                                >
                                    {{ $sector['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </nav>

                <div class="sk-sections">
                    @foreach ($orderedSectors as $sector)
                        <section id="{{ $sector['id'] }}" class="sk-item" data-sk-section aria-labelledby="{{ $sector['id'] }}-baslik">
                            <div class="sk-copy">
                                <h2 id="{{ $sector['id'] }}-baslik" class="sk-item-title">{{ $sector['name'] }}</h2>

                                @if (! empty($sector['description']))
                                    <p class="sk-item-desc">{{ $sector['description'] }}</p>
                                @else
                                    <p class="sk-item-desc">
                                        Endüstriyel makine, kalıp ve metal aksamlarda yapışmazlık, düşük sürtünme ve korozyon direnci için özel yüzey kaplama çözümleri uyguluyoruz.
                                    </p>
                                @endif

                                @if (! empty($sector['capacity']))
                                    <p class="sk-item-capacity">{{ $sector['capacity'] }}</p>
                                @endif

                                @if (! empty($sector['parts']))
                                    <h3 class="sk-parts-heading">Kapladığımız parçalar</h3>
                                    <ul class="sk-parts-list">
                                        @foreach ($sector['parts'] as $part)
                                            <li>{{ $part }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                                <div class="sk-actions">
                                    @if (! empty($sector['slug']))
                                        <a href="{{ url('/' . $sector['slug']) }}" class="sk-link">
                                            <span>{{ $sector['name'] }} sayfası</span>
                                            <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    @endif

                                    <a href="{{ route('contact.index', ['konu' => $sector['name']]) }}" class="sk-link">
                                        <span>Teklif isteyin</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>

                            @if (! empty($sector['image']))
                                <figure class="sk-figure">
                                    <img
                                        src="{{ asset($sector['image']) }}"
                                        alt="{{ $sector['name'] }}"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                    <figcaption class="sk-caption">{{ $sector['caption'] }}</figcaption>
                                </figure>
                            @endif
                        </section>
                    @endforeach
                </div>
            </div>
        </div>
    </main>

    @include('home.partials.footer')
@endsection
