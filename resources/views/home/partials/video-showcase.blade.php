@php
    $about = $source['home']['about'];
    $vs = $source['homepage_sections']['video_showcase'] ?? [];
    $vsEyebrow = $vs['eyebrow'] ?? 'ÜRETİM SÜRECİ & OTOMASYON';
    $vsTitle = $vs['title'] ?? 'Otomatik Tünel Sistem Kaplama Teknolojisi';
    $vsLead = $vs['subtitle'] ?? '500 m² kapalı alanda konumlanan otomatik tünel sistem yıkama, yakma, kumlama, püskürtme ve pişirme ünitelerimizle her parçada homojen yüzey kalitesi sağlıyoruz.';
    $vsBody = $vs['body'] ?? 'Günde 1.000 adet ekmek tavası ve 30 m² tekstil silindir yüzeyi kaplama kapasitemizle endüstriyel seri üretimde hız, tekrarlanabilirlik ve uzun ömürlü yapışmazlık sunuyoruz.';
    $vsPrimaryText = $vs['cta_primary_text'] ?? 'Tesisimizi İnceleyin';
    $vsPrimaryUrl = $vs['cta_primary_url'] ?? route('about');
    $vsSecondaryText = $vs['cta_secondary_text'] ?? 'Teklif İsteyin';
    $vsSecondaryUrl = $vs['cta_secondary_url'] ?? route('contact.index');
    $featurePoster = asset($vs['poster_path'] ?? 'images/corporate-process.jpg');
    $featureVideo = ! empty($vs['video_path']) ? asset($vs['video_path']) : null;
@endphp

<section id="uretim-hatti" class="dk-section dk-section-ice" aria-labelledby="uretim-hatti-baslik">
    <div class="container">
        <div class="dk-split">
            <figure class="dk-split-media dk-reveal">
                <div class="dk-split-frame dk-video-stage">
                    <img
                        src="{{ $featurePoster }}"
                        alt="DAS KAPLAMA Otomatik Kaplama Hattı"
                        class="dk-video-poster"
                        loading="lazy"
                        decoding="async"
                    >
                    @if ($featureVideo)
                        <video
                            class="dk-ambient-video dk-feature-video"
                            data-dk-ambient-video="feature"
                            poster="{{ $featurePoster }}"
                            muted
                            loop
                            playsinline
                            preload="metadata"
                            disablepictureinpicture
                            aria-hidden="true"
                        >
                            <source src="{{ $featureVideo }}" type="video/mp4">
                        </video>
                    @endif
                    <span class="dk-split-badge">OTOMATİK KAPLAMA HATTI</span>
                </div>
                <figcaption class="dk-split-caption">
                    Tesisimizde otomatik püskürtme ve pişirme hattında gerçekleştirilen gerçek uygulama görüntüsü.
                </figcaption>
            </figure>

            <div class="dk-split-content dk-reveal">
                <span class="dk-split-eyebrow">{{ $vsEyebrow }}</span>
                <h2 id="uretim-hatti-baslik" class="dk-heading-xl">{{ $vsTitle }}</h2>

                <div class="dk-split-prose">
                    <p class="dk-split-lead">{{ $vsLead }}</p>
                    @if (filled($vsBody))
                        <p class="dk-split-body">{{ $vsBody }}</p>
                    @endif
                </div>

                <div class="dk-split-meta-row">
                    <div class="dk-split-meta-item">
                        <span class="dk-split-meta-label">Günlük Kapasite</span>
                        <span class="dk-split-meta-value">1.000 Adet Tava / 30 m² Silindir</span>
                    </div>
                    <div class="dk-split-meta-item">
                        <span class="dk-split-meta-label">Maks. Parça Ölçüsü</span>
                        <span class="dk-split-meta-value">150 cm Çap · 2 m Boy · 2 Ton</span>
                    </div>
                </div>

                <div class="dk-split-actions">
                    <a href="{{ $vsPrimaryUrl }}" class="btn btn-accent btn-sm">
                        <span>{{ $vsPrimaryText }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ $vsSecondaryUrl }}" class="btn btn-outline-dark btn-sm">
                        <span>{{ $vsSecondaryText }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
