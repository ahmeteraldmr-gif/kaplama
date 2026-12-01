@extends('admin.layouts.app')

@section('title', 'Katalog Kategorileri')
@section('page_title', 'Katalog Kategorileri ve Sıralama')

@section('content')
    <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; align-items: center; margin-bottom: 22px;">
        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
            <a href="{{ route('admin.catalog.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">Ürünler & İçerikler</a>
            <a href="{{ route('admin.catalog.categories.index') }}" class="adm-btn adm-btn-sm">Kategoriler</a>
            <a href="{{ route('admin.catalog.settings.edit') }}" class="adm-btn adm-btn-outline adm-btn-sm">PDF & Görünüm Ayarları</a>
        </div>
        <a href="{{ route('catalog.index') }}" target="_blank" class="adm-btn adm-btn-outline adm-btn-sm">Kataloğu Gör ↗</a>
    </div>

    <div class="adm-card">
        <h2 class="adm-card-title">Yeni Kategori Ekle</h2>
        <form action="{{ route('admin.catalog.categories.store') }}" method="POST">
            @csrf
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="catName" class="adm-label">Kategori Adı *</label>
                    <input id="catName" name="name" type="text" class="adm-input" required placeholder="Örn. Özel Endüstriyel Kalıplar">
                </div>
                <div class="adm-field">
                    <label for="catSubtitle" class="adm-label">Alt Başlık (Opsiyonel)</label>
                    <input id="catSubtitle" name="subtitle" type="text" class="adm-input" placeholder="Örn. SPECIAL INDUSTRIAL MOLDS">
                </div>
                <div class="adm-field">
                    <label for="catPageRef" class="adm-label">Sayfa Referansı</label>
                    <input id="catPageRef" name="page_ref" type="text" class="adm-input" placeholder="Örn. Sayfa 5">
                </div>
                <div class="adm-field">
                    <label for="catSort" class="adm-label">Sıra Numarası</label>
                    <input id="catSort" name="sort_order" type="number" min="0" class="adm-input" value="{{ ($categories->max('sort_order') ?? 0) + 1 }}">
                </div>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <label style="display: inline-flex; align-items: center; gap: 6px;">
                    <input type="checkbox" name="is_active" value="1" checked> Aktif (Katalogda göster)
                </label>
                <button type="submit" class="adm-btn adm-btn-accent">+ Kategori Oluştur</button>
            </div>
        </form>
    </div>

    <div class="adm-card">
        <h2 class="adm-card-title">Mevcut Kategoriler ({{ $categories->count() }})</h2>
        <div style="display: grid; gap: 16px;">
            @foreach ($categories as $category)
                <div style="padding: 16px; border: 1px solid var(--adm-border); border-radius: 10px; background: #ffffff;">
                    <form action="{{ route('admin.catalog.categories.update', $category) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="adm-grid-3">
                            <div class="adm-field" style="margin: 0;">
                                <label class="adm-label">Kategori Adı *</label>
                                <input type="text" name="name" class="adm-input" value="{{ $category->name }}" required>
                            </div>
                            <div class="adm-field" style="margin: 0;">
                                <label class="adm-label">Alt Başlık</label>
                                <input type="text" name="subtitle" class="adm-input" value="{{ $category->subtitle }}">
                            </div>
                            <div class="adm-grid-2" style="gap: 10px;">
                                <div class="adm-field" style="margin: 0;">
                                    <label class="adm-label">Sayfa</label>
                                    <input type="text" name="page_ref" class="adm-input" value="{{ $category->page_ref }}">
                                </div>
                                <div class="adm-field" style="margin: 0;">
                                    <label class="adm-label">Sıra</label>
                                    <input type="number" name="sort_order" min="0" class="adm-input" value="{{ $category->sort_order }}" required>
                                </div>
                            </div>
                        </div>

                        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-top: 14px;">
                            <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.9rem;">
                                    <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }}> Aktif
                                </label>
                                <span class="adm-badge">{{ $category->items_count }} Ürün</span>
                            </div>

                            <div style="display: flex; gap: 8px;">
                                <button type="submit" class="adm-btn adm-btn-sm">Kaydet</button>
                                @if ($category->items_count === 0)
                                    <button type="submit" form="deleteCat{{ $category->id }}" class="adm-btn adm-btn-danger adm-btn-sm" onclick="return confirm('Kategoriyi silmek istediğinize emin misiniz?')">Sil</button>
                                @endif
                            </div>
                        </div>
                    </form>

                    @if ($category->items_count === 0)
                        <form id="deleteCat{{ $category->id }}" action="{{ route('admin.catalog.categories.destroy', $category) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endsection
