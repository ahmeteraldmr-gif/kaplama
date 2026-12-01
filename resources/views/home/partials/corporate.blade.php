@php
    $about = $source['home']['about'];
@endphp

<section id="kurumsal" class="dk-section dk-section-light">
    <div class="container">
        <div class="dk-corporate-grid">
            <div class="dk-corporate-left dk-reveal">
                <div>
                    <span class="dk-kicker">{{ $about['kicker'] }}</span>
                    <h2 class="dk-heading-xl">{{ $about['title'] }}</h2>
                </div>

                <div class="dk-corporate-metrics">
                    @foreach ($about['facts'] as $fact)
                        <div class="dk-metric-row">
                            <span class="dk-metric-label">{{ $fact['label'] }}</span>
                            <span class="dk-metric-value">{{ $fact['value'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div>
                    <a href="{{ route('about') }}" class="btn btn-accent btn-sm">Hakkımızda Sayfasına Git &rarr;</a>
                </div>
            </div>

            <div class="dk-corporate-right dk-reveal">
                @foreach ($about['paragraphs'] as $idx => $paragraph)
                    <p class="{{ $idx === 0 ? 'dk-corporate-lead' : 'dk-corporate-body' }}">{{ $paragraph }}</p>
                @endforeach

                <figure class="dk-corporate-figure">
                    <div class="dk-corporate-figure-frame">
                        <img src="{{ asset($about['image']) }}" alt="{{ $about['title'] }}" loading="lazy" decoding="async">
                    </div>
                    <figcaption class="dk-corporate-caption">{{ $source['company']['legal_name'] }} — {{ $source['company']['address'] }}</figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>
