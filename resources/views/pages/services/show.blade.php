@extends('layouts.app')

@section('title', $service->seo_title ?: ($service->title . ' | DAS Kaplama'))
@section('meta_description', $service->seo_description ?: ($service->short_description ?: ($service->title . ' — DAS Kaplama endüstriyel kaplama hizmeti.')))

@section('content')
    @include('partials.page-header', [
        'title' => $service->title,
        'subtitle' => $service->short_description,
        'parentLabel' => 'Hizmetlerimiz',
        'parentUrl' => route('services.index'),
        'breadcrumb' => $service->title,
    ])

    <section class="section">
        <div class="container">
            <div class="about-grid">
                <div class="about-card">
                    @if (!empty($service->image_path))
                        <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->title }}" style="width: 100%; border-radius: var(--radius-card); margin-bottom: 24px; max-height: 420px; object-fit: cover;">
                    @endif

                    @if (!empty($service->category))
                        <span class="card-badge">{{ $service->category }}</span>
                    @endif
                    <h2 style="font-size: 1.65rem; margin-bottom: 14px;">{{ $service->title }}</h2>
                    <div style="color: var(--color-text-muted); white-space: pre-line;">{{ $service->description ?: $service->short_description }}</div>
                </div>

                <aside class="info-card">
                    <span class="section-kicker">Bilgi ve Teklif</span>
                    <h3 style="font-size: 1.35rem; margin: 4px 0 16px;">Bu Hizmet Hakkında Bilgi Alın</h3>

                    @if (!empty($service->specs) && is_array($service->specs))
                        <div style="display: grid; gap: 10px; margin-bottom: 22px;">
                            @foreach ($service->specs as $key => $val)
                                <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(255,255,255,0.16); padding-bottom: 8px;">
                                    <span style="color: rgba(255,255,255,0.7);">{{ $key }}</span>
                                    <strong>{{ $val }}</strong>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div style="display: grid; gap: 10px;">
                        <a href="{{ route('contact.index', ['konu' => $service->title]) }}" class="btn btn-primary">İletişime Geçin</a>
                        <a href="{{ route('services.index') }}" class="btn btn-outline-light">Tüm Hizmetler</a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @if ($relatedServices->isNotEmpty())
        <section class="section section-surface">
            <div class="container">
                <div class="section-header">
                    <div>
                        <span class="section-kicker">Diğer Çözümler</span>
                        <h2 class="section-title">Benzer Hizmetlerimiz</h2>
                    </div>
                </div>
                <div class="grid-3">
                    @foreach ($relatedServices as $item)
                        <article class="card">
                            <div class="card-body">
                                @if (!empty($item->category))
                                    <span class="card-badge">{{ $item->category }}</span>
                                @endif
                                <h3 class="card-title">{{ $item->title }}</h3>
                                <p class="card-text">{{ $item->short_description }}</p>
                                <a href="{{ route('services.show', $item->slug) }}" class="card-link">Detayları Gör &rarr;</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
