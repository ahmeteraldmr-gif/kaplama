@php
    $gida = $source['gallery']['gida'] ?? [];
    $endustriyel = $source['gallery']['endustriyel'] ?? [];

    $featuredGallery = array_values(array_filter([
        isset($gida[0]) ? ['size' => 'wide', 'image' => $gida[0], 'category' => 'GIDA', 'title' => 'Gıda Endüstrisi Kaplama Uygulamaları'] : null,
        isset($endustriyel[6]) ? ['size' => 'tall', 'image' => $endustriyel[6], 'category' => 'ENDÜSTRİYEL', 'title' => 'Endüstriyel Yüzey Uygulamaları'] : (isset($endustriyel[0]) ? ['size' => 'tall', 'image' => $endustriyel[0], 'category' => 'ENDÜSTRİYEL', 'title' => 'Endüstriyel Yüzey Uygulamaları'] : null),
        isset($endustriyel[5]) ? ['size' => 'standard', 'image' => $endustriyel[5], 'category' => 'ENDÜSTRİYEL', 'title' => 'Mutfak & Pişirme Ekipmanları'] : null,
        isset($endustriyel[0]) ? ['size' => 'standard', 'image' => $endustriyel[0], 'category' => 'ENDÜSTRİYEL', 'title' => 'Granit Kaplama Uygulaması'] : null,
        isset($gida[2]) ? ['size' => 'wide', 'image' => $gida[2], 'category' => 'GIDA', 'title' => 'Endüstriyel Gıda Ekipmanları'] : (isset($gida[1]) ? ['size' => 'wide', 'image' => $gida[1], 'category' => 'GIDA', 'title' => 'Endüstriyel Gıda Ekipmanları'] : null),
    ]));
@endphp

<section id="uygulamalar" class="dk-section dk-section-gray">
    <div class="container">
        <div class="dk-section-header dk-reveal">
            <div>
                <span class="dk-kicker">GALERİ</span>
                <h2 class="dk-heading-xl">FOTOĞRAF GALERİSİ</h2>
            </div>
            <a href="{{ route('gallery.index') }}" class="btn btn-accent btn-sm">Tüm Fotoğraf Galerisi ({{ count($gida) + count($endustriyel) }}) &rarr;</a>
        </div>

        <div class="dk-gallery-grid">
            @foreach ($featuredGallery as $item)
                @php
                    $sizeClass = match ($item['size']) {
                        'wide' => 'is-wide',
                        'tall' => 'is-tall',
                        default => '',
                    };
                @endphp
                <figure class="dk-gallery-item {{ $sizeClass }} dk-reveal" style="margin: 0;">
                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" loading="lazy" decoding="async">
                    <figcaption class="dk-gallery-overlay">
                        <span class="dk-gallery-cat">{{ $item['category'] }}</span>
                        <h3 class="dk-gallery-title">{{ $item['title'] }}</h3>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
