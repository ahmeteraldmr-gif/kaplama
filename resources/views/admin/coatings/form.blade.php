@extends('admin.layouts.app')

@section('title', $coating->exists ? 'Kaplama Düzenle' : 'Yeni Kaplama Ekle')
@section('page_title', $coating->exists ? 'Kaplama Çeşidi Düzenle' : 'Yeni Kaplama Çeşidi')

@section('content')
    @php
        $paragraphsText = is_array($coating->paragraphs) ? implode("\n\n", $coating->paragraphs) : '';
        $specsLines = '';
        if (is_array($coating->specs)) {
            foreach ($coating->specs as $k => $v) {
                $specsLines .= $k . ': ' . $v . "\n";
            }
        }
    @endphp

    <div style="margin-bottom: 18px;">
        <a href="{{ route('admin.coatings.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">← Kaplama Listesine Dön</a>
    </div>

    <form action="{{ $coating->exists ? route('admin.coatings.update', $coating) : route('admin.coatings.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($coating->exists)
            @method('PUT')
        @endif

        <div class="adm-card">
            <h2 class="adm-card-title">Temel Bilgiler</h2>
            <div class="adm-grid-3">
                <div class="adm-field">
                    <label for="number" class="adm-label">Kod / No *</label>
                    <input id="number" name="number" type="text" class="adm-input" value="{{ old('number', $coating->number) }}" required>
                </div>
                <div class="adm-field">
                    <label for="short_name" class="adm-label">Kısa Ad *</label>
                    <input id="short_name" name="short_name" type="text" class="adm-input" value="{{ old('short_name', $coating->short_name) }}" required placeholder="Örn. PTFE">
                </div>
                <div class="adm-field">
                    <label for="sort_order" class="adm-label">Sıra Numarası</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="adm-input" value="{{ old('sort_order', $coating->sort_order ?? 0) }}">
                </div>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="list_title" class="adm-label">Kart / Liste Başlığı *</label>
                    <input id="list_title" name="list_title" type="text" class="adm-input" value="{{ old('list_title', $coating->list_title) }}" required placeholder="Örn. P.T.F.E Kaplama">
                </div>
                <div class="adm-field">
                    <label for="name" class="adm-label">Tam Teknik Başlık *</label>
                    <input id="name" name="name" type="text" class="adm-input" value="{{ old('name', $coating->name) }}" required>
                </div>
                <div class="adm-field">
                    <label for="slug" class="adm-label">URL Slug</label>
                    <input id="slug" name="slug" type="text" class="adm-input" value="{{ old('slug', $coating->slug) }}">
                </div>
                <div class="adm-field">
                    <label for="anchor" class="adm-label">Sayfa İçi Çapa (Anchor)</label>
                    <input id="anchor" name="anchor" type="text" class="adm-input" value="{{ old('anchor', $coating->anchor) }}">
                </div>
            </div>

            <div class="adm-field">
                <label for="home_summary" class="adm-label">Kısa Özet (Kart Açıklaması)</label>
                <textarea id="home_summary" name="home_summary" rows="2" class="adm-textarea">{{ old('home_summary', $coating->home_summary) }}</textarea>
            </div>

            <div class="adm-field">
                <label for="paragraphs_text" class="adm-label">Detaylı Açıklama Paragrafları (Her satıra / paragrafa yazın)</label>
                <textarea id="paragraphs_text" name="paragraphs_text" rows="5" class="adm-textarea">{{ old('paragraphs_text', $paragraphsText) }}</textarea>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="specs_text" class="adm-label">Teknik Özellikler ("Başlık: Değer" formatında)</label>
                    <textarea id="specs_text" name="specs_text" rows="4" class="adm-textarea">{{ old('specs_text', trim($specsLines)) }}</textarea>
                </div>
                <div>
                    <div class="adm-field">
                        <label for="temperature_resistance" class="adm-label">Sıcaklık Dayanımı</label>
                        <textarea id="temperature_resistance" name="temperature_resistance" rows="2" class="adm-textarea">{{ old('temperature_resistance', $coating->temperature_resistance) }}</textarea>
                    </div>
                    <div class="adm-field">
                        <label for="chemical_resistance" class="adm-label">Kimyasal Dayanımı</label>
                        <textarea id="chemical_resistance" name="chemical_resistance" rows="2" class="adm-textarea">{{ old('chemical_resistance', $coating->chemical_resistance) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="card_image" class="adm-label">Kart Görseli</label>
                    <input id="card_image" name="card_image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                    @if ($coating->cardImageUrl())
                        <div style="display: flex; align-items: center; gap: 10px; margin-top: 8px;">
                            <img src="{{ $coating->cardImageUrl() }}" alt="" style="height: 52px; border-radius: 6px; border: 1px solid var(--adm-border);">
                            <label style="font-size: 0.84rem;">
                                <input type="checkbox" name="remove_card_image" value="1"> Kaldır
                            </label>
                        </div>
                    @endif
                </div>
                <div class="adm-field">
                    <label for="banner_image" class="adm-label">Detay / Banner Görseli</label>
                    <input id="banner_image" name="banner_image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                    @if ($coating->bannerImageUrl())
                        <div style="display: flex; align-items: center; gap: 10px; margin-top: 8px;">
                            <img src="{{ $coating->bannerImageUrl() }}" alt="" style="height: 52px; border-radius: 6px; border: 1px solid var(--adm-border);">
                            <label style="font-size: 0.84rem;">
                                <input type="checkbox" name="remove_banner_image" value="1"> Kaldır
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            <label style="display: inline-flex; align-items: center; gap: 8px; margin-top: 8px; font-weight: 500;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $coating->is_active) ? 'checked' : '' }}> Sitede Yayında
            </label>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <a href="{{ route('admin.coatings.index') }}" class="adm-btn adm-btn-outline">İptal</a>
            <button type="submit" class="adm-btn adm-btn-accent">{{ $coating->exists ? 'Değişiklikleri Kaydet' : 'Kaplama Oluştur' }}</button>
        </div>
    </form>
@endsection
