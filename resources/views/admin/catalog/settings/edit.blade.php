@extends('admin.layouts.app')

@section('title', 'Katalog Görünüm ve PDF Ayarları')
@section('page_title', 'Katalog Görünüm ve PDF Yönetimi')

@section('content')
    <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; align-items: center; margin-bottom: 22px;">
        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
            <a href="{{ route('admin.catalog.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">Ürünler & İçerikler</a>
            <a href="{{ route('admin.catalog.categories.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">Kategoriler</a>
            <a href="{{ route('admin.catalog.settings.edit') }}" class="adm-btn adm-btn-sm">PDF & Görünüm Ayarları</a>
        </div>
        <a href="{{ route('catalog.index') }}" target="_blank" class="adm-btn adm-btn-outline adm-btn-sm">Kataloğu Gör ↗</a>
    </div>

    <form action="{{ route('admin.catalog.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="adm-card">
            <h2 class="adm-card-title">Katalog Görünüm Ayarları</h2>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="hero_eyebrow" class="adm-label">Üst Rozet / Etiket *</label>
                    <input id="hero_eyebrow" name="hero_eyebrow" type="text" class="adm-input" value="{{ old('hero_eyebrow', $settings->hero_eyebrow) }}" required>
                </div>
                <div class="adm-field">
                    <label for="hero_title" class="adm-label">Katalog Ana Başlığı *</label>
                    <input id="hero_title" name="hero_title" type="text" class="adm-input" value="{{ old('hero_title', $settings->hero_title) }}" required>
                </div>
            </div>

            <div class="adm-field">
                <label for="hero_description" class="adm-label">Katalog Açıklaması</label>
                <textarea id="hero_description" name="hero_description" rows="3" class="adm-textarea">{{ old('hero_description', $settings->hero_description) }}</textarea>
            </div>

            <div class="adm-field">
                <label for="hero_image" class="adm-label">Hero Arka Plan Görseli (JPG, PNG, WebP)</label>
                <input id="hero_image" name="hero_image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                @if ($settings->heroImageUrl())
                    <div style="display: flex; align-items: center; gap: 12px; margin-top: 8px;">
                        <img src="{{ $settings->heroImageUrl() }}" alt="" style="height: 54px; border-radius: 6px; border: 1px solid var(--adm-border);">
                        <label style="font-size: 0.84rem; display: inline-flex; align-items: center; gap: 6px;">
                            <input type="checkbox" name="remove_hero_image" value="1"> Varsayılan görsele dön
                        </label>
                    </div>
                @endif
            </div>
        </div>

        <div class="adm-card">
            <h2 class="adm-card-title">PDF Dosyası ve İndirme Yönetimi</h2>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="pdf" class="adm-label">Katalog PDF Yükle / Değiştir (Maks. 30 MB)</label>
                    <input id="pdf" name="pdf" type="file" accept="application/pdf,.pdf" class="adm-input">
                    @if ($settings->pdfUrl())
                        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin-top: 8px;">
                            <a href="{{ $settings->pdfUrl() }}" target="_blank" class="adm-btn adm-btn-outline adm-btn-sm">
                                Mevcut PDF'yi Aç ({{ $settings->pdf_filename }}) ↗
                            </a>
                            <label style="font-size: 0.84rem; display: inline-flex; align-items: center; gap: 6px; color: var(--adm-danger);">
                                <input type="checkbox" name="remove_pdf" value="1"> Mevcut PDF'yi kaldır
                            </label>
                        </div>
                    @else
                        <small style="color: var(--adm-muted); margin-top: 4px;">Şu anda yüklü bir PDF dosyası bulunmuyor.</small>
                    @endif
                </div>

                <div>
                    <div class="adm-field">
                        <label for="pdf_filename" class="adm-label">İndirme Dosya Adı *</label>
                        <input id="pdf_filename" name="pdf_filename" type="text" class="adm-input" value="{{ old('pdf_filename', $settings->pdf_filename) }}" required>
                    </div>
                    <div class="adm-field">
                        <label for="pdf_button_text" class="adm-label">İndirme Butonu Metni *</label>
                        <input id="pdf_button_text" name="pdf_button_text" type="text" class="adm-input" value="{{ old('pdf_button_text', $settings->pdf_button_text) }}" required>
                    </div>
                </div>
            </div>

            <div style="margin-top: 8px;">
                <label style="display: inline-flex; align-items: center; gap: 8px; font-weight: 600;">
                    <input type="checkbox" name="show_pdf_download" value="1" {{ old('show_pdf_download', $settings->show_pdf_download) ? 'checked' : '' }}>
                    Orijinal PDF indirme bağlantısını ziyaretçilere göster
                </label>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px;">
            <a href="{{ route('admin.catalog.index') }}" class="adm-btn adm-btn-outline">İptal</a>
            <button type="submit" class="adm-btn adm-btn-accent">Katalog Ayarlarını Kaydet</button>
        </div>
    </form>
@endsection
