@php
    $sectors = $source['sectors'];
@endphp

<section id="uzmanlik-alanlari" class="dk-section dk-section-light">
    <div class="container">
        <div class="dk-section-header dk-reveal">
            <div>
                <span class="dk-kicker">SEKTÖRLER</span>
                <h2 class="dk-heading-xl">Kaplamaların kullanıldığı uygulama alanları</h2>
            </div>
            <a href="{{ route('sectors.index') }}" class="btn btn-accent btn-sm">Tüm Sektörler &rarr;</a>
        </div>

        <div class="dk-sectors-showcase dk-reveal">
            <div class="dk-sector-list" role="tablist" aria-label="Sektörler">
                @foreach ($sectors as $index => $sector)
                    <button type="button"
                            class="dk-sector-trigger {{ $index === 0 ? 'is-active' : '' }}"
                            data-sector-index="{{ $index }}"
                            role="tab"
                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                        <span class="dk-sector-num">{{ $sector['number'] }}</span>
                        <span class="dk-sector-name">{{ $sector['name'] }}</span>
                        <span class="dk-sector-arrow" aria-hidden="true">&rarr;</span>
                    </button>
                @endforeach
            </div>

            <div class="dk-sector-stage">
                @foreach ($sectors as $index => $sector)
                    <div class="dk-sector-panel {{ $index === 0 ? 'is-active' : '' }}" data-sector-panel="{{ $index }}">
                        <img src="{{ asset($sector['image']) }}" alt="{{ $sector['name'] }}" loading="lazy" decoding="async">
                        <div class="dk-sector-panel-scrim">
                            <span class="dk-sector-panel-tag">{{ $sector['number'] }} / {{ strtoupper($sector['name']) }}</span>
                            <h3 class="dk-sector-panel-title">{{ $sector['name'] }}</h3>
                            @if (!empty($sector['description']))
                                <p class="dk-sector-panel-desc">{{ $sector['description'] }}</p>
                            @endif
                            @if (!empty($sector['slug']))
                                <div style="margin-top: 16px;">
                                    <a href="{{ url('/' . $sector['slug']) }}" class="btn btn-accent btn-sm">Sayfaya Git &rarr;</a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
