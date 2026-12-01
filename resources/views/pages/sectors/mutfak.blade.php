@extends('layouts.home')

@section('title', 'MUTFAK EKİPMANLARI — DAS KAPLAMA')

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
                    <span>MUTFAK EKİPMANLARI</span>
                </div>
                <h1 class="pg-title">MUTFAK EKİPMANLARI</h1>
                <p class="pg-subtitle">{{ $source['sectors'][5]['description'] }}</p>
            </div>
        </section>

        <section class="pg-section pg-section-light">
            <div class="container">
                <div class="pg-card">
                    <span class="dk-kicker">MUTFAK EKİPMANLARI</span>
                    <h2 style="font-size: 1.65rem; margin-bottom: 14px;">MUTFAK EKİPMANLARI</h2>
                    <p style="color: #4b5563; margin: 0 0 22px;">{{ $source['sectors'][5]['description'] }}</p>
                    <a href="{{ route('gallery.index') }}" class="btn btn-accent btn-sm">Fotoğraf Galerisini İncele &rarr;</a>
                </div>
            </div>
        </section>

        @include('home.partials.cta', ['source' => $source])
    </main>

    @include('home.partials.footer')
@endsection
