@extends('admin.layouts.app')

@section('title', $service->exists ? 'Hizmet Düzenle' : 'Yeni Hizmet')
@section('page_title', $service->exists ? 'Hizmet Düzenle' : 'Yeni Hizmet Ekle')

@section('content')
    @php
        $specsLines = '';
        if (is_array($service->specs)) {
            foreach ($service->specs as $k => $v) {
                $specsLines .= $k . ': ' . $v . "\n";
            }
        }
    @endphp

    <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($service->exists)
            @method('PUT')
        @endif

        <div class="adm-card">
            <h2 class="adm-card-title">Hizmet Bilgileri</h2>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="title" class="adm-label">Hizmet Başlığı *</label>
                    <input id="title" name="title" type="text" class="adm-input" value="{{ old('title', $service->title) }}" required>
                </div>
                <div class="adm-field">
                    <label for="slug" class="adm-label">URL Slug (Boş bırakılırsa otomatik üretilir)</label>
                    <input id="slug" name="slug" type="text" class="adm-input" value="{{ old('slug', $service->slug) }}">
                </div>
                <div class="adm-field">
                    <label for="category" class="adm-label">Kategori</label>
                    <input id="category" name="category" type="text" class="adm-input" value="{{ old('category', $service->category) }}">
                </div>
                <div class="adm-field">
                    <label for="sort_order" class="adm-label">Sıra Numarası</label>
                    <input id="sort_order" name="sort_order" type="number" class="adm-input" value="{{ old('sort_order', $service->sort_order ?? 0) }}">
                </div>
            </div>

            <div class="adm-field">
                <label for="short_description" class="adm-label">Kısa Açıklama (Kart Görünümü)</label>
                <textarea id="short_description" name="short_description" rows="2" class="adm-textarea">{{ old('short_description', $service->short_description) }}</textarea>
            </div>

            <div class="adm-field">
                <label for="description" class="adm-label">Detaylı Açıklama</label>
                <textarea id="description" name="description" rows="6" class="adm-textarea">{{ old('description', $service->description) }}</textarea>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="specs_text" class="adm-label">Teknik Özellikler (Her satıra "Başlık: Değer")</label>
                    <textarea id="specs_text" name="specs_text" rows="4" class="adm-textarea" placeholder="Örn. Kalınlık: 15 - 25 µm">{{ old('specs_text', trim($specsLines)) }}</textarea>
                </div>
                <div class="adm-field">
                    <label for="image" class="adm-label">Hizmet Görseli (JPG, PNG, WebP)</label>
                    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                    @if (!empty($service->image_path))
                        <div style="display: flex; align-items: center; gap: 12px; margin-top: 8px;">
                            <img src="{{ asset('storage/' . $service->image_path) }}" alt="" style="height: 54px; border-radius: 6px;">
                            <label style="font-size: 0.84rem; display: inline-flex; align-items: center; gap: 5px;">
                                <input type="checkbox" name="remove_image" value="1"> Görseli kaldır
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            <div style="display: flex; gap: 20px; margin-top: 8px;">
                <label style="display: inline-flex; align-items: center; gap: 6px;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}> Yayında (Aktif)
                </label>
                <label style="display: inline-flex; align-items: center; gap: 6px;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $service->is_featured) ? 'checked' : '' }}> Ana Sayfada Göster
                </label>
            </div>
        </div>

        <div class="adm-card">
            <h2 class="adm-card-title">SEO Ayarları</h2>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="seo_title" class="adm-label">SEO Başlık</label>
                    <input id="seo_title" name="seo_title" type="text" class="adm-input" value="{{ old('seo_title', $service->seo_title) }}">
                </div>
                <div class="adm-field">
                    <label for="seo_description" class="adm-label">SEO Açıklama</label>
                    <input id="seo_description" name="seo_description" type="text" class="adm-input" value="{{ old('seo_description', $service->seo_description) }}">
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between;">
            <a href="{{ route('admin.services.index') }}" class="adm-btn adm-btn-outline">İptal</a>
            <button type="submit" class="adm-btn adm-btn-accent">{{ $service->exists ? 'Değişiklikleri Kaydet' : 'Hizmeti Oluştur' }}</button>
        </div>
    </form>
@endsection
