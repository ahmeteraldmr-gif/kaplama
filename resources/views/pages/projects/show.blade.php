@extends('layouts.app')

@section('title', $project->seo_title ?: ($project->title . ' | DAS Kaplama'))
@section('meta_description', $project->seo_description ?: ($project->summary ?: ($project->title . ' — DAS Kaplama uygulama referansı.')))

@section('content')
    @include('partials.page-header', [
        'title' => $project->title,
        'subtitle' => $project->summary,
        'parentLabel' => 'Projelerimiz',
        'parentUrl' => route('projects.index'),
        'breadcrumb' => $project->title,
    ])

    <section class="section">
        <div class="container">
            <div class="about-grid">
                <div class="about-card">
                    @if (!empty($project->cover_image_path))
                        <img src="{{ asset('storage/' . $project->cover_image_path) }}" alt="{{ $project->title }}" style="width: 100%; border-radius: var(--radius-card); margin-bottom: 24px; max-height: 440px; object-fit: cover;">
                    @endif

                    @if (!empty($project->category))
                        <span class="card-badge">{{ $project->category }}</span>
                    @endif
                    <h2 style="font-size: 1.65rem; margin-bottom: 14px;">Proje Detayları</h2>
                    <div style="color: var(--color-text-muted); white-space: pre-line;">{{ $project->description ?: $project->summary }}</div>
                </div>

                <aside class="info-card">
                    <span class="section-kicker">Referans Bilgileri</span>
                    <h3 style="font-size: 1.35rem; margin: 4px 0 18px;">Proje Künyesi</h3>

                    <div style="display: grid; gap: 12px; margin-bottom: 24px;">
                        @if (!empty($project->client_name))
                            <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(255,255,255,0.16); padding-bottom: 8px;">
                                <span style="color: rgba(255,255,255,0.7);">Müşteri / Kurum</span>
                                <strong>{{ $project->client_name }}</strong>
                            </div>
                        @endif
                        @if (!empty($project->location))
                            <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(255,255,255,0.16); padding-bottom: 8px;">
                                <span style="color: rgba(255,255,255,0.7);">Lokasyon</span>
                                <strong>{{ $project->location }}</strong>
                            </div>
                        @endif
                        @if (!empty($project->completion_year))
                            <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(255,255,255,0.16); padding-bottom: 8px;">
                                <span style="color: rgba(255,255,255,0.7);">Yıl</span>
                                <strong>{{ $project->completion_year }}</strong>
                            </div>
                        @endif
                    </div>

                    <div style="display: grid; gap: 10px;">
                        <a href="{{ route('contact.index', ['konu' => $project->title]) }}" class="btn btn-primary">Benzer Proje İçin İletişim</a>
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-light">Tüm Projeler</a>
                    </div>
                </aside>
            </div>

            @if ($project->galleryImages->isNotEmpty())
                <div style="margin-top: 48px;">
                    <h3 style="font-size: 1.45rem; margin-bottom: 20px;">Proje Galerisi</h3>
                    <div class="grid-4">
                        @foreach ($project->galleryImages as $image)
                            <div class="gallery-card"
                                 data-lightbox-src="{{ $image->imageUrl() }}"
                                 data-lightbox-title="{{ $image->title ?: $project->title }}">
                                <img src="{{ $image->imageUrl() }}" alt="{{ $image->title ?: $project->title }}" loading="lazy" decoding="async">
                                <div class="gallery-overlay">
                                    @if (!empty($image->title))
                                        <h3>{{ $image->title }}</h3>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
