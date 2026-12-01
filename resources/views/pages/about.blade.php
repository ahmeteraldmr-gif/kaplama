@extends('layouts.home')

@section('title', 'Hakkımızda — DAS KAPLAMA')
@section('meta_description', $source['home']['about']['paragraphs'][0] ?? '')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('content')
    @php
        $about = $source['home']['about'];
        $company = $source['company'];
    @endphp

    @include('home.partials.navbar')

    <main>
        <section class="pg-hero">
            <div class="container pg-hero-inner">
                <div class="pg-breadcrumb">
                    <a href="{{ route('home') }}">Ana Sayfa</a>
                    <span>/</span>
                    <span>Hakkımızda</span>
                </div>
                <h1 class="pg-title">Hakkımızda</h1>
                <p class="pg-subtitle">{{ $company['legal_name'] }}</p>
            </div>
        </section>

        <section class="pg-section pg-section-light">
            <div class="container">
                <div class="pg-two-col">
                    <div class="pg-card">
                        <span class="dk-kicker">{{ $company['legal_name'] }}</span>
                        <h2 class="dk-heading-xl" style="font-size: 2rem; margin-bottom: 22px;">{{ $about['title'] }}</h2>
                        <div class="pg-prose">
                            @foreach ($about['paragraphs'] as $p)
                                <p>{{ $p }}</p>
                            @endforeach
                        </div>
                    </div>

                    <div style="display: grid; gap: 24px;">
                        <div class="pg-card-dark">
                            <span class="dk-kicker">TESİS VE SERTİFİKA BİLGİLERİ</span>
                            <div class="dk-corporate-metrics" style="border-top-color: var(--color-border-dark); margin-top: 12px;">
                                @foreach ($about['facts'] as $fact)
                                    <div class="dk-metric-row" style="border-bottom-color: var(--color-border-dark);">
                                        <span class="dk-metric-label">{{ $fact['label'] }}</span>
                                        <span class="dk-metric-value" style="color: var(--color-white); text-align: right;">{{ $fact['value'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="pg-card" style="padding: 20px;">
                            <img src="{{ asset($company['logo_banner']) }}" alt="{{ $company['legal_name'] }}" style="width: 100%; border-radius: var(--radius-sm); margin-bottom: 16px;">
                            <a href="{{ asset($company['certificate_pdf']) }}" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-sm" style="width: 100%;">
                                İşletme Kayıt Belgesini İncele (PDF)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @include('home.partials.cta', ['source' => $source])
    </main>

    @include('home.partials.footer')
@endsection
