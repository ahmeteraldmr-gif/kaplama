@php
    $company = $source['company'];
    $contactIntro = $source['contact']['intro'];
@endphp

<section id="iletisim" class="dk-cta-section">
    <div class="container dk-cta-inner dk-reveal">
        <div>
            <span class="dk-kicker">ADRES VE İLETİŞİM</span>
            <h2 class="dk-cta-title">{{ $company['legal_name'] }}</h2>
            <p class="dk-cta-subtitle">{{ $contactIntro }}</p>
            <div style="margin-top: 22px; display: grid; gap: 8px; color: var(--color-light); font-size: 0.96rem;">
                <div><strong>Adres:</strong> {{ $company['address'] }}</div>
                <div><strong>E-posta:</strong> <a href="mailto:{{ $company['email'] }}" style="color: #9CC8EC; font-weight: 600;">{{ $company['email'] }}</a></div>
                <div><strong>Satış Pazarlama:</strong> <a href="tel:{{ $company['phone_href'] }}" style="color: #9CC8EC; font-weight: 600;">{{ $company['phone'] }}</a></div>
            </div>
        </div>
        <div style="display: flex; flex-wrap: wrap; gap: 12px;">
            <a href="{{ route('contact.index') }}" class="btn btn-accent">
                İletişim &amp; Teklif Al
                <span aria-hidden="true">&rarr;</span>
            </a>
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-light">
                Katalog (PDF)
            </a>
        </div>
    </div>
</section>
