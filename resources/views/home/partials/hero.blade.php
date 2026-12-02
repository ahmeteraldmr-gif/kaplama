@php
    $hero = $source['home']['hero'];
@endphp

<section id="hero" class="dk-hero">
    <div class="dk-hero-media">
        <img src="{{ asset($hero['image']) }}" alt="{{ $hero['title'] }}">
    </div>
    <div class="dk-hero-scrim" aria-hidden="true"></div>

    <div class="container dk-hero-inner">
        <div class="dk-hero-copy">
            <span class="dk-eyebrow">{{ $hero['eyebrow'] }}</span>
            <h1 class="dk-hero-title">{{ $hero['title'] }}</h1>
            <p class="dk-hero-slogan" style="font-family: var(--font-display); font-size: clamp(1.1rem, 2vw, 1.45rem); font-weight: 600; color: var(--color-accent); margin: 0 0 14px; letter-spacing: 0.01em;">{{ $source['company']['slogan'] ?? 'Yüzeylerde Yeni Bir Standart.' }}</p>
            <p class="dk-hero-subtitle">{{ $hero['description'] }}</p>
            <div class="dk-hero-actions">
                <a href="{{ route('technologies.index') }}" class="btn btn-accent">
                    Kaplama Çeşitlerimiz
                </a>
                <a href="{{ route('gallery.index') }}" class="btn btn-outline-light">
                    Galeri
                </a>
                <a href="{{ route('contact.index') }}" class="btn btn-outline-light">
                    İletişim
                </a>
            </div>
        </div>

        <a href="#kurumsal" class="dk-hero-scroll">
            <span class="dk-hero-scroll-line"></span>
            <span>Aşağı Kaydır</span>
        </a>
    </div>
</section>
