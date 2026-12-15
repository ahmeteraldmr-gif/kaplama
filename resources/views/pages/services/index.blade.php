@extends('layouts.app')

@section('title', $siteSettings->seo_services_title ?: 'Hizmetlerimiz | DAS Kaplama')
@section('meta_description', $siteSettings->seo_services_description ?: 'DAS Kaplama endüstriyel yüzey kaplama, kumlama, sprey uygulama ve teknik çözüm hizmetleri.')

@section('content')
    @include('partials.page-header', [
        'title' => $siteSettings->services_section_title ?: 'Hizmetlerimiz',
        'subtitle' => $siteSettings->services_section_subtitle,
    ])

    <section class="section">
        <div class="container">
            @if ($services->isNotEmpty())
                <div class="filter-bar" data-filter-group data-filter-target=".service-item" data-search-input="#service-search">
                    <div class="filter-pills">
                        <button type="button" class="filter-pill is-active" data-filter-value="all">Tümü</button>
                        @foreach ($categories as $category)
                            <button type="button" class="filter-pill" data-filter-value="{{ $category }}">{{ $category }}</button>
                        @endforeach
                    </div>
                    <input id="service-search" type="search" class="search-input" placeholder="Hizmet ara...">
                </div>

                <div class="grid-3">
                    @foreach ($services as $service)
                        <article class="card service-item"
                                 data-category="{{ $service->category ?? '' }}"
                                 data-search="{{ strtolower($service->title . ' ' . ($service->category ?? '') . ' ' . ($service->short_description ?? '')) }}">
                            <div class="card-media">
                                @if (!empty($service->image_path))
                                    <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->title }}">
                                @else
                                    <div class="card-media-placeholder" aria-hidden="true">
                                        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <path d="M12 2L20 6.5V17.5L12 22L4 17.5V6.5L12 2Z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body">
                                @if (!empty($service->category))
                                    <span class="card-badge">{{ $service->category }}</span>
                                @endif
                                <h2 class="card-title">{{ $service->title }}</h2>
                                @if (!empty($service->short_description))
                                    <p class="card-text">{{ $service->short_description }}</p>
                                @endif
                                <a href="{{ route('services.show', $service->slug) }}" class="card-link">Detayları Gör &rarr;</a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div data-filter-empty class="empty-state-box is-hidden" style="margin-top: 24px;">
                    <h3>Sonuç Bulunamadı</h3>
                    <p>Arama kriterinize uygun hizmet kaydı bulunamadı.</p>
                </div>
            @else
                <div class="empty-state-box">
                    <h3>Henüz Hizmet Eklenmedi</h3>
                    <p>Yönetim panelinden yeni hizmetler eklediğinizde burada kategorileri ve görselleriyle listelenecektir.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
