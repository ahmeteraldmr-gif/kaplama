@php
    $about = $source['home']['about'];
    $corpSec = $source['corporate_sections']['about'] ?? [];
    $hpCorp = $source['homepage_sections']['corporate'] ?? [];

    $aboutKicker = $corpSec['eyebrow'] ?? ($hpCorp['eyebrow'] ?? $about['kicker']);
    $aboutTitle = $corpSec['title'] ?? ($hpCorp['title'] ?? $about['title']);
    $aboutImage = $corpSec['image'] ?? ($hpCorp['image_path'] ?? $about['image']);
    $aboutParagraphs = ! empty($corpSec['paragraphs'])
        ? $corpSec['paragraphs']
        : ($about['paragraphs'] ?? []);
    $aboutFacts = ! empty($corpSec['items']) ? $corpSec['items'] : ($about['facts'] ?? []);
@endphp

<section id="kurumsal" class="dk-section dk-section-light">
    <div class="container">
        <div class="dk-split">
            <figure class="dk-split-media dk-reveal">
                <div class="dk-split-frame">
                    <img src="{{ asset($aboutImage) }}" alt="{{ $aboutTitle }}" loading="lazy" decoding="async">
                    <span class="dk-split-badge">ÜRETİM TESİSİMİZ</span>
                </div>
                <figcaption class="dk-split-caption">
                    {{ $source['company']['legal_name'] }} — {{ $source['company']['address'] }}
                </figcaption>
            </figure>

            <div class="dk-split-content dk-reveal">
                <span class="dk-split-eyebrow">{{ $aboutKicker }}</span>
                <h2 class="dk-heading-xl">{{ $aboutTitle }}</h2>

                <div class="dk-split-prose">
                    @foreach ($aboutParagraphs as $idx => $paragraph)
                        <p class="{{ $idx === 0 ? 'dk-split-lead' : 'dk-split-body' }}">{{ $paragraph }}</p>
                    @endforeach
                </div>

                @if (! empty($aboutFacts))
                    <div class="dk-split-meta-row">
                        @foreach ($aboutFacts as $fact)
                            <div class="dk-split-meta-item">
                                <span class="dk-split-meta-label">{{ $fact['label'] ?? ($fact['title'] ?? '') }}</span>
                                <span class="dk-split-meta-value">{{ $fact['value'] ?? ($fact['description'] ?? '') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="dk-split-actions">
                    <a href="{{ $hpCorp['cta_primary_url'] ?? route('about') }}" class="btn btn-accent btn-sm">
                        {{ $hpCorp['cta_primary_text'] ?? 'Hakkımızda Sayfasına Git' }} <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
