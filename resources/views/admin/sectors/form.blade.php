@extends('admin.layouts.app')

@section('title', $sector->exists ? 'Sektör Düzenle' : 'Yeni Sektör')
@section('page_title', $sector->exists ? 'Sektör Düzenle' : 'Yeni Sektör Ekle')

@section('content')
    <div style="margin-bottom: 18px;">
        <a href="{{ route('admin.sectors.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">← Sektör Listesine Dön</a>
    </div>

    <form action="{{ $sector->exists ? route('admin.sectors.update', $sector) : route('admin.sectors.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($sector->exists)
            @method('PUT')
        @endif

        <div class="adm-card">
            <h2 class="adm-card-title">Sektör Bilgileri</h2>
            <div class="adm-grid-3">
                <div class="adm-field">
                    <label for="number" class="adm-label">No *</label>
                    <input id="number" name="number" type="text" class="adm-input" value="{{ old('number', $sector->number) }}" required>
                </div>
                <div class="adm-field">
                    <label for="name" class="adm-label">Sektör Adı *</label>
                    <input id="name" name="name" type="text" class="adm-input" value="{{ old('name', $sector->name) }}" required>
                </div>
                <div class="adm-field">
                    <label for="sort_order" class="adm-label">Sıra Numarası</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="adm-input" value="{{ old('sort_order', $sector->sort_order ?? 0) }}">
                </div>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="slug" class="adm-label">İlgili Sayfa URL Yolu (Opsiyonel)</label>
                    <input id="slug" name="slug" type="text" class="adm-input" value="{{ old('slug', $sector->slug) }}" placeholder="Örn. gida-sanayi">
                </div>
                <div class="adm-field">
                    <label for="image" class="adm-label">Sektör Görseli</label>
                    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                    @if ($sector->imageUrl())
                        <div style="display: flex; align-items: center; gap: 10px; margin-top: 8px;">
                            <img src="{{ $sector->imageUrl() }}" alt="" style="height: 52px; border-radius: 6px; border: 1px solid var(--adm-border);">
                            <label style="font-size: 0.84rem;">
                                <input type="checkbox" name="remove_image" value="1"> Kaldır
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            <div class="adm-field">
                <label for="description" class="adm-label">Açıklama</label>
                <textarea id="description" name="description" rows="4" class="adm-textarea">{{ old('description', $sector->description) }}</textarea>
            </div>

            <label style="display: inline-flex; align-items: center; gap: 8px; font-weight: 500;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $sector->is_active) ? 'checked' : '' }}> Sitede Yayında
            </label>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <a href="{{ route('admin.sectors.index') }}" class="adm-btn adm-btn-outline">İptal</a>
            <button type="submit" class="adm-btn adm-btn-accent">{{ $sector->exists ? 'Değişiklikleri Kaydet' : 'Sektörü Oluştur' }}</button>
        </div>
    </form>
@endsection
