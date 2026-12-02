@php
    $coatings = $source['coatings'];
    $intro = $source['home']['coatings_intro'];
    $featuredCoatings = array_slice($coatings, 0, 3);
    $otherCoatings = array_slice($coatings, 3);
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

        <div class="dk-split-list is-dark" style="margin-bottom: 56px;">
            @foreach ($featuredCoatings as $idx => $coating)
                @php
                    $visual = $coating['card_image'] ?: $coating['banner_image'];
                @endphp
                <article class="dk-split dk-split-dark {{ $idx % 2 === 1 ? 'is-reversed' : '' }} dk-reveal">
                    <figure class="dk-split-media">
                        <div class="dk-split-frame is-wide">
                            @if (! empty($visual))
                                <img src="{{ asset($visual) }}" alt="{{ $coating['name'] }}" loading="lazy" decoding="async">
                            @endif
                            <span class="dk-split-badge">{{ $coating['number'] }} / {{ $coating['short_name'] }}</span>
                        </div>
                    </figure>

                    <div class="dk-split-content">
                        <span class="dk-split-eyebrow">{{ $coating['number'] }} / ÖNE ÇIKAN KAPLAMA</span>
                        <h3 class="dk-split-title">{{ $coating['list_title'] }}</h3>
                        <p class="dk-split-body">
                            {{ $coating['home_summary'] ?: 'Kaynak sitede bu kaplama çeşidi için açıklama metni yer almamaktadır.' }}
                        </p>

                        @if (! empty($coating['temperature_resistance']) || ! empty($coating['chemical_resistance']))
                            <div class="dk-split-meta-row">
                                @if (! empty($coating['temperature_resistance']))
                                    <div class="dk-split-meta-item">
                                        <span class="dk-split-meta-label">Sıcaklık Dayanımı</span>
                                        <span class="dk-split-meta-value">{{ \Illuminate\Support\Str::limit($coating['temperature_resistance'], 68) }}</span>
                                    </div>
                                @endif
                                @if (! empty($coating['chemical_resistance']))
                                    <div class="dk-split-meta-item">
                                        <span class="dk-split-meta-label">Kimyasal Dayanımı</span>
                                        <span class="dk-split-meta-value">{{ \Illuminate\Support\Str::limit($coating['chemical_resistance'], 68) }}</span>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="dk-split-actions">
                            <a href="{{ route('technologies.index') }}#{{ $coating['anchor'] }}" class="dk-coating-link">
                                <span>Detay oku</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                            <a href="{{ route('contact.index', ['konu' => $coating['name']]) }}" class="btn btn-outline-light btn-sm">
                                Teklif Al
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if (! empty($otherCoatings))
            <div class="dk-split-compact-grid">
                @foreach ($otherCoatings as $coating)
                    @php
                        $visual = $coating['card_image'] ?: $coating['banner_image'];
                    @endphp
                    <article class="dk-split-compact dk-reveal">
                        <div class="dk-split-compact-media">
                            @if (! empty($visual))
                                <img src="{{ asset($visual) }}" alt="{{ $coating['name'] }}" loading="lazy" decoding="async">
                            @endif
                        </div>
                        <div class="dk-split-compact-body">
                            <span class="dk-split-compact-num">{{ $coating['number'] }} / KAPLAMA</span>
                            <h3 class="dk-split-compact-title">{{ $coating['list_title'] }}</h3>
                            <p class="dk-split-compact-desc">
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
        @endif
    </div>
</section>
