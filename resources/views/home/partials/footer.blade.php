@php
    $resolvedFooter = $source ?? app(\App\Services\SiteSourceResolver::class)->resolve();
    $company = $resolvedFooter['company'];
    $heroDesc = $resolvedFooter['home']['hero']['description'] ?? config('das_source.home.hero.description');

    $footerLinks = [
        ['label' => 'Ana Sayfa', 'href' => route('home')],
        ['label' => 'Hakkımızda', 'href' => route('about')],
        ['label' => 'Kaplama Çeşitleri', 'href' => route('coatings.index')],
        ['label' => 'Kaplama Teknolojileri', 'href' => route('technologies.index')],
        ['label' => 'Sektörler', 'href' => route('sectors.index')],
        ['label' => 'Galeri', 'href' => route('gallery.index')],
        ['label' => 'Katalog', 'href' => route('catalog.index')],
        ['label' => 'İletişim', 'href' => route('contact.index')],
    ];
@endphp

<footer class="dk-footer">
    <div class="container">
        <div class="dk-footer-grid">
            <div>
                <a href="{{ route('home') }}" class="dk-brand">
                    <span class="dk-brand-mark" aria-hidden="true" style="overflow: hidden; padding: 2px;">
                        <img src="{{ asset($company['logo_icon']) }}" alt="{{ $company['name'] }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 2px;">
                    </span>
                    <span class="dk-brand-wordmark">
                        <span class="dk-brand-name">{{ $company['name'] }}</span>
                        <span class="dk-brand-sub">{{ $company['legal_name'] }}</span>
                    </span>
                </a>
                <p class="dk-footer-desc">{{ $heroDesc }}</p>

                <div style="margin-top: 20px;">
                    <a href="{{ asset($company['certificate_pdf']) }}" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 12px; padding: 10px 14px; border: 1px solid var(--color-border-dark); border-radius: var(--radius-sm); background: rgba(255,255,255,0.03);">
                        <img src="{{ asset($company['certificate_image']) }}" alt="İŞLETME KAYIT BELGESİ" loading="lazy" decoding="async" style="width: 38px; height: 52px; object-fit: cover; border-radius: 3px;">
                        <div>
                            <strong style="display: block; color: var(--color-white); font-size: 0.82rem; letter-spacing: 0.06em;">İŞLETME KAYIT BELGESİ</strong>
                            <span style="font-size: 0.76rem; color: var(--color-accent);">Belgeyi Görüntüle (PDF) &rarr;</span>
                        </div>
                    </a>
                </div>
            </div>

            <div>
                <h3 class="dk-footer-title">Sayfalar</h3>
                <ul class="dk-footer-list">
                    @foreach ($footerLinks as $link)
                        <li><a href="{{ $link['href'] }}">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="dk-footer-title">ADRES VE İLETİŞİM</h3>
                <ul class="dk-footer-list">
                    <li>{{ $company['address'] }}</li>
                    <li><a href="mailto:{{ $company['email'] }}">{{ $company['email'] }}</a></li>
                    <li>
                        Satış Pazarlama:
                        <a href="tel:{{ $company['phone_href'] }}" style="color: var(--color-white); font-weight: 600;">{{ $company['phone'] }}</a>
                    </li>
                    <li>
                        <a href="{{ $company['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" style="color: var(--color-accent);">WhatsApp İletişim &rarr;</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="dk-footer-bottom">
            <span>{{ $company['copyright'] }}</span>
            <span>{{ $company['slogan'] ?? 'Yüzeylerde Yeni Bir Standart.' }} · {{ $company['legal_name'] }}</span>
        </div>
    </div>
</footer>

<nav id="dk-mobile-quickbar" class="dk-mobile-quickbar" aria-label="Hızlı İletişim Çubuğu">
    <a href="tel:{{ $company['phone_href'] }}" class="dk-qb-item">Ara</a>
    <a href="{{ $company['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="dk-qb-item">WhatsApp</a>
    <a href="{{ route('contact.index') }}" class="dk-qb-item dk-qb-accent">Teklif Al</a>
</nav>
