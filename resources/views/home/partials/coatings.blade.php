@php
    $coatings = $source['coatings'] ?? [];
    $selectorDefaults = config('das_source.coating_selector', []);

    $directoryItems = collect($coatings)
        ->map(function (array $coating) use ($selectorDefaults): array {
            $anchor = $coating['anchor'] ?? '';
            $meta = $coating['selector'] ?? ($selectorDefaults[$anchor] ?? []);

            return [
                'slug' => $coating['slug'] ?? '',
                'anchor' => $anchor,
                'order' => $meta['order'] ?? 99,
                'display_name' => $meta['display_name'] ?? ($coating['short_name'] ?? $coating['name']),
                'chemical_name' => $meta['chemical_name'] ?? ($coating['name'] ?? ''),
                'short_desc' => $meta['short_desc'] ?? \Illuminate\Support\Str::limit((string) ($coating['home_summary'] ?? ''), 105),
                'max_temp_c' => $meta['max_temp_c'] ?? null,
                'props' => $meta['props'] ?? [],
            ];
        })
        ->sortBy('order')
        ->values()
        ->all();

    $propertyFilters = [
        'yapismazlik' => 'Yapışmazlık',
        'kimyasal' => 'Kimyasal direnç',
        'surtunme' => 'Düşük sürtünme',
        'korozyon' => 'Korozyon koruması',
        'gida' => 'Gıda teması',
    ];
@endphp

<section id="kaplama-teknolojileri" class="dk-section dk-coatings-dir" aria-labelledby="kaplamalar-baslik">
    <div class="container">
        <div class="dk-dir-top dk-reveal">
            <div>
                <h2 id="kaplamalar-baslik" class="dk-dir-heading">Kaplamalar</h2>
            </div>
            <div class="dk-dir-intro">
                <p>
                    Parçanızın göreceği çalışma sıcaklığını ve ondan beklediğiniz özelliği seçin, uygun kaplamalar anında öne çıksın. Kesin seçimi çalışma ortamınızı dinledikten sonra birlikte yaparız.
                </p>
                <a href="{{ route('technologies.index') }}" class="dk-coating-link dk-dir-compare-link">
                    <span>Karşılaştırma &amp; teknik detaylar</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>

        <div class="dk-dir-grid">
            <aside id="dk-coating-filter" class="dk-dir-sidebar dk-reveal" aria-label="Kaplama Seçim ve Filtreleme">
                <div class="dk-dir-control-group">
                    <label for="dk-temp-slider" class="dk-dir-label">Çalışma sıcaklığı</label>
                    <div id="dk-temp-value" class="dk-dir-temp-readout">+20 °C</div>
                    <input
                        id="dk-temp-slider"
                        class="dk-dir-slider"
                        type="range"
                        min="20"
                        max="300"
                        step="10"
                        value="20"
                        aria-label="Çalışma sıcaklığı seçimi"
                    >
                    <div class="dk-dir-ticks" aria-hidden="true">
                        <span>20</span>
                        <span>150</span>
                        <span>300 °C</span>
                    </div>
                </div>

                <div class="dk-dir-control-group">
                    <span class="dk-dir-label">Beklenen özellik</span>
                    <div class="dk-dir-props" role="group" aria-label="Beklenen özellik filtreleri">
                        @foreach ($propertyFilters as $propKey => $propLabel)
                            <button
                                type="button"
                                class="dk-dir-prop-btn"
                                data-prop="{{ $propKey }}"
                                aria-pressed="false"
                            >
                                {{ $propLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="dk-dir-footer">
                    <p id="dk-filter-summary" class="dk-dir-status" role="status" aria-live="polite">
                        Tüm kaplamalar listede.
                    </p>

                    <a
                        id="dk-filter-quote-link"
                        href="{{ route('contact.index') }}"
                        data-base-url="{{ route('contact.index') }}"
                        class="btn btn-accent dk-dir-cta"
                    >
                        <span>Bu bilgilerle teklif isteyin</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                    <button type="button" id="dk-filter-reset" class="dk-dir-reset">
                        Tüm kaplamaları listele
                    </button>
                </div>
            </aside>

            <div class="dk-dir-list-wrap">
                <div id="dk-dir-empty" class="dk-dir-empty" hidden>
                    <strong>Seçilen kriterlerle doğrudan eşleşen bir kaplama bulunamadı.</strong>
                    <p>Filtreleri sıfırlayabilir veya çalışma koşullarınızı teknik ekibimizle paylaşarak özel kaplama önerisi alabilirsiniz.</p>
                </div>

                <ul class="dk-dir-list" aria-label="Kaplama Çeşitleri Listesi">
                    @foreach ($directoryItems as $item)
                        <li
                            class="dk-dir-item"
                            data-coating-item="{{ $item['anchor'] }}"
                            @if ($item['max_temp_c'] !== null) data-max-temp="{{ $item['max_temp_c'] }}" @endif
                            data-props="{{ implode(',', $item['props']) }}"
                        >
                            <a href="{{ route('coatings.show', $item['slug']) }}" class="dk-dir-row">
                                <span class="dk-dir-name">{{ $item['display_name'] }}</span>

                                <span class="dk-dir-desc-col">
                                    <strong class="dk-dir-chem">{{ $item['chemical_name'] }}</strong>
                                    <span class="dk-dir-summary">{{ $item['short_desc'] }}</span>
                                </span>

                                <span class="dk-dir-temp-col">
                                    @if ($item['max_temp_c'] !== null)
                                        <span class="dk-dir-temp-num">+{{ $item['max_temp_c'] }} °C</span>
                                    @else
                                        <span class="dk-dir-temp-ask">değeri için<br>bize sorun</span>
                                    @endif
                                </span>

                                <span class="dk-dir-arrow" aria-hidden="true">&rarr;</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
