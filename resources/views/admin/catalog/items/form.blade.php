@extends('admin.layouts.app')

@section('title', $item->exists ? 'Katalog Ürünü Düzenle' : 'Yeni Katalog Ürünü')
@section('page_title', $item->exists ? 'Katalog Ürünü Düzenle' : 'Yeni Katalog Ürünü Ekle')

@section('content')
    @php
        $specsLines = is_array($item->specs) ? implode("\n", $item->specs) : '';
    @endphp

    <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; align-items: center; margin-bottom: 18px;">
        <a href="{{ route('admin.catalog.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">← Katalog Listesine Dön</a>
        @if ($item->exists)
            <a href="{{ route('catalog.index') }}" target="_blank" class="adm-btn adm-btn-outline adm-btn-sm">Ziyaretçi Kataloğunu Gör ↗</a>
        @endif
    </div>

    <form action="{{ $item->exists ? route('admin.catalog.items.update', $item) : route('admin.catalog.items.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif

        <div class="adm-card">
            <h2 class="adm-card-title">Ürün & Uygulama Bilgileri</h2>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="title" class="adm-label">Ürün Başlığı *</label>
                    <input id="title" name="title" type="text" class="adm-input" value="{{ old('title', $item->title) }}" required>
                </div>

                <div class="adm-field">
                    <label for="catalog_category_id" class="adm-label">Kategori *</label>
                    <select id="catalog_category_id" name="catalog_category_id" class="adm-select" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (int) old('catalog_category_id', $item->catalog_category_id) === $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="adm-field">
                    <label for="subtitle" class="adm-label">Alt Başlık / Yabancı Dil Başlığı</label>
                    <input id="subtitle" name="subtitle" type="text" class="adm-input" value="{{ old('subtitle', $item->subtitle) }}">
                </div>

                <div class="adm-field">
                    <label for="page_ref" class="adm-label">Sayfa Referansı / Etiketi</label>
                    <input id="page_ref" name="page_ref" type="text" class="adm-input" value="{{ old('page_ref', $item->page_ref) }}" placeholder="Örn. Sayfa 4">
                </div>

                <div class="adm-field">
                    <label for="slug" class="adm-label">URL Slug (Boş bırakılırsa otomatik üretilir)</label>
                    <input id="slug" name="slug" type="text" class="adm-input" value="{{ old('slug', $item->slug) }}">
                </div>

                <div class="adm-field">
                    <label for="sort_order" class="adm-label">Sıra Numarası</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="adm-input" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                </div>
            </div>

            <div class="adm-field">
                <label for="description" class="adm-label">Açıklama</label>
                <textarea id="description" name="description" rows="4" class="adm-textarea">{{ old('description', $item->description) }}</textarea>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="specs_title" class="adm-label">Teknik Bilgiler Bölüm Başlığı</label>
                    <input id="specs_title" name="specs_title" type="text" class="adm-input" value="{{ old('specs_title', $item->specs_title) }}" placeholder="Örn. Teknik Özellikler">
                </div>
                <div class="adm-field">
                    <label for="primary_image" class="adm-label">Ana Ürün Görseli (JPG, PNG, WebP)</label>
                    <input id="primary_image" name="primary_image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                    @if ($item->exists && $item->primary_image_path)
                        <div style="display: flex; align-items: center; gap: 12px; margin-top: 8px;">
                            <img src="{{ $item->primaryImageUrl() }}" alt="" style="height: 54px; border-radius: 6px; border: 1px solid var(--adm-border);">
                            <label style="font-size: 0.84rem; display: inline-flex; align-items: center; gap: 6px;">
                                <input type="checkbox" name="remove_primary_image" value="1"> Mevcut ana görseli kaldır
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            <div class="adm-field">
                <label for="specs_text" class="adm-label">Teknik Bilgiler (Her satıra bir madde yazın)</label>
                <textarea id="specs_text" name="specs_text" rows="5" class="adm-textarea" placeholder="Her teknik özellik veya detayı ayrı satıra yazın">{{ old('specs_text', $specsLines) }}</textarea>
            </div>

            @if (! $item->exists)
                <div class="adm-field">
                    <label for="gallery_images" class="adm-label">Ek Galeri Fotoğrafları (Birden fazla seçebilirsiniz)</label>
                    <input id="gallery_images" name="gallery_images[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="adm-input">
                </div>
            @endif

            <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 10px;">
                <label style="display: inline-flex; align-items: center; gap: 6px; font-weight: 500;">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $item->is_published) ? 'checked' : '' }}> Yayında (Katalogda Göster)
                </label>
                <label style="display: inline-flex; align-items: center; gap: 6px; font-weight: 500;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $item->is_featured) ? 'checked' : '' }}> Öne Çıkan Ürün (Hero Vitrininde Göster)
                </label>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-bottom: 28px;">
            <a href="{{ route('admin.catalog.index') }}" class="adm-btn adm-btn-outline">İptal</a>
            <button type="submit" class="adm-btn adm-btn-accent">{{ $item->exists ? 'Ürün Bilgilerini Güncelle' : 'Katalog Ürünü Oluştur' }}</button>
        </div>
    </form>

    @if ($item->exists)
        <div class="adm-card">
            <h2 class="adm-card-title">Ürün Galeri Yönetimi ({{ $item->images->count() }} Fotoğraf)</h2>

            <form action="{{ route('admin.catalog.items.images.store', $item) }}" method="POST" enctype="multipart/form-data" style="padding: 16px; background: #f8fafc; border: 1px solid var(--adm-border); border-radius: 8px; margin-bottom: 20px;">
                @csrf
                <div class="adm-grid-2">
                    <div class="adm-field" style="margin: 0;">
                        <label for="addImagesInput" class="adm-label">Çoklu Fotoğraf Ekle (JPG, PNG, WebP) *</label>
                        <input id="addImagesInput" name="images[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="adm-input" required>
                    </div>
                    <div class="adm-field" style="margin: 0;">
                        <label for="addImagesCaption" class="adm-label">Varsayılan Açıklama (Opsiyonel)</label>
                        <input id="addImagesCaption" name="caption" type="text" class="adm-input" placeholder="Boş bırakılırsa ürün başlığı kullanılır">
                    </div>
                </div>
                <div style="margin-top: 12px;">
                    <button type="submit" class="adm-btn adm-btn-accent adm-btn-sm">+ Seçilen Fotoğrafları Galeriye Ekle</button>
                </div>
            </form>

            @if ($item->images->isNotEmpty())
                <div class="adm-grid-2">
                    @foreach ($item->images as $galleryImg)
                        <div style="border: 1px solid var(--adm-border); border-radius: 10px; padding: 14px; background: #ffffff; display: flex; flex-direction: column; gap: 12px;">
                            <div style="aspect-ratio: 16/10; background: #0f172a; border-radius: 6px; overflow: hidden;">
                                <img src="{{ $galleryImg->imageUrl() }}" alt="{{ $galleryImg->caption }}" style="width: 100%; height: 100%; object-fit: contain;">
                            </div>

                            <form action="{{ route('admin.catalog.items.images.update', [$item, $galleryImg]) }}" method="POST" enctype="multipart/form-data" style="display: grid; gap: 10px;">
                                @csrf
                                @method('PATCH')
                                <div class="adm-field" style="margin: 0;">
                                    <label class="adm-label">Açıklama</label>
                                    <input type="text" name="caption" class="adm-input" value="{{ $galleryImg->caption }}">
                                </div>
                                <div class="adm-grid-2" style="gap: 10px;">
                                    <div class="adm-field" style="margin: 0;">
                                        <label class="adm-label">Sıra</label>
                                        <input type="number" name="sort_order" min="0" class="adm-input" value="{{ $galleryImg->sort_order }}">
                                    </div>
                                    <div class="adm-field" style="margin: 0;">
                                        <label class="adm-label">Görseli Değiştir</label>
                                        <input type="file" name="replacement_image" accept="image/jpeg,image/png,image/webp" class="adm-input" style="padding: 7px;">
                                    </div>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                                    <button type="submit" class="adm-btn adm-btn-sm">Görseli Güncelle</button>
                                    <button type="submit" form="deleteGalleryImg{{ $galleryImg->id }}" class="adm-btn adm-btn-danger adm-btn-sm" onclick="return confirm('Bu fotoğrafı galeriden silmek istediğinize emin misiniz?')">Sil</button>
                                </div>
                            </form>

                            <form id="deleteGalleryImg{{ $galleryImg->id }}" action="{{ route('admin.catalog.items.images.destroy', [$item, $galleryImg]) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="margin: 0; color: var(--adm-muted);">Bu ürüne henüz ek galeri fotoğrafı yüklenmemiş.</p>
            @endif
        </div>
    @endif
@endsection
