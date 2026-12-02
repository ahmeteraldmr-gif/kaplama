@extends('layouts.home')

@section('title', filled($siteSettings?->seo_home_title) ? $siteSettings->seo_home_title : 'DAS KAPLAMA | Endüstriyel Kaplama Teknolojileri')
@section('meta_description', filled($siteSettings?->seo_home_description) ? $siteSettings->seo_home_description : $source['home']['hero']['description'])

@section('content')
    @include('home.partials.navbar')

    <main>
        @include('home.partials.hero', ['source' => $source])
        @include('home.partials.corporate', ['source' => $source])
        @include('home.partials.coatings', ['source' => $source])
        @include('home.partials.sectors', ['source' => $source])
        @include('home.partials.gallery', ['source' => $source])
        @include('home.partials.cta', ['source' => $source])
    </main>

    @include('home.partials.footer')
@endsection
