@php
    $company = $source['company'];
    $hero = $source['home']['hero'] ?? [];
    $hpHero = $source['homepage_sections']['hero'] ?? [];
    $settingsCustomHero = ($hero['title'] ?? '') !== config('das_source.home.hero.title') && filled($hero['title'] ?? null);
    $heroTitle = $settingsCustomHero
        ? $hero['title']
        : ($hpHero['title'] ?? $hero['title'] ?? 'Endüstriyel Kaplamada Güvenilir Çözüm Ortağınız');
    $heroSubtitle = ($hero['description'] ?? '') !== config('das_source.home.hero.description') && filled($hero['description'] ?? null)
        ? $hero['description']
        : ($hpHero['subtitle'] ?? $hero['subtitle'] ?? 'Yüzey teknolojilerinde uzmanlık, kaliteli uygulama ve endüstriyel çözümler.');
    $primaryCtaText = $hpHero['cta_primary_text'] ?? 'Kaplamalarımızı Keşfedin';
    $primaryCtaUrl = $hpHero['cta_primary_url'] ?? '#kaplama-teknolojileri';
    $secondaryCtaText = $hpHero['cta_secondary_text'] ?? 'Teklif İsteyin';
    $secondaryCtaUrl = $hpHero['cta_secondary_url'] ?? route('contact.index');
    $heroPoster = asset($hpHero['poster_path'] ?? 'images/hero-industrial.jpg');
    $heroVideoPath = array_key_exists('video_path', $hpHero)
        ? $hpHero['video_path']
        : 'videos/hero-kaplama-hatti.mp4';
    $heroVideo = filled($heroVideoPath) ? asset($heroVideoPath) : null;
@endphp

<section class="dk-hero dk-hero-video-section" aria-label="DAS KAPLAMA Ana Giriş">
    <div class="dk-hero-media" aria-hidden="true">
        <img
            src="{{ $heroPoster }}"
            alt="{{ $company['legal_name'] }}"
            class="dk-hero-poster"
            fetchpriority="high"
            decoding="async"
        >
        @if ($heroVideo)
            <video
                class="dk-ambient-video dk-hero-video"
                data-dk-ambient-video="hero"
                poster="{{ $heroPoster }}"
                autoplay
                muted
                loop
                playsinline
                preload="metadata"
                disablepictureinpicture
                aria-hidden="true"
            >
                <source src="{{ $heroVideo }}" type="video/mp4">
            </video>
        @endif
    </div>
    <div class="dk-hero-scrim dk-hero-video-scrim" aria-hidden="true"></div>

    <div class="container dk-hero-inner">
        <div class="dk-hero-copy">
            <div class="dk-hero-brand-badge dk-hero-enter">
                <span class="dk-hero-logo-plate">
                    <img src="{{ asset($company['logo_icon']) }}" alt="{{ $company['name'] }}" class="dk-hero-logo-img">
                </span>
                <span class="dk-hero-brand-tag">{{ $company['name'] }}</span>
            </div>

            <h1 class="dk-hero-title">{{ $heroTitle }}</h1>

            <p class="dk-hero-desc">
                {{ $heroSubtitle }}
            </p>

            <div class="dk-hero-actions">
                <a href="{{ $primaryCtaUrl }}" class="btn btn-accent">
                    <span>{{ $primaryCtaText }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
                <a href="{{ $secondaryCtaUrl }}" class="btn btn-outline-light">
                    <span>{{ $secondaryCtaText }}</span>
                </a>
            </div>
        </div>

        <div class="dk-scroll-cue" aria-hidden="true">Aşağı Kaydır</div>
    </div>
</section>
