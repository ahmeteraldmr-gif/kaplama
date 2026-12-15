@extends('layouts.home')

@php
    $contactMeta = $source['pages']['iletisim'] ?? [];
@endphp
@section('title', $contactMeta['seo_title'] ?? 'İletişim ve Teklif Al | DAS Kaplama')
@section('meta_description', $contactMeta['seo_description'] ?? 'DAS Kaplama Beylikdüzü İstanbul üretim tesisi iletişim bilgileri, telefon, WhatsApp, konum haritası ve online teklif formu.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('content')
    @php
        $company = $source['company'];
        $queryTemp = request()->query('sicaklik');
        $queryPropsRaw = (string) request()->query('ihtiyac', '');
        $propLabels = [
            'yapismazlik' => 'Yapışmazlık',
            'kimyasal' => 'Kimyasal direnç',
            'surtunme' => 'Düşük sürtünme',
            'korozyon' => 'Korozyon koruması',
            'gida' => 'Gıda teması',
        ];
        $selectedPropLabels = collect(explode(',', $queryPropsRaw))
            ->map(fn (string $key): ?string => $propLabels[trim($key)] ?? null)
            ->filter()
            ->values()
            ->all();

        $defaultTopic = request()->query('konu', '');
        if ($defaultTopic === '' && ($queryTemp || $selectedPropLabels !== [])) {
            $defaultTopic = $queryTemp
                ? 'Kaplama Teklifi (+' . (int) $queryTemp . ' °C)'
                : 'Kaplama Seçimi & Teklif Talebi';
        }
        $selectedTopic = old('subject', old('coating_interest', $defaultTopic));

        $defaultMessage = '';
        if ($queryTemp || $selectedPropLabels !== []) {
            $parts = [];
            if ($queryTemp) {
                $parts[] = 'Çalışma sıcaklığı: +' . (int) $queryTemp . ' °C';
            }
            if ($selectedPropLabels !== []) {
                $parts[] = 'Beklenen özellikler: ' . implode(', ', $selectedPropLabels);
            }
            $defaultMessage = "Merhaba,\n" . implode("\n", $parts) . "\n\nBu kriterlere uygun kaplama önerisi ve teklif talep ediyorum.";
        }
        $prefilledMessage = old('message', $defaultMessage);
    @endphp

    @include('home.partials.navbar')

    <main>
        <section class="pg-hero">
            <div class="container pg-hero-inner">
                <div class="pg-breadcrumb">
                    <a href="{{ route('home') }}">Ana Sayfa</a>
                    <span>/</span>
                    <span>İletişim</span>
                </div>
                <h1 class="pg-title">İletişim</h1>
                <p class="pg-subtitle">{{ $source['contact']['intro'] }}</p>
            </div>
        </section>

        <section class="pg-section pg-section-light">
            <div class="container">
                <div class="pg-two-col">
                    <aside class="pg-card-dark">
                        <span class="dk-kicker">ADRES VE İLETİŞİM</span>
                        <h2 style="font-size: 1.55rem; color: var(--color-white); margin-bottom: 6px;">{{ $company['legal_name'] }}</h2>

                        <div class="pg-info-list">
                            <div>
                                <span class="pg-info-label">Adres</span>
                                <span class="pg-info-val">{{ $company['address'] }}</span>
                            </div>

                            <div>
                                <span class="pg-info-label">E-Posta</span>
                                <a href="mailto:{{ $company['email'] }}" class="pg-info-val" style="color: #9CC8EC; font-weight: 600;">{{ $company['email'] }}</a>
                            </div>

                            <div>
                                <span class="pg-info-label">Satış Pazarlama</span>
                                <a href="tel:{{ $company['phone_href'] }}" class="pg-info-val" style="font-weight: 600;">{{ $company['phone'] }}</a>
                            </div>
                        </div>

                        <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 22px;">
                            <a href="tel:{{ $company['phone_href'] }}" class="btn btn-accent btn-sm">Telefon ile Ara</a>
                            <a href="{{ $company['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm">WhatsApp</a>
                        </div>

                        <iframe
                            class="pg-map-frame"
                            loading="lazy"
                            title="Das Kaplama Konum Haritası"
                            src="https://maps.google.com/maps?q={{ $company['map_coords'] }}&z=15&output=embed">
                        </iframe>
                    </aside>

                    <div class="pg-card">
                        <span class="dk-kicker">İLETİŞİM FORMU</span>
                        <h2 style="font-size: 1.65rem; margin-bottom: 10px;">Bize Mesaj Gönderin</h2>
                        <p style="color: #4b5563; margin-bottom: 24px;">{{ $source['contact']['intro'] }}</p>

                        @if (session('contact_success'))
                            <div class="pg-alert-success" role="status">
                                {{ session('contact_success') }}
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" novalidate>
                            @csrf
                            <div class="pg-form-grid">
                                <div class="pg-form-group">
                                    <label for="name" class="pg-label">Adınız *</label>
                                    <input id="name" name="name" type="text" value="{{ old('name') }}" class="pg-input" required>
                                    @error('name')
                                        <span class="pg-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="pg-form-group">
                                    <label for="email" class="pg-label">E-posta adresiniz *</label>
                                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="pg-input" required>
                                    @error('email')
                                        <span class="pg-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="pg-form-group">
                                    <label for="phone" class="pg-label">Telefon</label>
                                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="pg-input">
                                    @error('phone')
                                        <span class="pg-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="pg-form-group">
                                    <label for="subject" class="pg-label">Konu</label>
                                    <input id="subject" name="subject" type="text" value="{{ $selectedTopic }}" class="pg-input">
                                    @error('subject')
                                        <span class="pg-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="pg-form-group pg-form-full">
                                    <label for="message" class="pg-label">Mesajınız *</label>
                                    <textarea id="message" name="message" rows="5" class="pg-input" required>{{ $prefilledMessage }}</textarea>
                                    @error('message')
                                        <span class="pg-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div style="margin-top: 22px; display: flex; justify-content: flex-end;">
                                <button type="submit" class="btn btn-accent">Mesajı Gönder &rarr;</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('home.partials.footer')
@endsection
