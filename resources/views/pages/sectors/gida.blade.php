@extends('layouts.home')

@section('title', 'Gıda Sanayi — GIDA EKİPMANLARI — DAS KAPLAMA')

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
                    <span>Gıda Sanayi</span>
                </div>
                <h1 class="pg-title">GIDA EKİPMANLARI</h1>
                <p class="pg-subtitle">{{ $source['sectors'][4]['description'] }}</p>
            </div>
        </section>

        <section class="pg-section pg-section-light">
            <div class="container">
                <div class="pg-photo-grid">
                    @foreach ($source['gallery']['gida'] as $idx => $img)
                        <figure class="pg-photo-card" style="margin: 0;">
                            <img src="{{ asset($img) }}" alt="GIDA EKİPMANLARI {{ $idx + 1 }}">
                            <span class="pg-photo-badge">GIDA</span>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        @include('home.partials.cta', ['source' => $source])
    </main>

    @include('home.partials.footer')
@endsection
