@php
    $about = $source['home']['about'];
@endphp

<section id="kurumsal" class="dk-section dk-section-light">
    <div class="container">
        <div class="dk-split">
            <figure class="dk-split-media dk-reveal">
                <div class="dk-split-frame">
                    <img src="{{ asset($about['image']) }}" alt="{{ $about['title'] }}" loading="lazy" decoding="async">
                    <span class="dk-split-badge">ÜRETİM TESİSİMİZ</span>
                </div>
                <figcaption class="dk-split-caption">
                    {{ $source['company']['legal_name'] }} — {{ $source['company']['address'] }}
                </figcaption>
            </figure>

            <div class="dk-split-content dk-reveal">
                <span class="dk-split-eyebrow">{{ $about['kicker'] }}</span>
                <h2 class="dk-heading-xl">{{ $about['title'] }}</h2>

                <div class="dk-split-prose">
                    @foreach ($about['paragraphs'] as $idx => $paragraph)
                        <p class="{{ $idx === 0 ? 'dk-split-lead' : 'dk-split-body' }}">{{ $paragraph }}</p>
                    @endforeach
                </div>

                @if (! empty($about['facts']))
                    <div class="dk-split-meta-row">
                        @foreach ($about['facts'] as $fact)
                            <div class="dk-split-meta-item">
                                <span class="dk-split-meta-label">{{ $fact['label'] }}</span>
                                <span class="dk-split-meta-value">{{ $fact['value'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="dk-split-actions">
                    <a href="{{ route('about') }}" class="btn btn-accent btn-sm">
                        Hakkımızda Sayfasına Git <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
