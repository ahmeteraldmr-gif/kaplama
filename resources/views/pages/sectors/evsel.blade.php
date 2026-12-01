@extends('layouts.home')

@section('title', 'EVSEL EKİPMANLAR — DAS KAPLAMA')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('content')
    @include('home.partials.navbar')

    <main>
        <section class="pg-hero">
            <div class="container pg-hero-inner">
                <div class="pg-breadcrumb">
                    <a href="{{ route('home') }}">Ana Sayfa</a>
                    <span>/</span>
                    <a href="{{ route('sectors.index') }}">Sektörler</a>
                    <span>/</span>
                    <span>EVSEL EKİPMANLAR</span>
                </div>
                <h1 class="pg-title">EVSEL EKİPMANLAR</h1>
                <p class="pg-subtitle">{{ $source['sectors'][2]['description'] }}</p>
            </div>
        </section>

        <section class="pg-section pg-section-light">
            <div class="container">
                <div class="dk-coatings-grid">
                    @foreach ($source['evsel_images'] as $idx => $img)
                        <figure class="pg-photo-card" style="aspect-ratio: 3 / 4; margin: 0;">
                            <img src="{{ asset($img) }}" alt="EVSEL EKİPMANLAR {{ $idx + 1 }}">
                            <span class="pg-photo-badge">EVSEL EKİPMANLAR</span>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        @include('home.partials.cta', ['source' => $source])
    </main>

    @include('home.partials.footer')
@endsection
