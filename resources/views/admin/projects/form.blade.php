@extends('admin.layouts.app')

@section('title', $project->exists ? 'Proje Düzenle' : 'Yeni Proje')
@section('page_title', $project->exists ? 'Proje Düzenle' : 'Yeni Proje / Referans Ekle')

@section('content')
    <form action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($project->exists)
            @method('PUT')
        @endif

        <div class="adm-card">
            <h2 class="adm-card-title">Proje Bilgileri</h2>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="title" class="adm-label">Proje Başlığı *</label>
                    <input id="title" name="title" type="text" class="adm-input" value="{{ old('title', $project->title) }}" required>
                </div>
                <div class="adm-field">
                    <label for="slug" class="adm-label">URL Slug (Opsiyonel)</label>
                    <input id="slug" name="slug" type="text" class="adm-input" value="{{ old('slug', $project->slug) }}">
                </div>
                <div class="adm-field">
                    <label for="client_name" class="adm-label">Müşteri / Referans Kurum</label>
                    <input id="client_name" name="client_name" type="text" class="adm-input" value="{{ old('client_name', $project->client_name) }}">
                </div>
                <div class="adm-field">
                    <label for="category" class="adm-label">Kategori</label>
                    <input id="category" name="category" type="text" class="adm-input" value="{{ old('category', $project->category) }}">
                </div>
                <div class="adm-field">
                    <label for="location" class="adm-label">Lokasyon</label>
                    <input id="location" name="location" type="text" class="adm-input" value="{{ old('location', $project->location) }}">
                </div>
                <div class="adm-field">
                    <label for="completion_year" class="adm-label">Tamamlanma Yılı</label>
                    <input id="completion_year" name="completion_year" type="text" class="adm-input" value="{{ old('completion_year', $project->completion_year) }}">
                </div>
            </div>

            <div class="adm-field">
                <label for="summary" class="adm-label">Kısa Özet</label>
                <textarea id="summary" name="summary" rows="2" class="adm-textarea">{{ old('summary', $project->summary) }}</textarea>
            </div>

            <div class="adm-field">
                <label for="description" class="adm-label">Detaylı Proje Açıklaması</label>
                <textarea id="description" name="description" rows="6" class="adm-textarea">{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="cover_image" class="adm-label">Kapak Görseli (JPG, PNG, WebP)</label>
                    <input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                    @if (!empty($project->cover_image_path))
                        <div style="display: flex; align-items: center; gap: 12px; margin-top: 8px;">
                            <img src="{{ asset('storage/' . $project->cover_image_path) }}" alt="" style="height: 54px; border-radius: 6px;">
                            <label style="font-size: 0.84rem; display: inline-flex; align-items: center; gap: 5px;">
                                <input type="checkbox" name="remove_cover_image" value="1"> Görseli kaldır
                            </label>
                        </div>
                    @endif
                </div>
                <div class="adm-field">
                    <label for="sort_order" class="adm-label">Sıra Numarası</label>
                    <input id="sort_order" name="sort_order" type="number" class="adm-input" value="{{ old('sort_order', $project->sort_order ?? 0) }}">
                </div>
            </div>

            <div style="display: flex; gap: 20px; margin-top: 8px;">
                <label style="display: inline-flex; align-items: center; gap: 6px;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $project->is_active) ? 'checked' : '' }}> Yayında (Aktif)
                </label>
                <label style="display: inline-flex; align-items: center; gap: 6px;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}> Ana Sayfada Göster
                </label>
            </div>
        </div>

        <div class="adm-card">
            <h2 class="adm-card-title">SEO Ayarları</h2>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="seo_title" class="adm-label">SEO Başlık</label>
                    <input id="seo_title" name="seo_title" type="text" class="adm-input" value="{{ old('seo_title', $project->seo_title) }}">
                </div>
                <div class="adm-field">
                    <label for="seo_description" class="adm-label">SEO Açıklama</label>
                    <input id="seo_description" name="seo_description" type="text" class="adm-input" value="{{ old('seo_description', $project->seo_description) }}">
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between;">
            <a href="{{ route('admin.projects.index') }}" class="adm-btn adm-btn-outline">İptal</a>
            <button type="submit" class="adm-btn adm-btn-accent">{{ $project->exists ? 'Değişiklikleri Kaydet' : 'Projeyi Oluştur' }}</button>
        </div>
    </form>
@endsection
