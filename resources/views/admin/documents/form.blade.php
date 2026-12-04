@extends('admin.layouts.app')

@section('title', $isEdit ? 'Belge Düzenle' : 'Yeni Belge Ekle')
@section('page_title', $isEdit ? 'Belge Düzenle: ' . $document->title : 'Yeni Belge / Analiz Raporu Ekle')

@section('content')
    @php
        $factsText = old('facts_text', collect($document->facts ?? [])->map(fn ($f) => ($f['label'] ?? '') . ': ' . ($f['value'] ?? ''))->implode("\n"));
        $resultsText = old('results_text', collect($document->results ?? [])->map(fn ($r) => ($r['test'] ?? '') . ' | ' . ($r['result'] ?? '') . ' | ' . ($r['status'] ?? ''))->implode("\n"));
    @endphp

    <div class="adm-card">
        <div class="adm-card-head">
            <h2>{{ $isEdit ? $document->title : 'Yeni Belge Bilgileri' }}</h2>
            <a href="{{ route('admin.documents.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">&larr; Belgelere Dön</a>
        </div>

        <form action="{{ $isEdit ? route('admin.documents.update', $document) : route('admin.documents.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label class="adm-label" for="title">Belge Adı *</label>
                    <input id="title" name="title" type="text" class="adm-input" value="{{ old('title', $document->title) }}" required>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="slug">URL Kimliği (Slug)</label>
                    <input id="slug" name="slug" type="text" class="adm-input" value="{{ old('slug', $document->slug) }}" placeholder="otomatik-olusturulur">
                </div>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label class="adm-label" for="eyebrow">Üst Kategori Etiketi</label>
                    <input id="eyebrow" name="eyebrow" type="text" class="adm-input" value="{{ old('eyebrow', $document->eyebrow) }}" placeholder="Örn: RESMİ İŞLETME BELGESİ">
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="sort_order">Görüntüleme Sırası *</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" max="999" class="adm-input" value="{{ old('sort_order', $document->sort_order ?? 10) }}" required>
                </div>
            </div>

            <div class="adm-field">
                <label class="adm-label" for="subtitle">Kurum / Alt Başlık</label>
                <input id="subtitle" name="subtitle" type="text" class="adm-input" value="{{ old('subtitle', $document->subtitle) }}">
            </div>

            <div class="adm-field">
                <label class="adm-label" for="description">Açıklama</label>
                <textarea id="description" name="description" rows="3" class="adm-input">{{ old('description', $document->description) }}</textarea>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label class="adm-label" for="facts_text">Belge Künye Bilgileri (Her satır: <code>Etiket: Değer</code>)</label>
                    <textarea id="facts_text" name="facts_text" rows="6" class="adm-input">{{ $factsText }}</textarea>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="results_text">Analiz Sonuçları — İsteğe Bağlı (Her satır: <code>Analiz | Sonuç | Durum</code>)</label>
                    <textarea id="results_text" name="results_text" rows="6" class="adm-input">{{ $resultsText }}</textarea>
                </div>
            </div>

            <div class="adm-grid-2" style="padding-top: 14px; border-top: 1px solid var(--adm-border);">
                <div class="adm-field">
                    <label class="adm-label" for="page_images">Belge Sayfa Görselleri (Çoklu yükleme: JPG / PNG / WebP)</label>
                    @if (! empty($document->pages))
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 10px;">
                            @foreach ($document->pages as $p)
                                @php $pRel = \App\Services\SiteSourceResolver::assetRelativePath($p['src'] ?? null) ?? ($p['src'] ?? ''); @endphp
                                <img src="{{ asset($pRel) }}" alt="{{ $p['label'] ?? '' }}" style="width: 64px; height: 86px; object-fit: cover; border-radius: 4px; border: 1px solid var(--adm-border);">
                            @endforeach
                        </div>
                        <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.84rem; margin-bottom: 8px;">
                            <input type="checkbox" name="replace_pages" value="1"> Yeni yüklenen görseller mevcut sayfaların yerine geçsin
                        </label>
                    @endif
                    <input id="page_images" name="page_images[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="adm-input">
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="pdf_file">Orijinal PDF Dosyası (İndirme bağlantısı için, maks. 20 MB)</label>
                    @if ($document->pdf_path)
                        @php $pdfRel = \App\Services\SiteSourceResolver::assetRelativePath($document->pdf_path) ?? $document->pdf_path; @endphp
                        <div style="margin-bottom: 10px;">
                            <a href="{{ asset($pdfRel) }}" target="_blank" class="adm-btn adm-btn-outline adm-btn-sm">Mevcut PDF'yi Aç &nearr;</a>
                        </div>
                    @endif
                    <input id="pdf_file" name="pdf_file" type="file" accept="application/pdf" class="adm-input">
                </div>
            </div>

            <div class="adm-field" style="margin-top: 12px;">
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 600;">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $document->is_active ?? true))>
                    Sitede yayında olsun
                </label>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 20px;">
                <button type="submit" class="adm-btn adm-btn-accent">{{ $isEdit ? 'Değişiklikleri Kaydet' : 'Belgeyi Kaydet' }}</button>
                <a href="{{ route('admin.documents.index') }}" class="adm-btn adm-btn-outline">İptal</a>
            </div>
        </form>
    </div>
@endsection
