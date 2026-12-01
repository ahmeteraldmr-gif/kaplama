@extends('admin.layouts.app')

@section('title', 'Galeri Yönetimi')
@section('page_title', 'Galeri Görselleri Yönetimi')

@section('content')
    <div style="display: flex; flex-wrap: wrap; gap: 8px; justify-content: space-between; align-items: center; margin-bottom: 18px;">
        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
            <a href="{{ route('admin.gallery.index') }}" class="adm-btn adm-btn-sm {{ $selectedCategory === '' ? '' : 'adm-btn-outline' }}">Tümü</a>
            <a href="{{ route('admin.gallery.index', ['category' => 'gida']) }}" class="adm-btn adm-btn-sm {{ $selectedCategory === 'gida' ? '' : 'adm-btn-outline' }}">Gıda</a>
            <a href="{{ route('admin.gallery.index', ['category' => 'endustriyel']) }}" class="adm-btn adm-btn-sm {{ $selectedCategory === 'endustriyel' ? '' : 'adm-btn-outline' }}">Endüstriyel</a>
            <a href="{{ route('admin.gallery.index', ['category' => 'genel']) }}" class="adm-btn adm-btn-sm {{ $selectedCategory === 'genel' ? '' : 'adm-btn-outline' }}">Projeler / Genel</a>
        </div>
        <a href="{{ route('gallery.index') }}" target="_blank" class="adm-btn adm-btn-outline adm-btn-sm">Galeri Sayfasını Gör ↗</a>
    </div>

    <div class="adm-card">
        <h2 class="adm-card-title">Yeni Galeri Görseli Yükle</h2>
        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="adm-grid-3">
                <div class="adm-field">
                    <label for="category" class="adm-label">Galeri Kategorisi</label>
                    <select id="category" name="category" class="adm-select">
                        <option value="gida">GIDA</option>
                        <option value="endustriyel">ENDÜSTRİYEL</option>
                        <option value="genel">Genel / Proje Galerisi</option>
                    </select>
                </div>
                <div class="adm-field">
                    <label for="project_id" class="adm-label">İlgili Proje (Opsiyonel)</label>
                    <select id="project_id" name="project_id" class="adm-select">
                        <option value="">Bağımsız Galeri Görseli</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="adm-field">
                    <label for="sort_order" class="adm-label">Sıra No</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="adm-input" value="{{ old('sort_order', 0) }}">
                </div>
            </div>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="title" class="adm-label">Görsel Başlığı</label>
                    <input id="title" name="title" type="text" class="adm-input" value="{{ old('title') }}">
                </div>
                <div class="adm-field">
                    <label for="caption" class="adm-label">Kısa Açıklama</label>
                    <input id="caption" name="caption" type="text" class="adm-input" value="{{ old('caption') }}">
                </div>
            </div>
            <div class="adm-field">
                <label for="images" class="adm-label">Görseller Seçin (Çoklu seçim desteklenir — otomatik optimize edilir) *</label>
                <input id="images" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="adm-input" required>
            </div>
            <button type="submit" class="adm-btn adm-btn-accent">Görselleri Yükle</button>
        </form>
    </div>

    <div class="adm-card">
        <h2 class="adm-card-title">Yüklü Galeri Görselleri ({{ $images->count() }})</h2>
        @if ($images->isNotEmpty())
            <div class="adm-grid-3">
                @foreach ($images as $image)
                    <div style="border: 1px solid var(--adm-border); border-radius: 10px; overflow: hidden; background: #fff; display: flex; flex-direction: column;">
                        <img src="{{ $image->imageUrl() }}" alt="{{ $image->title ?: 'Galeri görseli' }}" loading="lazy" style="width: 100%; height: 170px; object-fit: cover;">
                        <form action="{{ route('admin.gallery.update', $image) }}" method="POST" enctype="multipart/form-data" style="padding: 12px; display: grid; gap: 8px; flex: 1;">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="title" value="{{ $image->title }}" placeholder="Başlık" class="adm-input" style="padding: 6px 8px; font-size: 0.84rem;">
                            <div style="display: grid; grid-template-columns: 1fr 70px; gap: 6px;">
                                <select name="category" class="adm-select" style="padding: 6px 8px; font-size: 0.82rem;">
                                    <option value="gida" {{ $image->category === 'gida' ? 'selected' : '' }}>GIDA</option>
                                    <option value="endustriyel" {{ $image->category === 'endustriyel' ? 'selected' : '' }}>ENDÜSTRİYEL</option>
                                    <option value="genel" {{ $image->category === 'genel' ? 'selected' : '' }}>Genel</option>
                                </select>
                                <input type="number" name="sort_order" value="{{ $image->sort_order }}" min="0" class="adm-input" style="padding: 6px 8px; font-size: 0.82rem;">
                            </div>
                            <input type="file" name="replacement_image" accept="image/jpeg,image/png,image/webp" class="adm-input" style="padding: 5px; font-size: 0.78rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                                <label style="font-size: 0.8rem; display: inline-flex; align-items: center; gap: 4px;">
                                    <input type="checkbox" name="is_active" value="1" {{ $image->is_active ? 'checked' : '' }}> Aktif
                                </label>
                                <div style="display: flex; gap: 6px;">
                                    <button type="submit" class="adm-btn adm-btn-outline adm-btn-sm">Kaydet</button>
                                    <button type="submit" form="deleteGal{{ $image->id }}" class="adm-btn adm-btn-danger adm-btn-sm" onclick="return confirm('Görseli silmek istediğinize emin misiniz?')">Sil</button>
                                </div>
                            </div>
                        </form>
                        <form id="deleteGal{{ $image->id }}" action="{{ route('admin.gallery.destroy', $image) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <p style="margin: 0; color: var(--adm-muted);">Henüz galeri görseli yüklenmemiş.</p>
        @endif
    </div>
@endsection
