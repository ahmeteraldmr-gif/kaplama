@php
    $coatings = $source['coatings'];
    $intro = $source['home']['coatings_intro'];
@endphp

<section id="kaplama-teknolojileri" class="dk-section dk-section-dark">
    <div class="container">
        <div class="dk-section-header dk-reveal">
            <div>
                <span class="dk-kicker">KAPLAMA ÇEŞİTLERİMİZ</span>
                <h2 class="dk-heading-xl" style="color: var(--color-white);">KAPLAMA ÇEŞİTLERİMİZ</h2>
            </div>
            <div style="display: flex; flex-direction: column; gap: 14px; align-items: flex-start;">
                <p class="dk-section-header-desc">{{ $intro }}</p>
                <a href="{{ route('technologies.index') }}" class="btn btn-accent btn-sm">DEVAMI İÇİN TIKLA &rarr;</a>
            </div>
        </div>

        <div class="dk-coatings-grid">
            @foreach ($coatings as $coating)
                <article class="dk-coating-card dk-reveal">
                    <div class="dk-coating-media">
                        <span class="dk-coating-code">{{ $coating['number'] }}</span>
                        @if (!empty($coating['card_image']))
                            <img src="{{ asset($coating['card_image']) }}" alt="{{ $coating['name'] }}" loading="lazy" decoding="async">
                        @else
                            <div style="width: 100%; height: 100%; display: grid; place-items: center; background: var(--color-primary); color: var(--color-text-muted); font-family: var(--font-mono); font-size: 0.78rem; padding: 20px; text-align: center;">
                                Kaynak sitede görsel yer almamaktadır
                            </div>
                        @endif
                    </div>
                    <div class="dk-coating-body">
                        <h3 class="dk-coating-title">{{ $coating['list_title'] }}</h3>
                        <p class="dk-coating-desc">
                            {{ $coating['home_summary'] ?: 'Kaynak sitede bu kaplama çeşidi için açıklama metni yer almamaktadır.' }}
                        </p>
                        <a href="{{ route('technologies.index') }}#{{ $coating['anchor'] }}" class="dk-coating-link">
                            <span>Detay oku</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
