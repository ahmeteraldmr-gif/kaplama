@extends('admin.layouts.app')

@section('title', 'Katalog Yönetimi')
@section('page_title', 'Katalog Yönetimi')

@section('content')
    <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; align-items: center; margin-bottom: 22px;">
        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
            <a href="{{ route('admin.catalog.index') }}" class="adm-btn adm-btn-sm">Ürünler & İçerikler</a>
            <a href="{{ route('admin.catalog.categories.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">Kategoriler ({{ $stats['categories'] }})</a>
            <a href="{{ route('admin.catalog.settings.edit') }}" class="adm-btn adm-btn-outline adm-btn-sm">PDF & Görünüm Ayarları</a>
            <a href="{{ route('catalog.index') }}" target="_blank" class="adm-btn adm-btn-outline adm-btn-sm">Kataloğu Gör ↗</a>
        </div>
        <a href="{{ route('admin.catalog.items.create') }}" class="adm-btn adm-btn-accent">+ Yeni Katalog Ürünü Ekle</a>
    </div>

    <div class="adm-stats">
        <div class="adm-stat">
            <div class="adm-stat-val">{{ $stats['published_items'] }} / {{ $stats['total_items'] }}</div>
            <div class="adm-stat-lbl">Yayındaki Ürün</div>
        </div>
        <div class="adm-stat">
            <div class="adm-stat-val">{{ $stats['featured_items'] }}</div>
            <div class="adm-stat-lbl">Öne Çıkan Ürün</div>
        </div>
        <div class="adm-stat">
            <div class="adm-stat-val">{{ $stats['images'] }}</div>
            <div class="adm-stat-lbl">Galeri Fotoğrafı</div>
        </div>
        <div class="adm-stat">
            <div class="adm-stat-val">{{ $settings->show_pdf_download && $settings->pdf_path ? 'Aktif' : 'Gizli' }}</div>
            <div class="adm-stat-lbl">PDF İndirme Durumu</div>
        </div>
    </div>

    <div class="adm-card">
        <form action="{{ route('admin.catalog.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end;">
            <div class="adm-field" style="flex: 1 1 220px; margin: 0;">
                <label for="catSearch" class="adm-label">Ürün Ara</label>
                <input id="catSearch" type="text" name="q" class="adm-input" value="{{ $search }}" placeholder="Başlık, alt başlık veya açıklama...">
            </div>
            <div class="adm-field" style="flex: 0 1 260px; margin: 0;">
                <label for="catFilter" class="adm-label">Kategori</label>
                <select id="catFilter" name="category" class="adm-select">
                    <option value="">Tüm Kategoriler</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $selectedCategory === $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="adm-btn">Filtrele</button>
                @if ($search !== '' || $selectedCategory > 0)
                    <a href="{{ route('admin.catalog.index') }}" class="adm-btn adm-btn-outline">Sıfırla</a>
                @endif
            </div>
        </form>
    </div>

    <div class="adm-card">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--adm-border);">
            <h2 style="margin: 0; font-size: 1.08rem; font-weight: 700;">Katalog Ürünleri ({{ $items->count() }})</h2>
            @if ($items->isNotEmpty())
                <button type="submit" form="catalogOrderForm" class="adm-btn adm-btn-sm">Sıralamayı Kaydet</button>
            @endif
        </div>

        <form id="catalogOrderForm" action="{{ route('admin.catalog.order') }}" method="POST">
            @csrf
            @method('PATCH')
        </form>

        @if ($items->isNotEmpty())
            <div style="overflow-x: auto;">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Sıra</th>
                            <th>Görsel</th>
                            <th>Başlık & Kategori</th>
                            <th>Durum</th>
                            <th>Galeri</th>
                            <th style="text-align: right;">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td style="width: 82px;">
                                    <input
                                        type="number"
                                        form="catalogOrderForm"
                                        name="orders[{{ $item->id }}]"
                                        value="{{ $item->sort_order }}"
                                        min="0"
                                        class="adm-input"
                                        style="width: 68px; padding: 6px 8px;"
                                        aria-label="{{ $item->title }} sırası"
                                    >
                                </td>
                                <td style="width: 78px;">
                                    <img src="{{ $item->primaryImageUrl() }}" alt="" style="width: 58px; height: 42px; object-fit: cover; border-radius: 6px; border: 1px solid var(--adm-border);">
                                </td>
                                <td>
                                    <strong>{{ $item->title }}</strong>
                                    <div style="font-size: 0.8rem; color: var(--adm-muted);">
                                        {{ $item->category?->name ?? 'Kategorisiz' }}
                                        @if ($item->page_ref)
                                            · {{ $item->page_ref }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                        <form action="{{ route('admin.catalog.items.toggle-published', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="adm-badge {{ $item->is_published ? 'adm-badge-green' : '' }}" style="border: 0; cursor: pointer;">
                                                {{ $item->is_published ? 'Yayında' : 'Taslak' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.catalog.items.toggle-featured', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="adm-badge" style="border: 0; cursor: pointer; {{ $item->is_featured ? 'background:#fef3c7;color:#92400e;' : '' }}">
                                                {{ $item->is_featured ? 'Öne Çıkan' : 'Normal' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td>{{ $item->images->count() }} Fotoğraf</td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; gap: 6px;">
                                        <a href="{{ route('admin.catalog.items.edit', $item) }}" class="adm-btn adm-btn-outline adm-btn-sm">Düzenle</a>
                                        <form action="{{ route('admin.catalog.items.destroy', $item) }}" method="POST" onsubmit="return confirm('Bu ürünü ve sadece bu ürüne ait görselleri silmek istediğinize emin misiniz?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Sil</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="margin: 0; color: var(--adm-muted);">Aradığınız kriterlere uygun katalog ürünü bulunamadı.</p>
        @endif
    </div>
@endsection
