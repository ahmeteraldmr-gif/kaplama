<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $siteSettings->seo_home_title ?: $siteSettings->site_title)</title>
    <meta name="description" content="@yield('meta_description', $siteSettings->seo_home_description ?: $siteSettings->site_description)">
    @php $customFavicon = !empty($siteSettings->favicon_path) ? 'storage/' . ltrim($siteSettings->favicon_path, '/') : null; @endphp
    @if ($customFavicon)
        <link rel="icon" type="image/png" sizes="192x192" href="{{ asset($customFavicon) }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
        <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/favicon-48.png') }}">
        <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/favicon-96.png') }}">
        <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon.png') }}">
    @endif
    <link rel="apple-touch-icon" sizes="192x192" href="{{ asset($customFavicon ?? 'images/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ $themeFontsUrl }}" rel="stylesheet">
    <style id="das-dynamic-theme">{!! $themeCssVariables !!}</style>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/motion.css') }}">
</head>
<body>
    <header id="site-header" class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand" aria-label="{{ $siteSettings->brand_name }} Ana Sayfa">
                @if (!empty($siteSettings->logo_path))
                    <img src="{{ asset('storage/' . $siteSettings->logo_path) }}" alt="{{ $siteSettings->brand_name }}" class="brand-logo-img">
                @else
                    <span class="brand-mark" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L20 6.5V17.5L12 22L4 17.5V6.5L12 2Z" stroke="currentColor" stroke-width="1.8" style="color: var(--color-accent);"/>
                            <path d="M12 7L16.5 9.6V14.4L12 17L7.5 14.4V9.6L12 7Z" fill="currentColor" fill-opacity="0.22" stroke="#FFFFFF" stroke-width="1.3"/>
                        </svg>
                    </span>
                @endif
                <span class="brand-text">
                    <span class="brand-name">{{ $siteSettings->brand_name }}</span>
                    @if (!empty($siteSettings->site_tagline))
                        <span class="brand-sub">{{ $siteSettings->site_tagline }}</span>
                    @endif
                </span>
            </a>

            <nav class="main-nav" aria-label="Ana Menü">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Ana Sayfa</a>
                <a href="{{ route('home') }}#hakkimizda" class="nav-link">Hakkımızda</a>
                <a href="{{ route('services.index') }}" class="nav-link {{ request()->routeIs('services.*') ? 'is-active' : '' }}">Hizmetlerimiz</a>
                <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'is-active' : '' }}">Projelerimiz</a>
                <a href="{{ route('contact.index') }}" class="nav-link {{ request()->routeIs('contact.*') ? 'is-active' : '' }}">İletişim</a>
            </nav>

            <div class="header-actions">
                <a href="{{ route('contact.index') }}" class="btn btn-primary btn-sm header-cta">
                    {{ $siteSettings->hero_cta_text ?: 'İletişime Geçin' }}
                </a>
                <button id="mobile-menu-toggle" class="mobile-toggle" type="button" aria-label="Menüyü Aç/Kapat" aria-expanded="false" aria-controls="mobile-drawer">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="4" x2="20" y1="6" y2="6"/>
                        <line x1="4" x2="20" y1="12" y2="12"/>
                        <line x1="4" x2="20" y1="18" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-drawer" class="mobile-drawer">
            <nav class="mobile-nav-list" aria-label="Mobil Menü">
                <a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Ana Sayfa</a>
                <a href="{{ route('home') }}#hakkimizda" class="mobile-nav-link">Hakkımızda</a>
                <a href="{{ route('services.index') }}" class="mobile-nav-link {{ request()->routeIs('services.*') ? 'is-active' : '' }}">Hizmetlerimiz</a>
                <a href="{{ route('projects.index') }}" class="mobile-nav-link {{ request()->routeIs('projects.*') ? 'is-active' : '' }}">Projelerimiz</a>
                <a href="{{ route('contact.index') }}" class="mobile-nav-link {{ request()->routeIs('contact.*') ? 'is-active' : '' }}">İletişim</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="brand" style="margin-bottom: 14px;">
                        @if (!empty($siteSettings->logo_path))
                            <img src="{{ asset('storage/' . $siteSettings->logo_path) }}" alt="{{ $siteSettings->brand_name }}" class="brand-logo-img">
                        @else
                            <span class="brand-mark" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 2L20 6.5V17.5L12 22L4 17.5V6.5L12 2Z" stroke="currentColor" stroke-width="1.8" style="color: var(--color-accent);"/>
                                    <path d="M12 7L16.5 9.6V14.4L12 17L7.5 14.4V9.6L12 7Z" fill="currentColor" fill-opacity="0.22" stroke="#FFFFFF" stroke-width="1.3"/>
                                </svg>
                            </span>
                        @endif
                        <span class="brand-text">
                            <span class="brand-name">{{ $siteSettings->brand_name }}</span>
                            @if (!empty($siteSettings->site_tagline))
                                <span class="brand-sub">{{ $siteSettings->site_tagline }}</span>
                            @endif
                        </span>
                    </a>
                    @if (!empty($siteSettings->site_description))
                        <p style="font-size: 0.92rem; max-width: 34ch; margin-top: 12px;">
                            {{ $siteSettings->site_description }}
                        </p>
                    @endif

                    @php
                        $socials = array_filter([
                            'Instagram' => $siteSettings->social_instagram,
                            'LinkedIn' => $siteSettings->social_linkedin,
                            'Facebook' => $siteSettings->social_facebook,
                            'YouTube' => $siteSettings->social_youtube,
                        ]);
                    @endphp
                    @if (count($socials) > 0)
                        <div class="social-row">
                            @foreach ($socials as $network => $url)
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="{{ $network }}" title="{{ $network }}">
                                    <span style="font-size: 0.75rem; font-weight: 700;">{{ strtoupper(substr($network, 0, 2)) }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div>
                    <h3 class="footer-title">Sayfalar</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Ana Sayfa</a></li>
                        <li><a href="{{ route('home') }}#hakkimizda">Hakkımızda</a></li>
                        <li><a href="{{ route('services.index') }}">Hizmetlerimiz</a></li>
                        <li><a href="{{ route('projects.index') }}">Projelerimiz & Referanslar</a></li>
                        <li><a href="{{ route('contact.index') }}">İletişim</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-title">Kurumsal</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('coatings.index') }}">Kaplama Çeşitleri</a></li>
                        <li><a href="{{ route('catalog.index') }}">Katalog</a></li>
                        <li><a href="{{ route('sectors.index') }}">Sektörler</a></li>
                        <li><a href="{{ route('admin.login') }}">Yönetim Paneli</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-title">İletişim</h3>
                    <ul class="footer-links">
                        @if (!empty($siteSettings->address))
                            <li>{{ $siteSettings->address }}</li>
                        @endif
                        @if (!empty($siteSettings->phone))
                            <li><a href="tel:{{ preg_replace('/[^+\d]/', '', $siteSettings->phone) }}">{{ $siteSettings->phone }}</a></li>
                        @endif
                        @if (!empty($siteSettings->email))
                            <li><a href="mailto:{{ $siteSettings->email }}">{{ $siteSettings->email }}</a></li>
                        @endif
                        @if (!empty($siteSettings->working_hours))
                            <li>{{ $siteSettings->working_hours }}</li>
                        @endif
                        @if (empty($siteSettings->address) && empty($siteSettings->phone) && empty($siteSettings->email))
                            <li>İletişim bilgileri yönetim panelinden eklenecektir.</li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} {{ $siteSettings->brand_name }}. Tüm hakları saklıdır.</span>
                <span>{{ $siteSettings->site_title }}</span>
            </div>
        </div>
    </footer>

    <div id="gallery-lightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Görsel Önizleme">
        <div class="lightbox-inner">
            <button id="lightbox-close" class="lightbox-close" type="button" aria-label="Kapat">&times;</button>
            <img id="lightbox-image" src="" alt="">
            <div class="lightbox-caption">
                <strong id="lightbox-title"></strong>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/motion.js') }}" defer></script>
</body>
</html>
