@extends('layouts.app')

@section('title', $siteSettings->seo_projects_title ?: 'Projelerimiz ve Referanslarımız | DAS Kaplama')
@section('meta_description', $siteSettings->seo_projects_description ?: 'DAS Kaplama tarafından tamamlanan endüstriyel PTFE, PFA, FEP ve Rilsan kaplama proje ve uygulama referansları.')

@section('content')
    @include('partials.page-header', [
        'title' => $siteSettings->projects_section_title ?: 'Projelerimiz ve Referanslarımız',
        'subtitle' => $siteSettings->projects_section_subtitle,
    ])

    <section class="section">
        <div class="container">
            @if ($projects->isNotEmpty())
                <div class="filter-bar" data-filter-group data-filter-target=".project-item" data-search-input="#project-search">
                    <div class="filter-pills">
                        <button type="button" class="filter-pill is-active" data-filter-value="all">Tümü</button>
                        @foreach ($categories as $category)
                            <button type="button" class="filter-pill" data-filter-value="{{ $category }}">{{ $category }}</button>
                        @endforeach
                    </div>
                    <input id="project-search" type="search" class="search-input" placeholder="Proje veya referans ara...">
                </div>

                <div class="grid-3">
                    @foreach ($projects as $project)
                        <article class="card project-item"
                                 data-category="{{ $project->category ?? '' }}"
                                 data-search="{{ strtolower($project->title . ' ' . ($project->client_name ?? '') . ' ' . ($project->category ?? '')) }}">
                            <div class="card-media">
                                @if (!empty($project->cover_image_path))
                                    <img src="{{ asset('storage/' . $project->cover_image_path) }}" alt="{{ $project->title }}">
                                @else
                                    <div class="card-media-placeholder" aria-hidden="true">
                                        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <rect width="18" height="14" x="3" y="5" rx="2"/>
                                            <circle cx="8.5" cy="10.5" r="1.5"/>
                                            <path d="m21 15-5-5L5 21"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body">
                                @if (!empty($project->category))
                                    <span class="card-badge">{{ $project->category }}</span>
                                @endif
                                <h2 class="card-title">{{ $project->title }}</h2>
                                @if (!empty($project->summary))
                                    <p class="card-text">{{ $project->summary }}</p>
                                @endif
                                <a href="{{ route('projects.show', $project->slug) }}" class="card-link">Proje Detayı &rarr;</a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div data-filter-empty class="empty-state-box is-hidden" style="margin-top: 24px;">
                    <h3>Sonuç Bulunamadı</h3>
                    <p>Arama kriterinize uygun proje bulunamadı.</p>
                </div>
            @elseif ($galleryImages->isEmpty())
                <div class="empty-state-box">
                    <h3>Henüz Proje Eklenmedi</h3>
                    <p>Yönetim panelinden proje ve referans görselleri eklediğinizde burada görüntülenecektir.</p>
                </div>
            @endif

            @if ($galleryImages->isNotEmpty())
                <div style="margin-top: 56px;">
                    <div class="section-header">
                        <div>
                            <span class="section-kicker">Görsel Galeri</span>
                            <h2 class="section-title">Uygulama Galerisi</h2>
                        </div>
                    </div>
                    <div class="grid-4">
                        @foreach ($galleryImages as $image)
                            <div class="gallery-card"
                                 data-lightbox-src="{{ $image->imageUrl() }}"
                                 data-lightbox-title="{{ $image->title ?: ($image->project?->title ?: $siteSettings->brand_name) }}">
                                <img src="{{ $image->imageUrl() }}" alt="{{ $image->title ?: 'Galeri görseli' }}" loading="lazy" decoding="async">
                                <div class="gallery-overlay">
                                    @if (!empty($image->project?->title))
                                        <span>{{ $image->project->title }}</span>
                                    @endif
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
