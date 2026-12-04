@extends('admin.layouts.app')

@section('title', $page->name . ' — Sayfa & SEO')
@section('page_title', 'Sayfa Düzenle: ' . $page->name)

@section('content')
    <div class="adm-card">
        <div class="adm-card-head">
            <h2>{{ $page->name }} (<code>/{{ $page->slug === 'home' ? '' : $page->slug }}</code>)</h2>
            <a href="{{ route('admin.pages.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">&larr; Sayfalara Dön</a>
        </div>

        <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label class="adm-label" for="name">Sayfa Adı *</label>
                    <input id="name" name="name" type="text" class="adm-input" value="{{ old('name', $page->name) }}" required>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="sort_order">Menü / Liste Sırası *</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" max="999" class="adm-input" value="{{ old('sort_order', $page->sort_order) }}" required>
                </div>
            </div>

            <div class="adm-field">
                <label class="adm-label" for="hero_title">Sayfa Üst Başlığı (H1)</label>
                <input id="hero_title" name="hero_title" type="text" class="adm-input" value="{{ old('hero_title', $page->hero_title) }}">
            </div>

            <div class="adm-field">
                <label class="adm-label" for="hero_subtitle">Sayfa Alt Açıklaması</label>
                <textarea id="hero_subtitle" name="hero_subtitle" rows="3" class="adm-input">{{ old('hero_subtitle', $page->hero_subtitle) }}</textarea>
            </div>

            <div class="adm-grid-2" style="padding-top: 14px; border-top: 1px solid var(--adm-border);">
                <div class="adm-field">
                    <label class="adm-label" for="seo_title">SEO Başlığı (Title Tag)</label>
                    <input id="seo_title" name="seo_title" type="text" class="adm-input" value="{{ old('seo_title', $page->seo_title) }}">
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="hero_image">Üst Alan Görseli (İsteğe bağlı)</label>
                    <input id="hero_image" name="hero_image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                </div>
            </div>

            <div class="adm-field">
                <label class="adm-label" for="seo_description">SEO Meta Açıklaması</label>
                <textarea id="seo_description" name="seo_description" rows="2" class="adm-input">{{ old('seo_description', $page->seo_description) }}</textarea>
            </div>

            <div class="adm-field">
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 600;">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published))>
                    Bu sayfa yayında olsun
                </label>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 20px;">
                <button type="submit" class="adm-btn adm-btn-accent">Sayfayı Kaydet</button>
                <a href="{{ route('admin.pages.index') }}" class="adm-btn adm-btn-outline">İptal</a>
            </div>
        </form>
    </div>
@endsection
