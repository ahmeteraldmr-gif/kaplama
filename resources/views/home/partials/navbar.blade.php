@php
    $company = $source['company'] ?? app(\App\Services\SiteSourceResolver::class)->resolve()['company'];
    $isHome = request()->routeIs('home');

    $navItems = [
        ['label' => 'Ana Sayfa', 'href' => route('home'), 'active' => $isHome],
        ['label' => 'Hakkımızda', 'href' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => 'Kaplama Teknolojileri', 'href' => route('technologies.index'), 'active' => request()->routeIs('technologies.index') || request()->routeIs('coatings.*')],
        ['label' => 'Sektörler', 'href' => route('sectors.index'), 'active' => request()->routeIs('sectors.*')],
        ['label' => 'Galeri', 'href' => route('gallery.index'), 'active' => request()->routeIs('gallery.index')],
        ['label' => 'Katalog', 'href' => route('catalog.index'), 'active' => request()->routeIs('catalog.index')],
        ['label' => 'İletişim', 'href' => route('contact.index'), 'active' => request()->routeIs('contact.*')],
    ];
@endphp

<header id="dk-header" class="dk-header {{ $isHome ? '' : 'is-scrolled' }}" @if (! $isHome) data-always-solid @endif>
    <div class="container dk-header-inner">
        <a href="{{ route('home') }}" class="dk-brand" aria-label="{{ $company['name'] }}">
            <span class="dk-logo-plate">
                <img src="{{ asset($company['logo_icon']) }}" alt="{{ $company['name'] }} — {{ $company['legal_name'] }}" class="dk-logo-img">
            </span>
            <span class="dk-brand-wordmark">
                <span class="dk-brand-name">{{ $company['name'] }}</span>
                <span class="dk-brand-sub">{{ $company['legal_name'] }}</span>
            </span>
        </a>

        <div class="dk-nav-wrap" style="gap: 20px;">
            <nav class="dk-nav" aria-label="Ana Navigasyon" style="gap: 18px;">
                @foreach ($navItems as $link)
                    <a href="{{ $link['href'] }}" class="dk-nav-link {{ $link['active'] ? 'is-active' : '' }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ route('contact.index') }}" class="btn btn-accent btn-sm">Teklif Al</a>
        </div>

        <button id="dk-hamburger" class="dk-hamburger" type="button" aria-label="Menüyü Aç/Kapat" aria-expanded="false" aria-controls="dk-mobile-menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    <div id="dk-mobile-menu" class="dk-mobile-menu">
        <div class="dk-mobile-brand">
            <span class="dk-logo-plate is-mobile">
                <img src="{{ asset($company['logo_icon']) }}" alt="{{ $company['name'] }}" class="dk-logo-img">
            </span>
            <span class="dk-brand-wordmark">
                <span class="dk-brand-name">{{ $company['name'] }}</span>
                <span class="dk-brand-sub">{{ $company['slogan'] ?? 'Yüzeylerde Yeni Bir Standart.' }}</span>
            </span>
        </div>
        <nav class="dk-mobile-links" aria-label="Mobil Navigasyon">
            @foreach ($navItems as $link)
                <a href="{{ $link['href'] }}" class="dk-mobile-link">{{ $link['label'] }}</a>
            @endforeach
        </nav>
        <a href="{{ route('contact.index') }}" class="btn btn-accent" style="width: 100%;">Teklif Al</a>
    </div>
</header>
