<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Yönetim Paneli') — DAS KAPLAMA</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/favicon-48.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/favicon-96.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div id="adm-backdrop" class="adm-backdrop" aria-hidden="true"></div>

    <div class="adm-shell">
        <aside id="adm-sidebar" class="adm-sidebar" aria-label="Yan Menü">
            <div class="adm-brand">
                <div>
                    <div class="adm-brand-title">DAS KAPLAMA</div>
                    <div class="adm-brand-sub">Yönetim Paneli</div>
                </div>
                <button type="button" id="adm-sidebar-close" class="adm-sidebar-close" aria-label="Menüyü Kapat">&times;</button>
            </div>

            <nav class="adm-nav" aria-label="Yönetim Menüsü">
                <a href="{{ route('admin.dashboard') }}" class="adm-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">Genel Bakış</a>
                <a href="{{ route('admin.homepage.index') }}" class="adm-nav-link {{ request()->routeIs('admin.homepage.*') ? 'is-active' : '' }}">Ana Sayfa &amp; Videolar</a>
                <a href="{{ route('admin.media.index') }}" class="adm-nav-link {{ request()->routeIs('admin.media.*') ? 'is-active' : '' }}">Medya Kütüphanesi</a>
                <a href="{{ route('admin.pages.index') }}" class="adm-nav-link {{ request()->routeIs('admin.pages.*') ? 'is-active' : '' }}">Sayfalar &amp; SEO</a>
                <a href="{{ route('admin.about.edit') }}" class="adm-nav-link {{ request()->routeIs('admin.about.*') ? 'is-active' : '' }}">Hakkımızda (Kurumsal Kimlik)</a>
                <a href="{{ route('admin.documents.index') }}" class="adm-nav-link {{ request()->routeIs('admin.documents.*') ? 'is-active' : '' }}">Belgeler &amp; Analiz Raporları</a>
                <a href="{{ route('admin.coatings.index') }}" class="adm-nav-link {{ request()->routeIs('admin.coatings.*') ? 'is-active' : '' }}">Kaplama Çeşitleri</a>
                <a href="{{ route('admin.sectors.index') }}" class="adm-nav-link {{ request()->routeIs('admin.sectors.*') ? 'is-active' : '' }}">Sektörler</a>
                <a href="{{ route('admin.gallery.index') }}" class="adm-nav-link {{ request()->routeIs('admin.gallery.*') ? 'is-active' : '' }}">Galeri Yönetimi</a>
                <a href="{{ route('admin.catalog.index') }}" class="adm-nav-link {{ request()->routeIs('admin.catalog.*') ? 'is-active' : '' }}">Dijital Katalog</a>
                <a href="{{ route('admin.settings.edit') }}" class="adm-nav-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">Site, Logo &amp; İletişim</a>
                <a href="{{ route('admin.design.edit') }}" class="adm-nav-link {{ request()->routeIs('admin.design.*') ? 'is-active' : '' }}">Renk &amp; Tema Ayarları</a>
                <a href="{{ route('admin.services.index') }}" class="adm-nav-link {{ request()->routeIs('admin.services.*') ? 'is-active' : '' }}">Hizmetler</a>
                <a href="{{ route('admin.projects.index') }}" class="adm-nav-link {{ request()->routeIs('admin.projects.*') ? 'is-active' : '' }}">Projeler &amp; Referanslar</a>
                <a href="{{ route('admin.messages.index') }}" class="adm-nav-link {{ request()->routeIs('admin.messages.*') ? 'is-active' : '' }}">Teklif &amp; Mesajlar</a>
                <a href="{{ route('admin.users.index') }}" class="adm-nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">Kullanıcı Yönetimi</a>
            </nav>

            <div class="adm-sidebar-footer">
                <a href="{{ route('home') }}" target="_blank" class="adm-btn adm-btn-outline" style="width: 100%;">Siteyi Görüntüle</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="adm-btn" style="width: 100%; background: rgba(255,255,255,0.08);">Çıkış Yap</button>
                </form>
            </div>
        </aside>

        <div class="adm-main">
            <header class="adm-topbar">
                <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                    <button type="button" id="adm-mobile-open" class="adm-btn adm-btn-outline adm-btn-sm adm-mobile-btn" aria-controls="adm-sidebar" aria-expanded="false">Menü</button>
                    <h1>@yield('page_title', 'Yönetim Paneli')</h1>
                </div>
                <span class="adm-topbar-user">{{ auth()->user()?->name }}</span>
            </header>

            <main class="adm-content">
                @if (session('success'))
                    <div class="adm-alert-success" role="status">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="adm-alert-error" role="alert">
                        <strong>Lütfen formu kontrol ediniz:</strong>
                        <ul style="margin: 6px 0 0; padding-left: 18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            var sidebar = document.getElementById('adm-sidebar');
            var backdrop = document.getElementById('adm-backdrop');
            var openBtn = document.getElementById('adm-mobile-open');
            var closeBtn = document.getElementById('adm-sidebar-close');

            function setSidebar(open) {
                if (!sidebar) {
                    return;
                }
                sidebar.classList.toggle('is-open', open);
                if (backdrop) {
                    backdrop.classList.toggle('is-open', open);
                }
                if (openBtn) {
                    openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                }
            }

            if (openBtn) {
                openBtn.addEventListener('click', function () {
                    setSidebar(!(sidebar && sidebar.classList.contains('is-open')));
                });
            }
            if (closeBtn) {
                closeBtn.addEventListener('click', function () {
                    setSidebar(false);
                });
            }
            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    setSidebar(false);
                });
            }
            if (sidebar) {
                sidebar.querySelectorAll('.adm-nav-link').forEach(function (link) {
                    link.addEventListener('click', function () {
                        setSidebar(false);
                    });
                });
            }
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    setSidebar(false);
                }
            });

            // Live local image preview on file inputs
            document.querySelectorAll('input[type="file"][accept*="image"]').forEach(function (input) {
                input.addEventListener('change', function () {
                    var existing = input.parentElement.querySelector('.adm-live-preview');
                    if (existing) {
                        existing.remove();
                    }
                    if (!input.files || !input.files.length) {
                        return;
                    }
                    var wrap = document.createElement('div');
                    wrap.className = 'adm-live-preview';
                    Array.prototype.slice.call(input.files, 0, 4).forEach(function (file) {
                        if (!file.type || file.type.indexOf('image/') !== 0) {
                            return;
                        }
                        var img = document.createElement('img');
                        img.src = URL.createObjectURL(file);
                        img.alt = file.name;
                        wrap.appendChild(img);
                    });
                    if (wrap.children.length > 0) {
                        input.insertAdjacentElement('afterend', wrap);
                    }
                });
            });
        })();
    </script>
</body>
</html>
