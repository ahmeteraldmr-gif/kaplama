@php
    $corpApproach = $source['corporate_sections']['approach'] ?? [];
    $hpApproach = $source['homepage_sections']['approach'] ?? [];
    $isHomeContext = $isHome ?? false;

    $isCorpVisible = array_key_exists('is_visible', $corpApproach) ? (bool) $corpApproach['is_visible'] : true;
    $isHpVisible = array_key_exists('is_visible', $hpApproach) ? (bool) $hpApproach['is_visible'] : true;
    $shouldRender = $isHomeContext ? ($isCorpVisible && $isHpVisible) : $isCorpVisible;

    $eyebrow = $corpApproach['eyebrow'] ?? ($hpApproach['eyebrow'] ?? 'ÜRETİM VE UYGULAMA DİSİPLİNİ');
    $title = $corpApproach['title'] ?? ($hpApproach['title'] ?? 'Her Yüzeyde, Doğru Uygulama.');
    $lead = $corpApproach['content'] ?? ($hpApproach['subtitle'] ?? 'Her kaplama uygulamasını parçanın özelliklerine ve ihtiyaçlarına göre değerlendiriyor; hazırlıktan son kontrole kadar tüm aşamalarda tutarlı ve kaliteli sonuç hedefliyoruz.');

    $defaultSteps = [
        [
            'number' => '01',
            'title' => 'İhtiyaç ve Yüzey Analizi',
            'description' => 'Parçanın kullanım koşulları ve kaplama ihtiyacının değerlendirilmesi.',
            'image' => null,
        ],
        [
            'number' => '02',
            'title' => 'Yüzey Hazırlığı',
            'description' => 'Uygulama öncesinde yüzeyin kaplama işlemine uygun hale getirilmesi.',
            'image' => null,
        ],
        [
            'number' => '03',
            'title' => 'Kaplama Uygulaması',
            'description' => 'Belirlenen kaplama türünün uygun uygulama süreciyle parçaya uygulanması.',
            'image' => null,
        ],
        [
            'number' => '04',
            'title' => 'Son Kontrol',
            'description' => 'Tamamlanan uygulamanın yüzey bütünlüğü ve kalite açısından kontrol edilmesi.',
            'image' => null,
        ],
    ];

    $stages = ! empty($corpApproach['items']) ? $corpApproach['items'] : $defaultSteps;
    $hasStageMedia = collect($stages)->contains(fn (array $s): bool => ! empty($s['image']));
@endphp

@if ($shouldRender)
    <section id="calisma-anlayisimiz" class="dk-section dk-process-band" aria-labelledby="calisma-anlayisi-baslik">
        <div class="container">
            <header class="dk-proc-head dk-reveal">
                <div class="dk-proc-head-main">
                    <span class="dk-proc-eyebrow">{{ $eyebrow }}</span>
                    <h2 id="calisma-anlayisi-baslik" class="dk-heading-xl dk-proc-title">{{ $title }}</h2>
                </div>
                @if (filled($lead))
                    <p class="dk-proc-lead">{{ $lead }}</p>
                @endif
            </header>

            <div class="dk-proc-flow dk-reveal {{ $hasStageMedia ? 'has-media' : 'is-typographic' }}" data-dk-process-flow>
                <div class="dk-proc-track" aria-hidden="true">
                    <span class="dk-proc-track-fill"></span>
                </div>

                <ol class="dk-proc-grid {{ $hasStageMedia ? 'has-media' : 'is-typographic' }}">
                    @foreach ($stages as $sIdx => $stage)
                        @php
                            $num = $stage['number'] ?? sprintf('%02d', $sIdx + 1);
                            $stageTitle = preg_replace('/^\d+\s*[·\-–]\s*/u', '', (string) ($stage['title'] ?? ''));
                            $stageDesc = (string) ($stage['description'] ?? '');
                            $stageImg = ! empty($stage['image']) ? asset($stage['image']) : null;
                        @endphp
                        <li class="dk-proc-stage dk-reveal" style="--dk-delay: {{ $sIdx * 90 }}ms;">
                            <div class="dk-proc-node-row">
                                <span class="dk-proc-node" aria-hidden="true">{{ $num }}</span>
                                <span class="dk-proc-step-code">AŞAMA {{ $num }}</span>
                                @if (! $loop->last)
                                    <span class="dk-proc-connector" aria-hidden="true"></span>
                                @endif
                            </div>

                            @if ($stageImg)
                                <figure class="dk-proc-media">
                                    <img src="{{ $stageImg }}" alt="{{ $stageTitle }}" loading="lazy" decoding="async">
                                    <span class="dk-proc-media-bar" aria-hidden="true"></span>
                                </figure>
                            @else
                                <div class="dk-proc-ghost-num" aria-hidden="true">{{ $num }}</div>
                            @endif

                            <div class="dk-proc-copy">
                                <h3 class="dk-proc-stage-title">{{ $stageTitle }}</h3>
                                <span class="dk-proc-rule" aria-hidden="true"></span>
                                <p class="dk-proc-stage-desc">{{ $stageDesc }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>
@endif
