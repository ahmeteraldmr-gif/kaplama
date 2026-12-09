@extends('admin.layouts.app')

@section('title', $section->label . ' — Düzenle')
@section('page_title', 'Bölüm Düzenle: ' . $section->label)

@section('content')
    <div class="adm-card">
        <div class="adm-card-head">
            <h2>{{ $section->label }} (<code>{{ $section->key }}</code>)</h2>
            <a href="{{ route('admin.homepage.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">&larr; Bölümlere Dön</a>
        </div>

        @if ($section->key === 'approach')
            <div class="adm-alert-success" style="margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                <span>4 aşamanın (<strong>01–04</strong>) başlık, açıklama ve opsiyonel görsellerini düzenlemek için Kurumsal Kimlik ekranına geçebilirsiniz.</span>
                <a href="{{ route('admin.about.edit') }}#admin-sec-approach" class="adm-btn adm-btn-primary adm-btn-sm">4 Aşamayı Düzenle &rarr;</a>
            </div>
        @endif

        <form action="{{ route('admin.homepage.update', $section) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label class="adm-label" for="label">Yönetim Adı *</label>
                    <input id="label" name="label" type="text" class="adm-input" value="{{ old('label', $section->label) }}" required>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="sort_order">Görüntüleme Sırası *</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" max="999" class="adm-input" value="{{ old('sort_order', $section->sort_order) }}" required>
                </div>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label class="adm-label" for="eyebrow">Üst Başlık (Eyebrow)</label>
                    <input id="eyebrow" name="eyebrow" type="text" class="adm-input" value="{{ old('eyebrow', $section->eyebrow) }}">
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="title">Ana Başlık</label>
                    <input id="title" name="title" type="text" class="adm-input" value="{{ old('title', $section->title) }}">
                </div>
            </div>

            <div class="adm-field">
                <label class="adm-label" for="subtitle">Alt Açıklama</label>
                <textarea id="subtitle" name="subtitle" rows="3" class="adm-input">{{ old('subtitle', $section->subtitle) }}</textarea>
            </div>

            <div class="adm-field">
                <label class="adm-label" for="body">Ek Paragraf / Detay Metni</label>
                <textarea id="body" name="body" rows="3" class="adm-input">{{ old('body', $section->body) }}</textarea>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label class="adm-label" for="cta_primary_text">Birincil Buton Metni</label>
                    <input id="cta_primary_text" name="cta_primary_text" type="text" class="adm-input" value="{{ old('cta_primary_text', $section->cta_primary_text) }}">
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="cta_primary_url">Birincil Buton Bağlantısı</label>
                    <input id="cta_primary_url" name="cta_primary_url" type="text" class="adm-input" value="{{ old('cta_primary_url', $section->cta_primary_url) }}">
                </div>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label class="adm-label" for="cta_secondary_text">İkincil Buton Metni</label>
                    <input id="cta_secondary_text" name="cta_secondary_text" type="text" class="adm-input" value="{{ old('cta_secondary_text', $section->cta_secondary_text) }}">
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="cta_secondary_url">İkincil Buton Bağlantısı</label>
                    <input id="cta_secondary_url" name="cta_secondary_url" type="text" class="adm-input" value="{{ old('cta_secondary_url', $section->cta_secondary_url) }}">
                </div>
            </div>

            @if (in_array($section->key, ['hero', 'video_showcase'], true))
                <div class="adm-grid-2" style="margin-top: 12px; padding-top: 16px; border-top: 1px solid var(--adm-border);">
                    <div class="adm-field">
                        <label class="adm-label" for="video">Arka Plan / Bölüm Videosu (MP4 / WebM, maks. 50 MB)</label>
                        @if ($section->video_path)
                            @php $vidRel = \App\Services\SiteSourceResolver::assetRelativePath($section->video_path); @endphp
                            <video src="{{ asset($vidRel) }}" muted controls style="width: 100%; max-height: 200px; border-radius: 6px; margin-bottom: 10px; background: #173B63;"></video>
                            <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.84rem; margin-bottom: 8px;">
                                <input type="checkbox" name="remove_video" value="1"> Mevcut videoyu kaldır
                            </label>
                        @endif
                        <input id="video" name="video" type="file" accept="video/mp4,video/webm" class="adm-input">
                    </div>

                    <div class="adm-field">
                        <label class="adm-label" for="poster">Video Kapak / Poster Görseli (JPG / PNG / WebP)</label>
                        @if ($section->poster_path)
                            @php $postRel = \App\Services\SiteSourceResolver::assetRelativePath($section->poster_path); @endphp
                            <img src="{{ asset($postRel) }}" alt="Poster" style="width: 100%; max-height: 200px; object-fit: cover; border-radius: 6px; margin-bottom: 10px;">
                        @endif
                        <input id="poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                    </div>
                </div>
            @else
                <div class="adm-field" style="margin-top: 12px; padding-top: 16px; border-top: 1px solid var(--adm-border);">
                    <label class="adm-label" for="image">Bölüm Görseli (JPG / PNG / WebP)</label>
                    @if ($section->image_path)
                        @php $imgRel = \App\Services\SiteSourceResolver::assetRelativePath($section->image_path); @endphp
                        <img src="{{ asset($imgRel) }}" alt="Bölüm Görseli" style="max-width: 320px; border-radius: 6px; margin-bottom: 10px; display: block;">
                    @endif
                    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                </div>
            @endif

            <div class="adm-field" style="margin-top: 12px;">
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 600;">
                    <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $section->is_visible))>
                    Bu bölüm ana sayfada görünür olsun
                </label>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 20px;">
                <button type="submit" class="adm-btn adm-btn-accent">Değişiklikleri Kaydet</button>
                <a href="{{ route('admin.homepage.index') }}" class="adm-btn adm-btn-outline">İptal</a>
            </div>
        </form>
    </div>
@endsection
